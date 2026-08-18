<?php

namespace App\Domain\Coding\Services;

use App\Domain\Coding\Contracts\CodeExecutionDriver;
use App\Domain\Coding\Contracts\CodeExecutionResult;
use App\Domain\Coding\Models\CodeSubmission;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Symfony\Component\Process\Exception\ProcessTimedOutException;
use Symfony\Component\Process\Process;

/**
 * Runs submitted code inside a locked-down, single-use Docker container:
 * no network, no privilege escalation, read-only root filesystem, a
 * dedicated tmpfs for the code file, and hard memory/CPU/pids limits.
 * Only ever invoked from a queue worker (ExecuteCodeSubmission job) —
 * never from a web request — per prompt.md §14.
 *
 * Requires the `docker` CLI to be reachable from the worker process
 * (e.g. via the Docker socket mounted into the `coding` Horizon
 * container in production). Falls back to an "unavailable" result if
 * Docker isn't present, rather than silently no-op'ing or, worse,
 * running the code unsandboxed.
 */
class DockerCodeExecutionDriver implements CodeExecutionDriver
{
    /**
     * @var array<string, array{image: string, filename: string, run: list<string>}>
     */
    private const LANGUAGES = [
        'python' => ['image' => 'python:3.12-alpine', 'filename' => 'main.py', 'run' => ['python', 'main.py']],
        'javascript' => ['image' => 'node:20-alpine', 'filename' => 'main.js', 'run' => ['node', 'main.js']],
        'php' => ['image' => 'php:8.3-cli-alpine', 'filename' => 'main.php', 'run' => ['php', 'main.php']],
    ];

    public function run(CodeSubmission $submission): CodeExecutionResult
    {
        if (! $this->dockerAvailable()) {
            return CodeExecutionResult::unavailable('Docker is not available on this worker.');
        }

        $exercise = $submission->exercise;
        $language = self::LANGUAGES[$exercise->language] ?? null;

        if (! $language) {
            return CodeExecutionResult::unavailable("Unsupported language [{$exercise->language}].");
        }

        $workDir = storage_path('app/sandbox/'.(string) Str::ulid());
        File::ensureDirectoryExists($workDir);

        try {
            File::put($workDir.'/'.$language['filename'], $submission->code);

            $testCases = $exercise->test_cases ?: [['input' => '', 'expected_output' => null]];
            $results = [];
            $allPassed = true;
            $totalRuntimeMs = 0;

            foreach ($testCases as $index => $case) {
                $result = $this->runOnce($workDir, $language, $case['input'] ?? '', $exercise->time_limit_seconds, $exercise->memory_limit_mb);
                $totalRuntimeMs += $result['runtime_ms'];

                $passed = $case['expected_output'] === null
                    || trim($result['stdout']) === trim((string) $case['expected_output']);

                $allPassed = $allPassed && $passed && $result['exit_code'] === 0;

                $results[] = [
                    'case' => $index,
                    'passed' => $passed && $result['exit_code'] === 0,
                    'stdout' => $result['stdout'],
                    'stderr' => $result['stderr'],
                    'exit_code' => $result['exit_code'],
                ];
            }

            return new CodeExecutionResult(
                passed: $allPassed,
                status: 'completed',
                stdout: $results[array_key_last($results)]['stdout'] ?? null,
                stderr: $results[array_key_last($results)]['stderr'] ?? null,
                runtimeMs: $totalRuntimeMs,
                testResults: $results,
            );
        } finally {
            File::deleteDirectory($workDir);
        }
    }

    /**
     * @return array{stdout: string, stderr: string, exit_code: int, runtime_ms: int}
     */
    private function runOnce(string $workDir, array $language, string $stdin, int $timeoutSeconds, int $memoryLimitMb): array
    {
        $process = new Process([
            'docker', 'run', '--rm',
            '--network', 'none',
            '--memory', "{$memoryLimitMb}m",
            '--cpus', '1',
            '--pids-limit', '64',
            '--security-opt', 'no-new-privileges',
            '--read-only',
            '--tmpfs', '/tmp:rw,size=16m',
            '-v', "{$workDir}:/sandbox:ro",
            '-w', '/sandbox',
            $language['image'],
            ...$language['run'],
        ]);

        $process->setInput($stdin);
        $process->setTimeout($timeoutSeconds);

        $start = microtime(true);

        try {
            $process->run();
        } catch (ProcessTimedOutException) {
            return ['stdout' => '', 'stderr' => 'Execution timed out.', 'exit_code' => 124, 'runtime_ms' => (int) (($timeoutSeconds) * 1000)];
        }

        return [
            'stdout' => $process->getOutput(),
            'stderr' => $process->getErrorOutput(),
            'exit_code' => $process->getExitCode() ?? -1,
            'runtime_ms' => (int) ((microtime(true) - $start) * 1000),
        ];
    }

    private function dockerAvailable(): bool
    {
        try {
            $process = new Process(['docker', 'version', '--format', '{{.Server.Version}}']);
            $process->setTimeout(5);
            $process->run();

            return $process->isSuccessful();
        } catch (\Throwable) {
            return false;
        }
    }
}
