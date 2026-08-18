<?php

namespace App\Domain\Notifications\Notifications;

use App\Domain\Assignments\Models\AssignmentSubmission;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class AssignmentSubmittedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public AssignmentSubmission $submission)
    {
        $this->queue = 'notifications';
    }

    public function via(object $notifiable): array
    {
        return ['database', 'mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('New submission to review')
            ->line("{$this->submission->user->name} submitted \"{$this->submission->assignment->title}\".")
            ->action('Review submission', route('assignments.review-queue'));
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'assignment_submitted',
            'submission_id' => $this->submission->ulid,
            'assignment_title' => $this->submission->assignment->title,
            'learner_name' => $this->submission->user->name,
        ];
    }
}
