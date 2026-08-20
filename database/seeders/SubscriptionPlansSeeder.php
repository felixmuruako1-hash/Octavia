<?php

namespace Database\Seeders;

use App\Domain\Payments\Models\SubscriptionPlan;
use App\Support\Enums\SubscriptionInterval;
use Illuminate\Database\Seeder;

/**
 * Seeds the three fixed pricing tiers — not synced with Paystack here
 * (that requires a live API call, done from the admin screen once
 * PAYSTACK_SECRET_KEY is configured for the environment). Defaults are
 * placeholder NGN prices an admin is expected to adjust before syncing.
 */
class SubscriptionPlansSeeder extends Seeder
{
    public function run(): void
    {
        $defaults = [
            SubscriptionInterval::Monthly->value => 1500000,
            SubscriptionInterval::Quarterly->value => 4000000,
            SubscriptionInterval::Yearly->value => 14000000,
        ];

        foreach (SubscriptionInterval::cases() as $interval) {
            SubscriptionPlan::firstOrCreate(
                ['interval' => $interval->value],
                [
                    'name' => $interval->label(),
                    'price_cents' => $defaults[$interval->value],
                    'currency' => 'NGN',
                    'is_active' => true,
                ]
            );
        }
    }
}
