<?php

namespace App\Domain\Payments\Actions;

use App\Domain\Payments\Models\Payment;
use App\Domain\Payments\Models\Subscription;
use App\Support\Enums\PaymentStatus;
use App\Support\Enums\SubscriptionStatus;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

/**
 * Handles a `charge.success` webhook for a charge we never initiated
 * ourselves — Paystack auto-debited the saved card for a renewal. There's
 * no pre-created Payment row to look up by reference here (that's how the
 * webhook controller tells a renewal apart from a charge we started), so
 * this both records the Payment and extends the subscription in one go.
 * Idempotent via `Payment::firstOrCreate` keyed on Paystack's own
 * (globally unique) transaction reference.
 */
class RecordSubscriptionRenewal
{
    public function handle(array $data): void
    {
        $subscriptionCode = $data['subscription_code'] ?? $data['plan']['subscription_code'] ?? null;
        $reference = $data['reference'] ?? null;

        if (! $subscriptionCode || ! $reference) {
            Log::warning('Paystack renewal charge.success webhook missing subscription_code/reference', ['data' => $data]);

            return;
        }

        DB::transaction(function () use ($subscriptionCode, $reference, $data) {
            $subscription = Subscription::where('paystack_subscription_code', $subscriptionCode)
                ->lockForUpdate()
                ->first();

            if (! $subscription) {
                Log::warning('Paystack renewal charge.success webhook matched no local subscription', ['subscription_code' => $subscriptionCode]);

                return;
            }

            $payment = Payment::firstOrCreate(
                ['reference' => $reference],
                [
                    'user_id' => $subscription->user_id,
                    'payable_type' => $subscription->getMorphClass(),
                    'payable_id' => $subscription->id,
                    'amount_cents' => (int) ($data['amount'] ?? 0),
                    'currency' => $data['currency'] ?? 'NGN',
                    'status' => PaymentStatus::Success,
                    'gateway' => 'paystack',
                    'gateway_response' => $data,
                    'paid_at' => now(),
                ]
            );

            // A retried webhook for a renewal we've already recorded must
            // not extend the period a second time.
            if (! $payment->wasRecentlyCreated) {
                return;
            }

            $subscription->update([
                'status' => SubscriptionStatus::Active,
                'current_period_end' => $subscription->plan->interval->addOnePeriodTo(
                    $subscription->current_period_end?->isFuture() ? $subscription->current_period_end : now()
                ),
            ]);
        });
    }
}
