<?php

namespace App\Domain\Notifications\Listeners;

use App\Domain\Notifications\Notifications\SubscriptionCancelledNotification;
use App\Domain\Payments\Events\SubscriptionCancelled;
use Illuminate\Contracts\Queue\ShouldQueue;

class SendSubscriptionCancelledNotification implements ShouldQueue
{
    public function handle(SubscriptionCancelled $event): void
    {
        $event->subscription->user->notify(new SubscriptionCancelledNotification($event->subscription));
    }
}
