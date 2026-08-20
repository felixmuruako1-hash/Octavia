<?php

namespace App\Domain\Notifications\Notifications;

use App\Domain\Payments\Models\Subscription;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class SubscriptionCancelledNotification extends Notification implements ShouldQueue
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
            ->subject('Your subscription has ended')
            ->line("Your {$this->subscription->plan->interval->label()} subscription is no longer active.")
            ->line('You can still access courses you purchased or enrolled in directly.')
            ->action('Resubscribe', route('subscriptions.index'));
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'subscription_cancelled',
            'plan' => $this->subscription->plan->interval->value,
        ];
    }
}
