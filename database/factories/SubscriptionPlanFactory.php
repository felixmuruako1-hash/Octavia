<?php

namespace Database\Factories;

use App\Domain\Payments\Models\SubscriptionPlan;
use App\Support\Enums\SubscriptionInterval;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<SubscriptionPlan>
 */
class SubscriptionPlanFactory extends Factory
{
    protected $model = SubscriptionPlan::class;

    /**
     * Only 3 intervals exist and `interval` is unique in the database —
     * `fake()->unique()` would work per-test but its "seen" set isn't
     * reset between tests in the same process, so it eventually exhausts
     * across a full suite run. Cycling deterministically sidesteps that
     * entirely: consecutive calls (the only case that could collide) are
     * always different intervals.
     */
    private static int $cursor = 0;

    public function definition(): array
    {
        $interval = SubscriptionInterval::cases()[self::$cursor++ % 3];

        return [
            'ulid' => (string) Str::ulid(),
            'interval' => $interval,
            'name' => $interval->label(),
            'price_cents' => match ($interval) {
                SubscriptionInterval::Monthly => 1500000,
                SubscriptionInterval::Quarterly => 4000000,
                SubscriptionInterval::Yearly => 14000000,
            },
            'currency' => 'NGN',
            'is_active' => true,
        ];
    }

    public function synced(): static
    {
        return $this->state(fn () => ['paystack_plan_code' => 'PLN_'.Str::lower(Str::random(10))]);
    }
}
