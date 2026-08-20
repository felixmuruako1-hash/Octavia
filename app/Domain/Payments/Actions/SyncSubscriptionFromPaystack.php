<?php

namespace App\Domain\Payments\Actions;

use App\Domain\Payments\Models\Subscription;
use App\Domain\Payments\Models\SubscriptionPlan;
use App\Models\User;
use App\Support\Enums\SubscriptionStatus;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Log;

/**
 * Handles the `subscription.create` webhook — the one place Paystack
 * hands us the subscription_code/email_token we need later to let a
 * learner cancel. There's no reference we generated to match this event
 * against (unlike a Payment), so it's matched by customer email + plan
 * code instead, onto whichever of that user's subscriptions to that plan
 * is still pending/active. Safe to replay: every field here is a plain
 * overwrite with Paystack's own current values.
 */
class SyncSubscriptionFromPaystack
{
    public function handle(array $data): void
    {
        $planCode = $data['plan']['plan_code'] ?? $data['plan_code'] ?? null;
        $email = $data['customer']['email'] ?? null;
        $subscriptionCode = $data['subscription_code'] ?? null;

        if (! $planCode || ! $email || ! $subscriptionCode) {
            Log::warning('Paystack subscription.create webhook missing required fields', ['data' => $data]);

            return;
        }

        $plan = SubscriptionPlan::where('paystack_plan_code', $planCode)->first();
        $user = User::where('email', $email)->first();

        if (! $plan || ! $user) {
            Log::warning('Paystack subscription.create webhook matched no local plan/user', ['plan_code' => $planCode, 'email' => $email]);

            return;
        }

        $subscription = Subscription::where('user_id', $user->id)
            ->where('subscription_plan_id', $plan->id)
            ->whereIn('status', [SubscriptionStatus::Pending, SubscriptionStatus::Active])
            ->latest()
            ->first();

        if (! $subscription) {
            Log::warning('Paystack subscription.create webhook matched no local subscription', ['plan_code' => $planCode, 'email' => $email]);

            return;
        }

        $subscription->update([
            'paystack_subscription_code' => $subscriptionCode,
            'paystack_email_token' => $data['email_token'] ?? $subscription->paystack_email_token,
            'paystack_customer_code' => $data['customer']['customer_code'] ?? $subscription->paystack_customer_code,
            'status' => SubscriptionStatus::Active,
            'current_period_end' => isset($data['next_payment_date'])
                ? Carbon::parse($data['next_payment_date'])
                : $subscription->current_period_end,
        ]);
    }
}
