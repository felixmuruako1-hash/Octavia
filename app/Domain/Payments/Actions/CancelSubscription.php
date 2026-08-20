<?php

namespace App\Domain\Payments\Actions;

use App\Domain\Payments\Events\SubscriptionCancelled;
use App\Domain\Payments\Models\Subscription;
use App\Domain\Payments\Services\PaystackClient;
use App\Support\Enums\SubscriptionStatus;
use RuntimeException;

/**
 * Learner-initiated cancellation. Access is left intact through the
 * period already paid for — only auto-renewal stops — so status only
 * moves to Cancelled once `current_period_end` is reached; the eventual
 * `subscription.disable` webhook (DeactivateSubscriptionFromPaystack)
 * confirms the same state idempotently, or a missed webhook is caught by
 * the daily ExpireStaleSubscriptions sweep either way.
 */
class CancelSubscription
{
    public function __construct(private readonly PaystackClient $paystack) {}

    public function handle(Subscription $subscription): void
    {
        if ($subscription->status === SubscriptionStatus::Cancelled) {
            return;
        }

        if (! $subscription->paystack_subscription_code || ! $subscription->paystack_email_token) {
            throw new RuntimeException('This subscription cannot be cancelled yet — it has not finished setting up with the payment provider. Try again in a moment.');
        }

        $this->paystack->disableSubscription($subscription->paystack_subscription_code, $subscription->paystack_email_token);

        $subscription->update(['status' => SubscriptionStatus::Cancelled, 'cancelled_at' => now()]);

        SubscriptionCancelled::dispatch($subscription->fresh());
    }
}
