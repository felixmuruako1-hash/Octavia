<?php

use App\Domain\Payments\Models\SubscriptionPlan;
use App\Models\User;
use Illuminate\Support\Facades\Http;

test('a non-administrator cannot manage subscription plans', function () {
    $learner = User::factory()->learner()->create();
    $instructor = User::factory()->instructor()->create();
    $plan = SubscriptionPlan::factory()->create();

    $this->actingAs($learner)->get(route('admin.subscription-plans.index'))->assertForbidden();
    // Subscription pricing is finance config, not content authorship — unlike
    // Tracks/Categories, instructors don't get this one either.
    $this->actingAs($instructor)->get(route('admin.subscription-plans.index'))->assertForbidden();
    $this->actingAs($learner)->put(route('admin.subscription-plans.update', $plan->interval->value), ['name' => 'x', 'price_cents' => 1, 'currency' => 'NGN'])->assertForbidden();
});

test('an administrator can edit price before a plan is synced with paystack', function () {
    $admin = User::factory()->administrator()->create();
    $plan = SubscriptionPlan::factory()->create(['price_cents' => 1000000]);

    $this->actingAs($admin)->put(route('admin.subscription-plans.update', $plan->interval->value), [
        'name' => $plan->name,
        'price_cents' => 2000000,
        'currency' => 'NGN',
        'is_active' => '1',
    ])->assertRedirect();

    expect($plan->fresh()->price_cents)->toBe(2000000);
});

test('syncing a plan with paystack locks its price', function () {
    Http::fake([
        '*/plan' => Http::response(['status' => true, 'data' => ['plan_code' => 'PLN_new123']]),
    ]);

    $admin = User::factory()->administrator()->create();
    $plan = SubscriptionPlan::factory()->create();

    $this->actingAs($admin)->post(route('admin.subscription-plans.sync', $plan->interval->value))->assertRedirect();

    expect($plan->fresh()->paystack_plan_code)->toBe('PLN_new123');

    // Price is now locked — only is_active is honored post-sync.
    $this->actingAs($admin)->put(route('admin.subscription-plans.update', $plan->interval->value), [
        'name' => 'Ignored',
        'price_cents' => 999,
        'currency' => 'USD',
        'is_active' => '0',
    ])->assertRedirect();

    expect($plan->fresh()->price_cents)->toBe($plan->price_cents)
        ->and($plan->fresh()->is_active)->toBeFalse();
});
