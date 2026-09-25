<?php

use App\Domain\Cohorts\Models\Cohort;
use App\Domain\Cohorts\Models\CohortEnrollment;
use App\Domain\Courses\Models\Course;
use App\Models\User;
use App\Support\Enums\PublishStatus;

function makeCohortWithTracks(int $trackCount = 2): Cohort
{
    $cohort = Cohort::factory()->create();

    foreach (range(1, $trackCount) as $order) {
        $course = Course::factory()->create([
            'status' => PublishStatus::Published,
            'published_at' => now(),
            'is_free' => false,
            'is_cohort_exclusive' => true,
        ]);

        $cohort->courses()->attach($course->id, ['price_cents' => 4_000_000, 'currency' => 'NGN', 'order' => $order]);
    }

    return $cohort->fresh('courses');
}

test('a guest can sign up for a cohort, creating an account and an enrollment', function () {
    $cohort = makeCohortWithTracks();
    $course = $cohort->courses->first();

    $response = $this->post(route('cohorts.signup.store', $cohort), [
        'name' => 'Ada Lovelace',
        'email' => 'ada@example.com',
        'phone' => '08012345678',
        'password' => 'password',
        'password_confirmation' => 'password',
        'course_id' => $course->id,
    ]);

    $response->assertRedirect(route('cohorts.dashboard', $cohort));

    $user = User::where('email', 'ada@example.com')->firstOrFail();
    expect($user->hasRole('learner'))->toBeTrue()
        ->and($user->phone)->toBe('08012345678');

    $enrollment = CohortEnrollment::where(['cohort_id' => $cohort->id, 'user_id' => $user->id])->first();
    expect($enrollment)->not->toBeNull()
        ->and($enrollment->course_id)->toBe($course->id)
        ->and($enrollment->status->value)->toBe('trial')
        ->and($course->isEnrolledBy($user))->toBeTrue();
});

test('a guest signup without a phone number fails validation and creates no account', function () {
    $cohort = makeCohortWithTracks();
    $course = $cohort->courses->first();

    $this->post(route('cohorts.signup.store', $cohort), [
        'name' => 'Ada Lovelace',
        'email' => 'ada@example.com',
        'password' => 'password',
        'password_confirmation' => 'password',
        'course_id' => $course->id,
    ])->assertSessionHasErrors('phone');

    expect(User::where('email', 'ada@example.com')->exists())->toBeFalse();
});

test('signup rejects a course that does not belong to the cohort', function () {
    $cohort = makeCohortWithTracks();
    $otherCourse = Course::factory()->create();

    $this->post(route('cohorts.signup.store', $cohort), [
        'name' => 'Ada Lovelace',
        'email' => 'ada@example.com',
        'phone' => '08012345678',
        'password' => 'password',
        'password_confirmation' => 'password',
        'course_id' => $otherCourse->id,
    ])->assertSessionHasErrors('course_id');

    expect(User::where('email', 'ada@example.com')->exists())->toBeFalse();
});

test('an already-authenticated user without a phone on file must supply one to enroll', function () {
    $cohort = makeCohortWithTracks();
    $course = $cohort->courses->first();
    $user = User::factory()->learner()->create(['phone' => null]);

    $this->actingAs($user)
        ->post(route('cohorts.signup.store', $cohort), ['course_id' => $course->id])
        ->assertSessionHasErrors('phone');

    expect(CohortEnrollment::where(['cohort_id' => $cohort->id, 'user_id' => $user->id])->exists())->toBeFalse();

    $this->actingAs($user)
        ->post(route('cohorts.signup.store', $cohort), ['course_id' => $course->id, 'phone' => '08099999999'])
        ->assertRedirect(route('cohorts.dashboard', $cohort));

    expect($user->fresh()->phone)->toBe('08099999999');
    expect(CohortEnrollment::where(['cohort_id' => $cohort->id, 'user_id' => $user->id])->exists())->toBeTrue();
});

test('an already-authenticated user with a phone on file can still update it on signup', function () {
    $cohort = makeCohortWithTracks();
    $course = $cohort->courses->first();
    $user = User::factory()->learner()->create(['phone' => '08011111111']);

    $this->actingAs($user)
        ->post(route('cohorts.signup.store', $cohort), ['course_id' => $course->id, 'phone' => '08022222222'])
        ->assertRedirect(route('cohorts.dashboard', $cohort));

    expect($user->fresh()->phone)->toBe('08022222222');
});

test('every cohort course is also auto-enrolled into the shared career toolkit course, if it exists', function () {
    $toolkit = Course::factory()->create([
        'title' => 'Cohort Career Toolkit',
        'slug' => 'cohort-career-toolkit',
        'status' => PublishStatus::Published,
        'published_at' => now(),
        'is_cohort_exclusive' => true,
    ]);

    $cohort = makeCohortWithTracks(1);
    $course = $cohort->courses->first();
    $user = User::factory()->learner()->create();

    $this->actingAs($user)->post(route('cohorts.signup.store', $cohort), ['course_id' => $course->id, 'phone' => '08012345678']);

    expect($toolkit->isEnrolledBy($user->fresh()))->toBeTrue();
});
