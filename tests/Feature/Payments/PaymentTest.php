<?php

use App\Domain\Courses\Models\Course;
use App\Domain\Payments\Actions\FulfillPayment;
use App\Domain\Payments\Actions\InitiatePayment;
use App\Domain\Payments\Models\Payment;
use App\Models\User;
use App\Support\Enums\PublishStatus;
use Illuminate\Support\Facades\Http;

test('initiating a payment creates a pending payment row and returns an authorization url', function () {
    Http::fake([
        '*/transaction/initialize' => Http::response([
            'status' => true,
            'data' => ['authorization_url' => 'https://checkout.paystack.com/abc123', 'access_code' => 'abc', 'reference' => 'ref123'],
        ]),
    ]);

    $user = User::factory()->learner()->create();
    $course = Course::factory()->create(['is_free' => false, 'price_cents' => 9900]);

    $result = app(InitiatePayment::class)->handle($user, $course, 9900);

    expect($result['payment']->status->value)->toBe('pending')
        ->and($result['authorization_url'])->toBe('https://checkout.paystack.com/abc123');
});

test('checkout is blocked for a course with an incomplete prerequisite, before any payment is initiated', function () {
    $user = User::factory()->learner()->create();
    $prerequisite = Course::factory()->create();
    $course = Course::factory()->create(['status' => PublishStatus::Published, 'published_at' => now(), 'is_free' => false, 'price_cents' => 9900]);
    $course->prerequisites()->attach($prerequisite->id);

    $this->actingAs($user)
        ->post(route('payments.purchase', $course->slug))
        ->assertStatus(422);

    expect(Payment::where('user_id', $user->id)->exists())->toBeFalse();
});

test('a rejected gateway key marks the payment failed and returns the user to checkout with an error', function () {
    Http::fake([
        '*/transaction/initialize' => Http::response(['status' => false, 'message' => 'Invalid key'], 401),
    ]);

    $user = User::factory()->learner()->create();
    $course = Course::factory()->create(['status' => PublishStatus::Published, 'published_at' => now(), 'is_free' => false, 'price_cents' => 9900]);

    $this->actingAs($user)
        ->post(route('payments.purchase', $course->slug))
        ->assertRedirect()
        ->assertSessionHasErrors('purchase');

    expect(Payment::where('user_id', $user->id)->first()->status->value)->toBe('failed');
});

test('fulfilling a verified successful payment enrolls the user and is idempotent', function () {
    $user = User::factory()->learner()->create();
    $course = Course::factory()->create(['status' => PublishStatus::Published, 'published_at' => now()]);
    $payment = Payment::factory()->create([
        'user_id' => $user->id,
        'payable_type' => (new Course)->getMorphClass(),
        'payable_id' => $course->id,
        'amount_cents' => 9900,
        'status' => 'pending',
    ]);

    $verified = ['status' => 'success', 'amount' => 9900, 'reference' => $payment->reference];

    app(FulfillPayment::class)->handle($payment->reference, $verified);

    expect($course->isEnrolledBy($user->fresh()))->toBeTrue()
        ->and($payment->fresh()->status->value)->toBe('success');

    // Idempotent: processing the same reference again must not enroll twice.
    app(FulfillPayment::class)->handle($payment->reference, $verified);
    expect($course->enrollments()->where('user_id', $user->id)->count())->toBe(1);
});

test('a mismatched amount is not fulfilled and marks the payment failed', function () {
    $user = User::factory()->learner()->create();
    $course = Course::factory()->create();
    $payment = Payment::factory()->create([
        'user_id' => $user->id,
        'payable_type' => (new Course)->getMorphClass(),
        'payable_id' => $course->id,
        'amount_cents' => 9900,
        'status' => 'pending',
    ]);

    app(FulfillPayment::class)->handle($payment->reference, ['status' => 'success', 'amount' => 1, 'reference' => $payment->reference]);

    expect($payment->fresh()->status->value)->toBe('failed')
        ->and($course->isEnrolledBy($user->fresh()))->toBeFalse();
});

test('the webhook rejects requests with an invalid signature', function () {
    $this->postJson(route('payments.webhook'), ['event' => 'charge.success', 'data' => ['reference' => 'x']])
        ->assertStatus(401);
});

test('the webhook accepts a correctly signed payload and fulfills the payment', function () {
    Http::fake([
        '*/transaction/verify/*' => Http::response([
            'status' => true,
            'data' => ['status' => 'success', 'amount' => 9900],
        ]),
    ]);

    $user = User::factory()->learner()->create();
    $course = Course::factory()->create();
    $payment = Payment::factory()->create([
        'user_id' => $user->id,
        'payable_type' => (new Course)->getMorphClass(),
        'payable_id' => $course->id,
        'amount_cents' => 9900,
        'status' => 'pending',
    ]);

    $body = json_encode(['event' => 'charge.success', 'data' => ['reference' => $payment->reference]]);
    $signature = hash_hmac('sha512', $body, config('services.paystack.secret_key'));

    $this->call('POST', route('payments.webhook'), [], [], [], [
        'HTTP_x-paystack-signature' => $signature,
        'CONTENT_TYPE' => 'application/json',
    ], $body)->assertOk();

    expect($payment->fresh()->status->value)->toBe('success')
        ->and($course->isEnrolledBy($user->fresh()))->toBeTrue();
});
