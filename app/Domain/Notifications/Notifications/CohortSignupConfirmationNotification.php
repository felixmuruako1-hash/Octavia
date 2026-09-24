<?php

namespace App\Domain\Notifications\Notifications;

use App\Domain\Cohorts\Models\CohortEnrollment;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class CohortSignupConfirmationNotification extends Notification implements ShouldQueue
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
            ->subject("You're in! Welcome to {$enrollment->cohort->title} 🎉")
            ->greeting("Welcome, {$notifiable->name}!")
            ->line("You're enrolled in **{$enrollment->course->title}** as part of {$enrollment->cohort->title}.")
            ->line("Weeks 1-2 are free — dive straight in. Weeks 3-6 unlock for {$enrollment->formattedPrice()} whenever you're ready to continue.")
            ->line('Along the way you\'ll get a weekly live class, a certificate on completion, and — if you\'re one of our top performers in the paid track — an internship referral and CV/resume coaching.')
            ->action('Go to your cohort dashboard', route('cohorts.dashboard', $enrollment->cohort));
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'cohort_signup_confirmed',
            'cohort_id' => $this->enrollment->cohort_id,
            'course_id' => $this->enrollment->course_id,
        ];
    }
}
