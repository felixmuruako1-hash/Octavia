# Coding Execution

The one hard rule this whole domain exists to satisfy (prompt.md §14): **untrusted, user-submitted code is never executed inside PHP-FPM.** Not `eval`, not `exec` from a controller, not a synchronous shell-out during a request. If that rule is ever violated, one malicious submission (`while(true){}`, a fork bomb, a filesystem-destroying script) takes down the same process pool serving every other user's HTTP requests.

## The flow

```
Learner submits code
  → SubmitCodeExercise action creates a `code_submissions` row (status: queued)
  → ExecuteCodeSubmission job dispatched onto the `coding` queue (never inline)
  → a queue worker (never a web worker) picks it up
  → job resolves CodeExecutionDriver from the container and calls ->run($submission)
  → submission row updated with status/result
  → CodeExecutionCompleted fired (ShouldBroadcast + ShouldQueue, see REALTIME.md)
  → sandbox UI updates live via the private `code-submissions.{ulid}` channel
```

Nothing between "submit" and "a worker process running in a completely different container/host than the web server" ever touches the code's contents except to store and pass it along.

## `CodeExecutionDriver`: the contract

```php
interface CodeExecutionDriver
{
    public function run(CodeSubmission $submission): CodeExecutionResult;
}
```

One method, bound in the service container (`CodingServiceProvider`), so `ExecuteCodeSubmission` never knows or cares which concrete implementation is running. Two implementations exist:

### `NullCodeExecutionDriver` — the safe default

Returns an "unavailable" result immediately, doing nothing. This is what's bound when no real sandbox is configured. The design intent: **the default state of this system is "the feature visibly doesn't work yet," never "the feature silently runs code unsandboxed."** A misconfigured deployment fails loud (submissions sit as "unavailable") rather than fails dangerous.

### `DockerCodeExecutionDriver` — the real implementation

Shells out to the `docker` CLI (via Symfony Process, from the queue worker process) with every isolation flag prompt.md's threat model calls for:

- `--network none` — no network access from inside the container at all
- `--memory {N}m` / `--cpus 1` / `--pids-limit 64` — hard resource ceilings, so a resource-exhaustion attempt can't affect the host or other containers
- `--security-opt no-new-privileges` — the process can't escalate privileges even if it exploits something
- `--read-only` root filesystem + a size-capped `tmpfs` for `/tmp` — nothing persists, nothing outside the mount is writable
- The submitted code is mounted **read-only** into the container (`-v {workDir}:/sandbox:ro`) — the container can run it but can't modify it
- A hard `Process` timeout per test case (`$exercise->time_limit_seconds`), with a `ProcessTimedOutException` caught and turned into a clean "timed out" result rather than a hung worker
- `--rm` — the container is destroyed immediately after the run; nothing about one submission's execution environment can leak into the next

Supported languages (`python:3.12-alpine`, `node:20-alpine`, `php:8.3-cli-alpine`) are an explicit allow-list keyed by the exercise's declared language — there's no path from user input to an arbitrary Docker image or arbitrary shell command.

If the `docker` binary isn't reachable from the worker (checked via `docker version` before attempting anything), the driver returns "unavailable" rather than falling back to running the code some other, unsandboxed way.

## What's scaffolded but not production-hardened yet

The Docker driver builds and tears down a fresh container per test case with no image pre-pull or warm-pool strategy — the first execution of a given language on a cold worker pays the image-pull cost inline (bounded by the process timeout, so it fails safe, just slowly). A production deployment expecting real submission volume should pre-pull the three language images into the `coding` worker's Docker host as part of deployment, and consider a warm-container pool if per-submission container startup latency becomes a UX problem. This is a performance follow-up, not a safety gap — every isolation flag above is already in place.
