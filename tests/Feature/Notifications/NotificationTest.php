<?php

use App\Domain\Assignments\Actions\ReviewAssignmentSubmission;
use App\Domain\Assignments\Actions\SubmitAssignment;
use App\Domain\Assignments\Models\Assignment;
use App\Domain\Courses\Models\Course;
use App\Domain\Learning\Actions\EnrollUserInCourse;
use App\Domain\Learning\Models\CourseProgress;
use App\Domain\Mentorship\Actions\AssignMentorToLearner;
use App\Domain\Messaging\Actions\SendMessage;
use App\Domain\Messaging\Actions\StartConversation;
use App\Domain\Notifications\Notifications\AssignmentReviewedNotification;
use App\Domain\Notifications\Notifications\AssignmentSubmittedNotification;
use App\Domain\Notifications\Notifications\CourseCompletedNotification;
use App\Domain\Notifications\Notifications\MentorAssignedNotification;
use App\Domain\Notifications\Notifications\NewMessageNotification;
use App\Domain\Notifications\Notifications\WelcomeNotification;
use App\Models\User;
use App\Support\Enums\SubmissionStatus;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\URL;

test('submitting an assignment notifies the course creator', function () {
    Notification::fake();

    $creator = User::factory()->instructor()->create();
    $learner = User::factory()->learner()->create();
    $course = Course::factory()->create(['created_by' => $creator->id]);
    app(EnrollUserInCourse::class)->handle($learner, $course);
    $assignment = Assignment::factory()->create(['course_id' => $course->id]);

    app(SubmitAssignment::class)->handle($learner, $assignment, ['github_url' => 'https://github.com/a/b']);

    Notification::assertSentTo($creator, AssignmentSubmittedNotification::class);
});

test('reviewing a submission notifies the learner', function () {
    Notification::fake();

    $mentor = User::factory()->mentor()->create();
    $learner = User::factory()->learner()->create();
    $course = Course::factory()->create();
    app(EnrollUserInCourse::class)->handle($learner, $course);
    $assignment = Assignment::factory()->create(['course_id' => $course->id]);
    $submission = app(SubmitAssignment::class)->handle($learner, $assignment, ['github_url' => 'https://github.com/a/b']);

    app(ReviewAssignmentSubmission::class)->handle($mentor, $submission, SubmissionStatus::Approved, 90, 'Nice!');

    Notification::assertSentTo($learner, AssignmentReviewedNotification::class);
});

test('assigning a mentor notifies both parties', function () {
    Notification::fake();

    $mentor = User::factory()->mentor()->create();
    $learner = User::factory()->learner()->create();

    app(AssignMentorToLearner::class)->handle($mentor, $learner);

    Notification::assertSentTo($mentor, MentorAssignedNotification::class);
    Notification::assertSentTo($learner, MentorAssignedNotification::class);
});

test('sending a message notifies the other participant but not the sender', function () {
    Notification::fake();

    $a = User::factory()->learner()->create();
    $b = User::factory()->mentor()->create();
    $conversation = app(StartConversation::class)->direct($a, $b);

    app(SendMessage::class)->handle($a, $conversation, 'Hi!');

    Notification::assertSentTo($b, NewMessageNotification::class);
    Notification::assertNotSentTo($a, NewMessageNotification::class);
});

test('verifying email as a learner sends a welcome notification', function () {
    Notification::fake();

    $learner = User::factory()->learner()->unverified()->create();

    $url = URL::temporarySignedRoute('verification.verify', now()->addMinutes(60), [
        'id' => $learner->id,
        'hash' => sha1($learner->email),
    ]);

    $this->actingAs($learner)->get($url)->assertRedirect();

    Notification::assertSentTo($learner, WelcomeNotification::class);
});

test('verifying email as a mentor does not send the learner welcome notification', function () {
    Notification::fake();

    $mentor = User::factory()->mentor()->unverified()->create();

    $url = URL::temporarySignedRoute('verification.verify', now()->addMinutes(60), [
        'id' => $mentor->id,
        'hash' => sha1($mentor->email),
    ]);

    $this->actingAs($mentor)->get($url)->assertRedirect();

    Notification::assertNotSentTo($mentor, WelcomeNotification::class);
});

test('a user can view and mark their notifications read', function () {
    $user = User::factory()->learner()->create();
    $course = Course::factory()->create();
    $progress = CourseProgress::create([
        'user_id' => $user->id,
        'course_id' => $course->id,
        'total_lessons' => 5,
    ]);

    $user->notify(new CourseCompletedNotification($progress));

    $this->actingAs($user)->get(route('notifications.index'))->assertOk();

    $notificationId = $user->notifications()->first()->id;
    $this->actingAs($user)->post(route('notifications.read', $notificationId))->assertRedirect();

    expect($user->unreadNotifications()->count())->toBe(0);
});
