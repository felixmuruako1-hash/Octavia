<?php

use App\Domain\Courses\Models\Course;
use App\Domain\Payments\Actions\DeactivateSubscriptionFromPaystack;
use App\Domain\Payments\Actions\ExpireStaleSubscriptions;
use App\Domain\Payments\Actions\FulfillPayment;
use App\Domain\Payments\Actions\MarkSubscriptionPastDue;
use App\Domain\Payments\Actions\RecordSubscriptionRenewal;
use App\Domain\Payments\Actions\SyncSubscriptionFromPaystack;
use App\Domain\Payments\Models\Payment;
use App\Domain\Payments\Models\Subscription;
use App\Domain\Payments\Models\SubscriptionPlan;
use App\Models\User;
use App\Support\Enums\SubscriptionStatus;
use Illuminate\Support\Facades\Http;

test('subscribing to a synced plan initiates a payment against the plan code and redirects to checkout', function () {
    Http::fake([
        '*/transaction/initialize' => Http::response([
            'status' => true,
            'data' => ['authorization_url' => 'https://checkout.paystack.com/sub123', 'access_code' => 'abc', 'reference' => 'ref123'],
        ]),
    ]);

    $user = User::factory()->learner()->create();
    $plan = SubscriptionPlan::factory()->synced()->create();

    $this->actingAs($user)
        ->post(route('subscriptions.store', $plan->interval->value))
        ->assertRedirect('https://checkout.paystack.com/sub123');

    $subscription = Subscription::where('user_id', $user->id)->firstOrFail();
    expect($subscription->status->value)->toBe('pending');

    Http::assertSent(fn ($request) => ($request['plan'] ?? null) === $plan->paystack_plan_code);
});

test('subscribing fails for a plan that has not been synced with paystack yet', function () {
    $user = User::factory()->learner()->create();
    $plan = SubscriptionPlan::factory()->create(); // not synced

    $this->actingAs($user)->post(route('subscriptions.store', $plan->interval->value))->assertStatus(422);
});

test('a user with an existing subscription cannot start a second one', function () {
    $user = User::factory()->learner()->create();
    $plan = SubscriptionPlan::factory()->synced()->create();
    Subscription::factory()->create(['user_id' => $user->id, 'subscription_plan_id' => $plan->id]);

    $this->actingAs($user)->post(route('subscriptions.store', $plan->interval->value))->assertStatus(422);
});

test('fulfilling the first subscription charge activates it', function () {
    $user = User::factory()->learner()->create();
    $plan = SubscriptionPlan::factory()->synced()->create();
    $subscription = Subscription::factory()->pending()->create(['user_id' => $user->id, 'subscription_plan_id' => $plan->id]);
    $payment = Payment::factory()->create([
        'user_id' => $user->id,
        'payable_type' => $subscription->getMorphClass(),
        'payable_id' => $subscription->id,
        'amount_cents' => $plan->price_cents,
        'status' => 'pending',
    ]);

    app(FulfillPayment::class)->handle($payment->reference, [
        'status' => 'success',
        'amount' => $plan->price_cents,
        'reference' => $payment->reference,
    ]);

    expect($subscription->fresh()->status->value)->toBe('active')
        ->and($subscription->fresh()->current_period_end)->not->toBeNull()
        ->and($subscription->fresh()->hasAccess())->toBeTrue();
});

test('the subscription.create webhook fills in the paystack subscription code and email token', function () {
    $user = User::factory()->learner()->create();
    $plan = SubscriptionPlan::factory()->synced()->create();
    $subscription = Subscription::factory()->pending()->create(['user_id' => $user->id, 'subscription_plan_id' => $plan->id]);

    app(SyncSubscriptionFromPaystack::class)->handle([
        'subscription_code' => 'SUB_abc123',
        'email_token' => 'tok_xyz',
        'next_payment_date' => now()->addMonth()->toIso8601String(),
        'plan' => ['plan_code' => $plan->paystack_plan_code],
        'customer' => ['email' => $user->email, 'customer_code' => 'CUS_abc'],
    ]);

    expect($subscription->fresh()->paystack_subscription_code)->toBe('SUB_abc123')
        ->and($subscription->fresh()->paystack_email_token)->toBe('tok_xyz')
        ->and($subscription->fresh()->status->value)->toBe('active');
});

