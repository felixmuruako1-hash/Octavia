<?php

namespace App\Domain\Notifications\Notifications;

use App\Domain\Cohorts\Models\CohortEnrollment;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class CohortReferralNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public CohortEnrollment $enrollment)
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
            ->subject("You've been flagged for internship referral 🌟")
            ->greeting("Excellent work, {$notifiable->name}!")
            ->line("Your performance in **{$this->enrollment->course->title}** stood out, and you've been flagged as eligible for our internship referral program.")
            ->line('This means an admin will be in touch about next steps. Referral is a recommendation, not a guaranteed placement — final hiring decisions always sit with the partner organization.')
            ->action('View your dashboard', route('cohorts.dashboard', $this->enrollment->cohort));
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'cohort_referral_flagged',
            'cohort_id' => $this->enrollment->cohort_id,
        ];
    }
}
