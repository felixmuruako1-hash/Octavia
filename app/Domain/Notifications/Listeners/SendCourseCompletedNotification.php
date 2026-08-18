<?php

namespace App\Domain\Notifications\Listeners;

use App\Domain\Learning\Events\CourseCompleted;
use App\Domain\Notifications\Notifications\CourseCompletedNotification;
use Illuminate\Contracts\Queue\ShouldQueue;

class SendCourseCompletedNotification implements ShouldQueue
{
    public function handle(CourseCompleted $event): void
    {
        $event->progress->user->notify(new CourseCompletedNotification($event->progress));
    }
}
