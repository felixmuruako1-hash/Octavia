<?php

namespace App\Domain\Coding\Events;

use App\Domain\Coding\Models\CodeSubmission;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

/**
 * Queued rather than "now": the submission row is already updated by
 * the time this dispatches, so a broadcaster outage should retry in the
 * background instead of marking the ExecuteCodeSubmission job itself as
 * failed for a run that actually completed successfully.
 */
class CodeExecutionCompleted implements ShouldBroadcast, ShouldQueue
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public string $queue = 'high';

    public function __construct(public CodeSubmission $submission) {}

    public function broadcastOn(): array
    {
        return [new PrivateChannel('code-submissions.'.$this->submission->ulid)];
    }

    public function broadcastAs(): string
    {
        return 'execution.completed';
    }

    public function broadcastWith(): array
    {
        return [
            'status' => $this->submission->status,
            'passed' => $this->submission->passed,
            'runtime_ms' => $this->submission->runtime_ms,
            'result' => $this->submission->result,
        ];
    }
}
