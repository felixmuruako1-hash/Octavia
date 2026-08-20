<?php

namespace App\Domain\Payments\Actions;

use App\Domain\Payments\Models\Subscription;
use App\Support\Enums\SubscriptionStatus;

/**
 * Cosmetic/reporting cleanup, not an access-control mechanism —
 * Subscription::hasAccess() already stops granting access the moment
 * `current_period_end` passes regardless of `status`. This just flips the
 * stored status to Expired for subscriptions whose period lapsed without
 * ever getting a renewal or `subscription.disable` webhook, so admin
 * listings and the learner's own subscription page don't keep showing a
 * lapsed subscription as "Active."
 */
class ExpireStaleSubscriptions
{
    public function handle(): int
    {
        return Subscription::whereIn('status', [SubscriptionStatus::Active, SubscriptionStatus::PastDue, SubscriptionStatus::Cancelled])
            ->whereNotNull('current_period_end')
            ->where('current_period_end', '<', now()->subDay())
            ->update(['status' => SubscriptionStatus::Expired]);
    }
}
