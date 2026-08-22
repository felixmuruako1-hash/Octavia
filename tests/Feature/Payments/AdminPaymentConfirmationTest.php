<?php

use App\Domain\Courses\Models\Course;
use App\Domain\Payments\Models\Payment;
use App\Models\User;
use App\Support\Enums\PublishStatus;
use Illuminate\Support\Facades\Http;

test('an administrator can manually confirm a pending payment and it records who confirmed it', function () {
    Http::fake([
        '*/transaction/verify/*' => Http::response([
            'status' => true,
            'data' => ['status' => 'success', 'amount' => 9900],
        ]),
    ]);

    $admin = User::factory()->administrator()->create();
    $learner = User::factory()->learner()->create();
    $course = Course::factory()->create(['status' => PublishStatus::Published, 'published_at' => now()]);
    $payment = Payment::factory()->create([
        'user_id' => $learner->id,
        'payable_type' => (new Course)->getMorphClass(),
        'payable_id' => $course->id,
        'amount_cents' => 9900,
        'status' => 'pending',
    ]);

    $this->actingAs($admin)
        ->post(route('admin.payments.confirm', $payment))
        ->assertRedirect()
        ->assertSessionHas('status', 'payment-confirmed');

    $payment->refresh();

    expect($payment->status->value)->toBe('success')
        ->and($payment->confirmed_by)->toBe($admin->id)
        ->and($payment->manually_confirmed_at)->not->toBeNull()
        ->and($course->isEnrolledBy($learner->fresh()))->toBeTrue();
});

test('confirming a payment paystack still reports as unsuccessful does not fulfill it', function () {
    Http::fake([
        '*/transaction/verify/*' => Http::response([
            'status' => true,
            'data' => ['status' => 'abandoned', 'amount' => 9900],
        ]),
    ]);

    $admin = User::factory()->administrator()->create();
    $learner = User::factory()->learner()->create();
    $course = Course::factory()->create();
    $payment = Payment::factory()->create([
        'user_id' => $learner->id,
        'payable_type' => (new Course)->getMorphClass(),
        'payable_id' => $course->id,
        'amount_cents' => 9900,
        'status' => 'pending',
    ]);

    $this->actingAs($admin)
        ->post(route('admin.payments.confirm', $payment))
        ->assertRedirect()
        ->assertSessionHasErrors('confirm');

    expect($payment->fresh()->status->value)->toBe('failed')
        ->and($payment->fresh()->confirmed_by)->toBeNull();
});

test('confirming an already-successful payment is a no-op', function () {
    $admin = User::factory()->administrator()->create();
    $learner = User::factory()->learner()->create();
    $course = Course::factory()->create();
    $payment = Payment::factory()->create([
        'user_id' => $learner->id,
        'payable_type' => (new Course)->getMorphClass(),
        'payable_id' => $course->id,
        'status' => 'success',
    ]);

    $this->actingAs($admin)
        ->post(route('admin.payments.confirm', $payment))
        ->assertRedirect()
        ->assertSessionHas('status', 'payment-already-confirmed');

    expect($payment->fresh()->confirmed_by)->toBeNull();
});

test('a non-administrator cannot confirm a payment', function () {
    $learner = User::factory()->learner()->create();
    $course = Course::factory()->create();
    $payment = Payment::factory()->create([
        'user_id' => $learner->id,
        'payable_type' => (new Course)->getMorphClass(),
        'payable_id' => $course->id,
        'status' => 'pending',
    ]);

    $this->actingAs($learner)
        ->post(route('admin.payments.confirm', $payment))
        ->assertForbidden();
});
