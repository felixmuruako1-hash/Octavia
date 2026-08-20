<?php

namespace App\Domain\Payments\Actions;

use App\Domain\Payments\Events\SubscriptionPaymentFailed;
use App\Domain\Payments\Models\Subscription;
use App\Support\Enums\SubscriptionStatus;
use Illuminate\Support\Facades\Log;

/**
 * Handles `invoice.payment_failed` — a renewal charge attempt failed.
 * Paystack retries a few times before eventually firing
 * `subscription.disable`; PastDue is the grace window in between, during
 * which Subscription::hasAccess() still returns true.
 */
class MarkSubscriptionPastDue
{
    public function handle(array $data): void
    {
        $subscriptionCode = $data['subscription']['subscription_code'] ?? $data['subscription_code'] ?? null;

        if (! $subscriptionCode) {
            Log::warning('Paystack invoice.payment_failed webhook missing subscription_code', ['data' => $data]);

            return;
        }

        $subscription = Subscription::where('paystack_subscription_code', $subscriptionCode)->first();

        if (! $subscription || $subscription->status === SubscriptionStatus::PastDue) {
            return;
        }

        $subscription->update(['status' => SubscriptionStatus::PastDue]);

        SubscriptionPaymentFailed::dispatch($subscription->fresh());
    }
}
