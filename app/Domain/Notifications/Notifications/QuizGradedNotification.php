<?php

namespace App\Domain\Notifications\Notifications;

use App\Domain\Assessments\Models\QuizAttempt;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;

class QuizGradedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public QuizAttempt $attempt)
    {
        $this->queue = 'notifications';
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'quiz_graded',
            'quiz_title' => $this->attempt->quiz->title,
            'score_percentage' => $this->attempt->score_percentage,
            'passed' => $this->attempt->passed,
        ];
    }
}
