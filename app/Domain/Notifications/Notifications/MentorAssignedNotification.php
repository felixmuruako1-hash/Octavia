<?php

namespace App\Domain\Notifications\Notifications;

use App\Domain\Mentorship\Models\MentorAssignment;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class MentorAssignedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public MentorAssignment $assignment)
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
            ->subject('New mentorship connection')
            ->line("{$this->assignment->learner->name} and {$this->assignment->mentor->name} are now connected on Octavia.")
            ->action('View mentorship', route('mentorship.index'));
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'mentor_assigned',
            'mentor_name' => $this->assignment->mentor->name,
            'learner_name' => $this->assignment->learner->name,
        ];
    }
}
