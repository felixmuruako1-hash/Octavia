<?php

namespace App\Domain\Notifications\Notifications;

use App\Domain\Cohorts\Models\CohortSession;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class CohortRecordingAvailableNotification extends Notification implements ShouldQueue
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
            ->subject("Recording available: {$this->session->title}")
            ->line("Missed this week's live class, or want to rewatch it? The recording for **{$this->session->title}** (Week {$this->session->week_number}) is up now.")
            ->action('Watch the recording', $this->session->recording_url ?? route('cohorts.dashboard', $this->session->cohort));
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'cohort_recording_available',
            'session_id' => $this->session->id,
        ];
    }
}
