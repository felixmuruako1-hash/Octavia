<?php

namespace App\Domain\Payments\Actions;

use App\Domain\Payments\Events\SubscriptionActivated;
use App\Domain\Payments\Models\Subscription;
use App\Support\Enums\SubscriptionStatus;

/**
 * Runs from FulfillPayment once the subscription-initiating charge is
 * independently verified. This is a provisional activation — it estimates
 * `current_period_end` from the plan interval starting now; the separate
 * `subscription.create` webhook (SyncSubscriptionFromPaystack) fills in
 * the authoritative subscription_code/email_token/next_payment_date
 * shortly after, in whichever order the two webhooks happen to arrive.
 */
class ActivateSubscription
{
    public function handle(Subscription $subscription): void
    {
        if ($subscription->status === SubscriptionStatus::Active) {
            return;
        }

        $subscription->update([
            'status' => SubscriptionStatus::Active,
            'current_period_end' => $subscription->plan->interval->addOnePeriodTo(now()),
        ]);

        SubscriptionActivated::dispatch($subscription->fresh());
    }
}
