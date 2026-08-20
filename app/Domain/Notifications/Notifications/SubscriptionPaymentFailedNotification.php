<?php

namespace App\Domain\Notifications\Notifications;

use App\Domain\Payments\Models\Subscription;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class SubscriptionPaymentFailedNotification extends Notification implements ShouldQueue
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
            ->subject('We couldn\'t renew your subscription')
            ->line('Your last renewal charge did not go through.')
            ->line('Paystack will retry automatically — you can also update your card to avoid losing access.')
            ->action('Manage subscription', route('subscriptions.index'));
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'subscription_payment_failed',
            'plan' => $this->subscription->plan->interval->value,
        ];
    }
}
