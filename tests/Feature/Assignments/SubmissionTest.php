<?php

use App\Domain\Assignments\Actions\ReviewAssignmentSubmission;
use App\Domain\Assignments\Actions\SubmitAssignment;
use App\Domain\Assignments\Models\Assignment;
use App\Domain\Courses\Models\Course;
use App\Domain\Learning\Actions\EnrollUserInCourse;
use App\Models\User;
use App\Support\Enums\SubmissionStatus;

test('a learner can submit an assignment and it is queued for review', function () {
    $user = User::factory()->learner()->create();
    $course = Course::factory()->create();
    app(EnrollUserInCourse::class)->handle($user, $course);
    $assignment = Assignment::factory()->create(['course_id' => $course->id]);

    $submission = app(SubmitAssignment::class)->handle($user, $assignment, [
        'github_url' => 'https://github.com/octavia/demo',
    ]);

    expect($submission->status->value)->toBe('submitted')
        ->and($submission->attempt_number)->toBe(1);
});

test('resubmitting before review is blocked', function () {
    $user = User::factory()->learner()->create();
    $course = Course::factory()->create();
    app(EnrollUserInCourse::class)->handle($user, $course);
    $assignment = Assignment::factory()->create(['course_id' => $course->id]);

    app(SubmitAssignment::class)->handle($user, $assignment, ['github_url' => 'https://github.com/a/b']);
    app(SubmitAssignment::class)->handle($user, $assignment, ['github_url' => 'https://github.com/a/c']);
})->throws(RuntimeException::class);

test('a mentor can review and approve a submission', function () {
    $learner = User::factory()->learner()->create();
    $mentor = User::factory()->mentor()->create();
    $course = Course::factory()->create();
    app(EnrollUserInCourse::class)->handle($learner, $course);
    $assignment = Assignment::factory()->create(['course_id' => $course->id, 'max_score' => 100]);
    $submission = app(SubmitAssignment::class)->handle($learner, $assignment, ['github_url' => 'https://github.com/a/b']);

    app(ReviewAssignmentSubmission::class)->handle($mentor, $submission, SubmissionStatus::Approved, 95, 'Great work!');

    expect($submission->fresh())
        ->status->toBe(SubmissionStatus::Approved)
        ->score->toBe(95)
        ->reviewed_by->toBe($mentor->id);
});

test('the review queue is only visible to users who can review assignments', function () {
    $learner = User::factory()->learner()->create();
    $mentor = User::factory()->mentor()->create();

    $this->actingAs($learner)->get(route('assignments.review-queue'))->assertForbidden();
    $this->actingAs($mentor)->get(route('assignments.review-queue'))->assertOk();
});

test('a learner cannot review their own submission', function () {
    $learner = User::factory()->learner()->create();
    $course = Course::factory()->create();
    app(EnrollUserInCourse::class)->handle($learner, $course);
    $assignment = Assignment::factory()->create(['course_id' => $course->id]);
    $submission = app(SubmitAssignment::class)->handle($learner, $assignment, ['github_url' => 'https://github.com/a/b']);

    expect($learner->can('review', $submission))->toBeFalse();
});
