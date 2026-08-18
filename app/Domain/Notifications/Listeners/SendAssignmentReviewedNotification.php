<?php

namespace App\Domain\Notifications\Listeners;

use App\Domain\Assignments\Events\AssignmentReviewed;
use App\Domain\Notifications\Notifications\AssignmentReviewedNotification;
use Illuminate\Contracts\Queue\ShouldQueue;

class SendAssignmentReviewedNotification implements ShouldQueue
{
    public function handle(AssignmentReviewed $event): void
    {
        $event->submission->user->notify(new AssignmentReviewedNotification($event->submission));
    }
}
