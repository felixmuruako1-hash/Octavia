<?php

use App\Domain\Cohorts\Models\Cohort;
use App\Domain\Cohorts\Models\CohortEnrollment;
use App\Domain\Courses\Models\Course;
use App\Domain\Notifications\Notifications\CohortPaidTierUnlockedNotification;
use App\Domain\Payments\Actions\FulfillPayment;
use App\Domain\Payments\Models\Payment;
use App\Models\User;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Notification;

test('initiating a cohort purchase creates a pending payment and redirects to checkout', function () {
    Http::fake([
        '*/transaction/initialize' => Http::response([
            'status' => true,
            'data' => ['authorization_url' => 'https://checkout.paystack.com/abc123', 'access_code' => 'abc', 'reference' => 'ref123'],
        ]),
    ]);

    $user = User::factory()->learner()->create();
    $enrollment = CohortEnrollment::factory()->create(['user_id' => $user->id, 'price_cents' => 400000]);

    $this->actingAs($user)
        ->post(route('cohorts.purchase', $enrollment))
        ->assertRedirect('https://checkout.paystack.com/abc123');

    expect(Payment::where('payable_type', CohortEnrollment::class)->where('payable_id', $enrollment->id)->exists())->toBeTrue();
});

test('another user cannot initiate a purchase for someone else\'s cohort enrollment', function () {
    $owner = User::factory()->learner()->create();
    $stranger = User::factory()->learner()->create();
    $enrollment = CohortEnrollment::factory()->create(['user_id' => $owner->id]);

    $this->actingAs($stranger)->post(route('cohorts.purchase', $enrollment))->assertForbidden();
});

test('fulfilling a verified cohort payment unlocks the paid tier and notifies the student', function () {
    Notification::fake();

    $user = User::factory()->learner()->create();
    $cohort = Cohort::factory()->create();
    $course = Course::factory()->create(['is_cohort_exclusive' => true]);
    $enrollment = CohortEnrollment::factory()->create([
        'cohort_id' => $cohort->id,
        'user_id' => $user->id,
        'course_id' => $course->id,
        'price_cents' => 400000,
    ]);

    $payment = Payment::factory()->create([
        'user_id' => $user->id,
        'payable_type' => CohortEnrollment::class,
        'payable_id' => $enrollment->id,
        'amount_cents' => 400000,
        'status' => 'pending',
    ]);

    app(FulfillPayment::class)->handle($payment->reference, [
        'status' => 'success',
        'amount' => 400000,
        'reference' => $payment->reference,
    ]);

    $enrollment->refresh();
    expect($enrollment->status->value)->toBe('paid')
        ->and($enrollment->paid_at)->not->toBeNull()
        ->and($enrollment->hasAccess())->toBeTrue();

    Notification::assertSentTo($user, CohortPaidTierUnlockedNotification::class);
});
