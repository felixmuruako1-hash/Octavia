<?php

namespace App\Domain\Notifications\Listeners;

use App\Domain\Assignments\Events\AssignmentSubmitted;
use App\Domain\Notifications\Notifications\AssignmentSubmittedNotification;
use Illuminate\Contracts\Queue\ShouldQueue;

class SendAssignmentSubmittedNotification implements ShouldQueue
{
    public function handle(AssignmentSubmitted $event): void
    {
        $event->submission->assignment->course->creator
            ->notify(new AssignmentSubmittedNotification($event->submission));
    }
}
