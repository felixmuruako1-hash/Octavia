<?php

namespace App\Domain\Notifications\Listeners;

use App\Domain\Notifications\Notifications\SubscriptionPaymentFailedNotification;
use App\Domain\Payments\Events\SubscriptionPaymentFailed;
use Illuminate\Contracts\Queue\ShouldQueue;

class SendSubscriptionPaymentFailedNotification implements ShouldQueue
{
    public function handle(SubscriptionPaymentFailed $event): void
    {
        $event->subscription->user->notify(new SubscriptionPaymentFailedNotification($event->subscription));
    }
}