test('a renewal charge.success with no matching local payment extends the period and records a payment', function () {
    $user = User::factory()->learner()->create();
    $plan = SubscriptionPlan::factory()->synced()->create();
    $subscription = Subscription::factory()->create([
        'user_id' => $user->id,
        'subscription_plan_id' => $plan->id,
        'paystack_subscription_code' => 'SUB_renew1',
        'current_period_end' => now()->addDay(), // about to renew
    ]);
    $originalPeriodEnd = $subscription->current_period_end;

    app(RecordSubscriptionRenewal::class)->handle([
        'reference' => 'paystack_auto_ref_1',
        'subscription_code' => 'SUB_renew1',
        'amount' => $plan->price_cents,
        'currency' => 'NGN',
        'plan' => ['plan_code' => $plan->paystack_plan_code],
    ]);

    expect(Payment::where('reference', 'paystack_auto_ref_1')->where('status', 'success')->exists())->toBeTrue()
        ->and($subscription->fresh()->current_period_end->greaterThan($originalPeriodEnd))->toBeTrue();

    // Idempotent: a retried webhook for the same Paystack reference must not extend twice.
    $periodAfterFirst = $subscription->fresh()->current_period_end;
    app(RecordSubscriptionRenewal::class)->handle([
        'reference' => 'paystack_auto_ref_1',
        'subscription_code' => 'SUB_renew1',
        'amount' => $plan->price_cents,
        'currency' => 'NGN',
        'plan' => ['plan_code' => $plan->paystack_plan_code],
    ]);
    expect($subscription->fresh()->current_period_end->equalTo($periodAfterFirst))->toBeTrue();
});

test('a failed renewal invoice marks the subscription past due but access continues during the grace period', function () {
    $user = User::factory()->learner()->create();
    $subscription = Subscription::factory()->create([
        'user_id' => $user->id,
        'paystack_subscription_code' => 'SUB_fail1',
        'current_period_end' => now()->addDays(3),
    ]);

    app(MarkSubscriptionPastDue::class)->handle(['subscription' => ['subscription_code' => 'SUB_fail1']]);

    expect($subscription->fresh()->status->value)->toBe('past_due')
        ->and($subscription->fresh()->hasAccess())->toBeTrue();
});

test('the subscription.disable webhook cancels the subscription', function () {
    $subscription = Subscription::factory()->create(['paystack_subscription_code' => 'SUB_disable1']);

    app(DeactivateSubscriptionFromPaystack::class)->handle(['subscription_code' => 'SUB_disable1']);

    expect($subscription->fresh()->status->value)->toBe('cancelled')
        ->and($subscription->fresh()->cancelled_at)->not->toBeNull();
});

test('cancelling a subscription keeps access until the period ends', function () {
    $user = User::factory()->learner()->create();
    $subscription = Subscription::factory()->create([
        'user_id' => $user->id,
        'paystack_subscription_code' => 'SUB_cancelme',
        'paystack_email_token' => 'tok_cancelme',
        'current_period_end' => now()->addDays(10),
    ]);

    Http::fake(['*/subscription/disable' => Http::response(['status' => true])]);

    $this->actingAs($user)
        ->post(route('subscriptions.cancel', $subscription->ulid))
        ->assertRedirect(route('subscriptions.index'));

    expect($subscription->fresh()->status->value)->toBe('cancelled')
        ->and($subscription->fresh()->hasAccess())->toBeTrue();
});

