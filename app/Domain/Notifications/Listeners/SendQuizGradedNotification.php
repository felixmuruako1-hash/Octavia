<?php

namespace App\Domain\Notifications\Listeners;

use App\Domain\Assessments\Events\QuizCompleted;
use App\Domain\Notifications\Notifications\QuizGradedNotification;
use Illuminate\Contracts\Queue\ShouldQueue;

class SendQuizGradedNotification implements ShouldQueue
{
    public function handle(QuizCompleted $event): void
    {
        $event->attempt->user->notify(new QuizGradedNotification($event->attempt));
    }
}
