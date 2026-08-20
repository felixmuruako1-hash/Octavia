<?php

namespace App\Domain\Notifications\Listeners;

use App\Domain\Notifications\Notifications\SubscriptionActivatedNotification;
use App\Domain\Payments\Events\SubscriptionActivated;
use Illuminate\Contracts\Queue\ShouldQueue;

class SendSubscriptionActivatedNotification implements ShouldQueue
{
    public function handle(SubscriptionActivated $event): void
    {
        $event->subscription->user->notify(new SubscriptionActivatedNotification($event->subscription));
    }
}
