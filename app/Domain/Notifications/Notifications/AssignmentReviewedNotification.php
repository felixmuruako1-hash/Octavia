<?php

namespace App\Domain\Notifications\Notifications;

use App\Domain\Assignments\Models\AssignmentSubmission;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class AssignmentReviewedNotification extends Notification implements ShouldQueue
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
            ->subject('Your submission was reviewed')
            ->line("\"{$this->submission->assignment->title}\" has been {$this->submission->status->label()}.")
            ->when($this->submission->feedback, fn ($mail) => $mail->line("Feedback: {$this->submission->feedback}"))
            ->action('View feedback', route('assignments.show', $this->submission->assignment));
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'assignment_reviewed',
            'submission_id' => $this->submission->ulid,
            'assignment_title' => $this->submission->assignment->title,
            'status' => $this->submission->status->value,
        ];
    }
}
