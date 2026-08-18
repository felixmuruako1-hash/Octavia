<?php

namespace App\Domain\Coding\Events;

use App\Domain\Coding\Models\CodeSubmission;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

/**
 * Broadcast (not queued-broadcast) since this fires from inside the
 * queue worker that just finished the run — no reason to re-queue a
 * second job just to deliver it.
 */
class CodeExecutionCompleted implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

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
