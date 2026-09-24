<?php

use App\Domain\Cohorts\Models\Cohort;
use App\Domain\Cohorts\Models\CohortEnrollment;
use App\Domain\Courses\Models\Course;
use App\Models\User;

test('an administrator can create a cohort, attach a track with a price, and publish it', function () {
    $admin = User::factory()->administrator()->create();
    $course = Course::factory()->create(['is_cohort_exclusive' => true]);

    $this->actingAs($admin)
        ->post(route('admin.cohorts.store'), [
            'title' => 'Cohort 2',
            'description' => 'The second cohort.',
            'free_weeks' => 2,
        ])
        ->assertRedirect();

    $cohort = Cohort::where('title', 'Cohort 2')->firstOrFail();
    expect($cohort->status->value)->toBe('draft');

    $this->actingAs($admin)
        ->post(route('admin.cohorts.courses.attach', $cohort->slug), [
            'course_id' => $course->id,
            'price_cents' => 4_000_000,
        ])
        ->assertRedirect();

    expect($cohort->courses()->count())->toBe(1)
        ->and($cohort->courses()->first()->pivot->price_cents)->toBe(4_000_000);

    $this->actingAs($admin)
        ->put(route('admin.cohorts.status', $cohort->slug), ['status' => 'published'])
        ->assertRedirect();

    expect($cohort->fresh()->status->value)->toBe('published');
});

test('a non-administrator cannot manage cohorts', function () {
    $learner = User::factory()->learner()->create();

    $this->actingAs($learner)->get(route('admin.cohorts.index'))->assertForbidden();
    $this->actingAs($learner)->get(route('admin.cohorts.create'))->assertForbidden();
});

test('an administrator can schedule a live session and attaching a recording marks it completed', function () {
    $admin = User::factory()->administrator()->create();
    $course = Course::factory()->create(['is_cohort_exclusive' => true]);
    $cohort = Cohort::factory()->create();
    $cohort->courses()->attach($course->id, ['price_cents' => 4_000_000, 'currency' => 'NGN', 'order' => 1]);

    $this->actingAs($admin)->post(route('admin.cohort-sessions.store', $cohort->slug), [
        'course_id' => $course->id,
        'week_number' => 1,
        'title' => 'Kickoff',
        'scheduled_at' => now()->addDay()->format('Y-m-d\TH:i'),
        'duration_minutes' => 60,
        'meeting_url' => 'https://meet.example.com/kickoff',
    ])->assertRedirect();

    $session = $cohort->sessions()->firstOrFail();

    $this->actingAs($admin)->post(route('admin.cohort-sessions.recording.attach', [$cohort->slug, $session->ulid]), [
        'recording_url' => 'https://example.com/recording.mp4',
    ])->assertRedirect();

    expect($session->fresh()->status->value)->toBe('completed')
        ->and($session->fresh()->recording_url)->toBe('https://example.com/recording.mp4');
});

test('an administrator can flag a cohort student as referral-eligible', function () {
    $admin = User::factory()->administrator()->create();
    $enrollment = CohortEnrollment::factory()->create();

    $this->actingAs($admin)
        ->put(route('admin.cohort-enrollments.referral', $enrollment->ulid), [
            'referral_eligible' => '1',
            'referral_note' => 'Top of the class.',
        ])
        ->assertRedirect();

    $enrollment->refresh();
    expect($enrollment->referral_eligible)->toBeTrue()
        ->and($enrollment->referral_note)->toBe('Top of the class.')
        ->and($enrollment->flagged_by)->toBe($admin->id);
});