test('a user cannot cancel another user\'s subscription', function () {
    $owner = User::factory()->learner()->create();
    $intruder = User::factory()->learner()->create();
    $subscription = Subscription::factory()->create(['user_id' => $owner->id]);

    $this->actingAs($intruder)->post(route('subscriptions.cancel', $subscription->ulid))->assertForbidden();
});

test('expiring stale subscriptions flips status once the period has lapsed', function () {
    $lapsed = Subscription::factory()->create(['status' => SubscriptionStatus::Active, 'current_period_end' => now()->subDays(2)]);
    $current = Subscription::factory()->create(['status' => SubscriptionStatus::Active, 'current_period_end' => now()->addDays(2)]);

    app(ExpireStaleSubscriptions::class)->handle();

    expect($lapsed->fresh()->status->value)->toBe('expired')
        ->and($current->fresh()->status->value)->toBe('active');
});

test('an actively subscribed learner can start a course covered by the subscription without paying', function () {
    $user = User::factory()->learner()->create();
    Subscription::factory()->create(['user_id' => $user->id]);
    $course = Course::factory()->create(['is_free' => false, 'price_cents' => 500000, 'excluded_from_subscription' => false]);

    $this->actingAs($user)
        ->post(route('courses.enroll', $course->slug))
        ->assertRedirect(route('courses.show', $course->slug));

    expect($course->isEnrolledBy($user->fresh()))->toBeTrue();
});

test('a subscription does not grant access to a course explicitly excluded from it', function () {
    $user = User::factory()->learner()->create();
    Subscription::factory()->create(['user_id' => $user->id]);
    $course = Course::factory()->create(['is_free' => false, 'price_cents' => 500000, 'excluded_from_subscription' => true]);

    $this->actingAs($user)->post(route('courses.enroll', $course->slug))->assertForbidden();
});

test('a paid course cannot be free-enrolled without a subscription or free pricing', function () {
    $user = User::factory()->learner()->create();
    $course = Course::factory()->create(['is_free' => false, 'price_cents' => 500000]);

    $this->actingAs($user)->post(route('courses.enroll', $course->slug))->assertForbidden();
});

test('the webhook routes a real renewal charge.success (no local payment, has a plan) to the renewal path', function () {
    $user = User::factory()->learner()->create();
    $plan = SubscriptionPlan::factory()->synced()->create();
    $subscription = Subscription::factory()->create([
        'user_id' => $user->id,
        'subscription_plan_id' => $plan->id,
        'paystack_subscription_code' => 'SUB_webhook1',
        'current_period_end' => now()->addDay(),
    ]);

    $body = json_encode([
        'event' => 'charge.success',
        'data' => [
            'reference' => 'paystack_generated_ref_999',
            'subscription_code' => 'SUB_webhook1',
            'amount' => $plan->price_cents,
            'currency' => 'NGN',
            'plan' => ['plan_code' => $plan->paystack_plan_code],
        ],
    ]);
    $signature = hash_hmac('sha512', $body, config('services.paystack.secret_key'));

    $this->call('POST', route('payments.webhook'), [], [], [], [
        'HTTP_x-paystack-signature' => $signature,
        'CONTENT_TYPE' => 'application/json',
    ], $body)->assertOk();

    expect(Payment::where('reference', 'paystack_generated_ref_999')->where('status', 'success')->exists())->toBeTrue();
});

test('the webhook applies subscription.disable end to end', function () {
    $subscription = Subscription::factory()->create(['paystack_subscription_code' => 'SUB_webhook_disable']);

    $body = json_encode(['event' => 'subscription.disable', 'data' => ['subscription_code' => 'SUB_webhook_disable']]);
    $signature = hash_hmac('sha512', $body, config('services.paystack.secret_key'));

    $this->call('POST', route('payments.webhook'), [], [], [], [
        'HTTP_x-paystack-signature' => $signature,
        'CONTENT_TYPE' => 'application/json',
    ], $body)->assertOk();

    expect($subscription->fresh()->status->value)->toBe('cancelled');
});
