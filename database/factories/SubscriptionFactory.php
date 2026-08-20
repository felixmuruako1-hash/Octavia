<?php

namespace Database\Factories;

use App\Domain\Payments\Models\Subscription;
use App\Domain\Payments\Models\SubscriptionPlan;
use App\Models\User;
use App\Support\Enums\SubscriptionStatus;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Subscription>
 */
class SubscriptionFactory extends Factory
{
    protected $model = Subscription::class;

    public function definition(): array
    {
        return [
            'ulid' => (string) Str::ulid(),
            'user_id' => User::factory(),
            'subscription_plan_id' => SubscriptionPlan::factory(),
            'paystack_customer_code' => 'CUS_'.Str::lower(Str::random(10)),
            'paystack_subscription_code' => 'SUB_'.Str::lower(Str::random(10)),
            'paystack_email_token' => Str::random(20),
            'status' => SubscriptionStatus::Active,
            'current_period_end' => now()->addMonth(),
        ];
    }

    public function pending(): static
    {
        return $this->state(fn () => [
            'paystack_subscription_code' => null,
            'paystack_email_token' => null,
            'status' => SubscriptionStatus::Pending,
            'current_period_end' => null,
        ]);
    }
}
