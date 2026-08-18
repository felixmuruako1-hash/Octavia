# Queue Architecture

## Named queues, dedicated Horizon supervisors

`config/horizon.php` defines a separate supervisor per named queue rather than one worker pool draining everything:

| Queue | Carries | Why isolated |
|---|---|---|
| `high` | realtime broadcasts (messages, code-execution status) | must stay low-latency; never blocked behind slow work |
| `default` | ordinary domain events/listeners | general-purpose |
| `notifications` | database/broadcast notification writes | high volume, low individual cost |
| `emails` | queued mail | external SMTP latency shouldn't block anything else |
| `media` | upload post-processing | can be slow (transcoding-adjacent work) |
| `coding` | code execution jobs | resource-heavy, isolated so a burst of submissions can't starve messaging or notifications |
| `analytics` | (reserved) event-driven analytics side-effects, distinct from the daily aggregation command | low priority, can lag |
| `reports` | (reserved) on-demand report generation | can be slow, shouldn't affect interactive queues |

Each supervisor has its own `maxProcesses`, `balance` strategy, and `timeout`/`tries`, tuned to that queue's workload — e.g. `coding` runs fewer, longer-timeout processes; `high` runs more, short-timeout processes.

Locally (no `ext-pcntl`/`ext-posix`, so Horizon can't run natively on this Windows workstation), the equivalent is `php artisan queue:work --queue=high,default,notifications,emails,media,coding,analytics,reports` — same queue names, same job classes, just without Horizon's process supervision, auto-scaling, and dashboard. Production runs Horizon inside the `horizon` Docker service (see `DEPLOYMENT.md`).

## `ShouldQueue` vs `ShouldBroadcastNow` vs both

This distinction caused a real reliability bug during the build, worth documenting so it isn't reintroduced. Two events (`MessageSent`, `CodeExecutionCompleted`) were originally `ShouldBroadcastNow` — which broadcasts **synchronously, inline in the request**, and throws if the broadcaster (Reverb) is unreachable. A live smoke test (send a message with Reverb not running) returned a 500 despite the message having already been safely persisted to the database — the write succeeded, but the response failed because of an unrelated realtime-delivery problem downstream of it.

The fix: both events implement `ShouldBroadcast` **and** `ShouldQueue`, dispatched onto the `high` queue. This enforces the ordering prompt.md requires — **persist first, broadcast second, and broadcast delivery is never allowed to fail an otherwise-successful write.** If Reverb is down, the queued broadcast job fails and retries independently; the HTTP response the user actually sees reflects only whether their message was saved, which is the only thing they can act on.

Rule of thumb for new realtime events: if the event represents "a write happened, tell subscribers," it should be queued (`ShouldBroadcast + ShouldQueue`), full stop. `ShouldBroadcastNow` is appropriate only for events with no persistence step at all, which does not describe anything in this domain.

## Cross-queue chains must be traced end-to-end

Several flows chain across queues, e.g.:

```
CourseCompleted (default) 
  → SendCourseCompletedNotification (notifications)
  → QueueCertificateGeneration (default) → GenerateCertificate (notifications, does PDF work)
       → CertificateIssued (default)
       → SendCertificateIssuedNotification (notifications)
```

This surfaced a real seeding bug: `DemoSeeder` originally drained each queue once, in one pass, in an arbitrary order. Draining `default` before `notifications` had even been touched left jobs that `notifications`-queue work *dispatches onto* `default` (like `CertificateIssued`'s notification) stranded — found by directly querying the `jobs` table after seeding and finding 84 stuck rows. The fix was mechanical but important: `DemoSeeder` drains `[high, default, notifications]` in a loop, twice, rather than once — a single pass can't guarantee a chain that bounces between queues fully resolves, but two passes catches every chain currently in the codebase (none is deeper than 2 hops). If a future chain gets deeper than that, prefer running `queue:work` continuously during seeding (`--stop-when-empty`) over adding a third hardcoded pass.

## Idempotency

Jobs that have external, non-repeatable side effects if run twice are guarded explicitly, not left to Laravel's at-least-once delivery semantics:

- `FulfillPayment` — keyed by Paystack `reference`; a second delivery of the same webhook is a no-op.
- `GenerateCertificate` — checks for an existing `Certificate` row for the `(user_id, course_id)` pair before generating a new PDF.

Everything else in this codebase is naturally idempotent (notification sends, cache warms) or acceptably non-idempotent (a duplicate broadcast is harmless — the client just re-renders the same state).
