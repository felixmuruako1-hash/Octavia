<?php

namespace App\Domain\Notifications\Notifications;

use App\Domain\Cohorts\Models\CohortEnrollment;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class CohortFreeTrialEndingSoonNotification extends Notification implements ShouldQueue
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
            ->subject('Your free weeks are almost up')
            ->line("You're in the last free week of **{$enrollment->course->title}**. Unlock weeks 3-6 — plus your certificate, CV/resume coaching, and internship-referral eligibility — for {$enrollment->formattedPrice()}.")
            ->action('Unlock weeks 3-6', route('cohorts.dashboard', $enrollment->cohort));
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'cohort_free_trial_ending_soon',
            'cohort_id' => $this->enrollment->cohort_id,
        ];
    }
}
