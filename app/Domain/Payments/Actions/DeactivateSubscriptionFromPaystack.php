<?php

namespace App\Domain\Payments\Actions;

use App\Domain\Payments\Events\SubscriptionCancelled;
use App\Domain\Payments\Models\Subscription;
use App\Support\Enums\SubscriptionStatus;
use Illuminate\Support\Facades\Log;

/**
 * Handles `subscription.disable` — Paystack's confirmation that a
 * subscription is no longer live, whether from a learner-initiated
 * cancel (CancelSubscription already flipped this locally; this is the
 * idempotent confirmation) or Paystack disabling it after exhausting
 * renewal retries.
 */
class DeactivateSubscriptionFromPaystack
{
    public function handle(array $data): void
    {
        $subscriptionCode = $data['subscription_code'] ?? null;

        if (! $subscriptionCode) {
            Log::warning('Paystack subscription.disable webhook missing subscription_code', ['data' => $data]);

            return;
        }

        $subscription = Subscription::where('paystack_subscription_code', $subscriptionCode)->first();

        if (! $subscription || $subscription->status === SubscriptionStatus::Cancelled) {
            return;
        }

        $subscription->update([
            'status' => SubscriptionStatus::Cancelled,
            'cancelled_at' => $subscription->cancelled_at ?? now(),
        ]);

        SubscriptionCancelled::dispatch($subscription->fresh());
    }
}
