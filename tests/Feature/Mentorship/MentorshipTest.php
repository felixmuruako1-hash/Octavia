<?php

use App\Domain\Mentorship\Actions\AssignMentorToLearner;
use App\Domain\Mentorship\Actions\ScheduleMentorSession;
use App\Domain\Mentorship\Actions\SubmitMentorReview;
use App\Domain\Mentorship\Models\MentorProfile;
use App\Models\User;

test('a learner can be assigned a mentor and it is idempotent', function () {
    $mentor = User::factory()->mentor()->create();
    $learner = User::factory()->learner()->create();

    $action = app(AssignMentorToLearner::class);
    $first = $action->handle($mentor, $learner);
    $second = $action->handle($mentor, $learner);

    expect($first->id)->toBe($second->id)
        ->and($learner->mentors()->count())->toBe(1);
});

test('a learner may have multiple mentors simultaneously', function () {
    $learner = User::factory()->learner()->create();
    $mentorA = User::factory()->mentor()->create();
    $mentorB = User::factory()->mentor()->create();

    app(AssignMentorToLearner::class)->handle($mentorA, $learner);
    app(AssignMentorToLearner::class)->handle($mentorB, $learner);

    expect($learner->mentors()->count())->toBe(2);
});

test('assigning a non-mentor user throws', function () {
    $learner = User::factory()->learner()->create();
    $notAMentor = User::factory()->learner()->create();

    app(AssignMentorToLearner::class)->handle($notAMentor, $learner);
})->throws(RuntimeException::class);

test('a mentor session can be scheduled and completed', function () {
    $mentor = User::factory()->mentor()->create();
    $learner = User::factory()->learner()->create();

    $session = app(ScheduleMentorSession::class)->handle($mentor, $learner, now()->addDay(), 30);

    expect($session->status->value)->toBe('scheduled');

    $this->actingAs($mentor)
        ->put(route('mentorship.sessions.update', $session), ['status' => 'completed'])
        ->assertRedirect();

    expect($session->fresh()->status->value)->toBe('completed');
});

test('submitting a mentor review updates the mentor profile aggregate', function () {
    $mentor = User::factory()->mentor()->create();
    $learner = User::factory()->learner()->create();
    MentorProfile::factory()->create(['user_id' => $mentor->id, 'average_rating' => 0, 'total_reviews' => 0]);

    app(SubmitMentorReview::class)->handle($learner, $mentor, 5, 'Fantastic mentor');
    app(SubmitMentorReview::class)->handle($learner, $mentor, 3, 'Good session');

    $profile = $mentor->mentorProfile->fresh();
    expect($profile->total_reviews)->toBe(2)
        ->and((float) $profile->average_rating)->toBe(4.0);
});

test('the mentorship index page differs for mentors and learners', function () {
    $mentor = User::factory()->mentor()->create();
    $learner = User::factory()->learner()->create();

    $this->actingAs($mentor)->get(route('mentorship.index'))->assertOk()->assertViewIs('mentorship.mentor-index');
    $this->actingAs($learner)->get(route('mentorship.index'))->assertOk()->assertViewIs('mentorship.index');
});
