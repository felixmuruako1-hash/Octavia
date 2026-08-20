<?php

namespace App\Domain\Notifications\Notifications;

use App\Domain\Payments\Models\Subscription;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class SubscriptionActivatedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public Subscription $subscription)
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
            ->subject('Your subscription is active 🎉')
            ->line("Your {$this->subscription->plan->interval->label()} subscription is now active.")
            ->line('You now have access to every course except ones marked as not included in the subscription.')
            ->action('Browse courses', route('courses.index'));
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'subscription_activated',
            'plan' => $this->subscription->plan->interval->value,
        ];
    }
}
