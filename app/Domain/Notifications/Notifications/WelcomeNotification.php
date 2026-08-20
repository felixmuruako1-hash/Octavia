<?php

namespace App\Domain\Notifications\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class WelcomeNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct()
    {
        $this->queue = 'notifications';
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Welcome to Octavia 🎉')
            ->greeting("Welcome, {$notifiable->name}!")
            ->line("Your email is verified and your Octavia account is ready. You're set up as a learner — time to find your first course.")
            ->action('Browse courses', route('courses.index'))
            ->line('Along the way you can track your progress, submit assignments, get matched with a mentor, and earn certificates as you complete courses.');
    }
}
