<?php

namespace App\Domain\Coding\Jobs;

use App\Domain\Coding\Contracts\CodeExecutionDriver;
use App\Domain\Coding\Events\CodeExecutionCompleted;
use App\Domain\Coding\Models\CodeSubmission;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

/**
 * The only place a code submission is ever executed. Runs on the
 * dedicated `coding` queue (config/horizon.php) so a burst of
 * submissions can never starve notification/email jobs, and — per
 * prompt.md §14/§51 — this job delegates the actual run to whatever
 * CodeExecutionDriver is bound, it never shells out itself.
 */
class ExecuteCodeSubmission implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 1;

    public int $timeout = 60;

    public function __construct(public CodeSubmission $submission) {}

    public function handle(CodeExecutionDriver $driver): void
    {
        $this->submission->update(['status' => 'running', 'started_at' => now()]);

        $result = $driver->run($this->submission->fresh('exercise'));

        $this->submission->update([
            'status' => $result->status,
            'passed' => $result->passed,
            'runtime_ms' => $result->runtimeMs,
            'error' => $result->error,
            'result' => [
                'stdout' => $result->stdout,
                'stderr' => $result->stderr,
                'test_results' => $result->testResults,
            ],
            'completed_at' => now(),
        ]);

        CodeExecutionCompleted::dispatch($this->submission->fresh());
    }
}
