<?php

namespace App\Domain\Notifications\Notifications;

use App\Domain\Cohorts\Models\CohortSession;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class CohortSessionReminderNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public CohortSession $session)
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
            ->subject("Starting soon: {$this->session->title}")
            ->line("Your live class **{$this->session->title}** starts at {$this->session->scheduled_at->format('g:i A, D j M')}.")
            ->action('Join the class', $this->session->meeting_url ?? route('cohorts.dashboard', $this->session->cohort));
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'cohort_session_reminder',
            'session_id' => $this->session->id,
        ];
    }
}
