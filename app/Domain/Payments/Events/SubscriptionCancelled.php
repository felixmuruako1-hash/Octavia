<?php

namespace App\Domain\Payments\Events;

use App\Domain\Payments\Models\Subscription;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class SubscriptionCancelled
{
    use Dispatchable, SerializesModels;

    public function __construct(public Subscription $subscription) {}
}
