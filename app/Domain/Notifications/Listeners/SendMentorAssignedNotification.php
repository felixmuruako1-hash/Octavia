<?php

namespace App\Domain\Notifications\Listeners;

use App\Domain\Mentorship\Events\MentorAssigned;
use App\Domain\Notifications\Notifications\MentorAssignedNotification;
use Illuminate\Contracts\Queue\ShouldQueue;

class SendMentorAssignedNotification implements ShouldQueue
{
    public function handle(MentorAssigned $event): void
    {
        $notification = new MentorAssignedNotification($event->assignment);

        $event->assignment->mentor->notify($notification);
        $event->assignment->learner->notify($notification);
    }
}
