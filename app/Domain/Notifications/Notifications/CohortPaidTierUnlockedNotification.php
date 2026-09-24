<?php

namespace App\Domain\Notifications\Notifications;

use App\Domain\Cohorts\Models\CohortEnrollment;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class CohortPaidTierUnlockedNotification extends Notification implements ShouldQueue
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
        $enrollment = $this->enrollment;

        return (new MailMessage)
            ->subject('Weeks 3-6 are unlocked 🔓')
            ->greeting("Nice one, {$notifiable->name}!")
            ->line("Your payment for **{$enrollment->course->title}** went through — the rest of the curriculum, this week's live class, and your path to a certificate are all open now.")
            ->line('Keep showing up — strong performers in the paid track get CV/resume coaching and are considered for our internship referrals.')
            ->action('Continue learning', route('cohorts.dashboard', $enrollment->cohort));
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'cohort_paid_tier_unlocked',
            'cohort_id' => $this->enrollment->cohort_id,
        ];
    }
}
