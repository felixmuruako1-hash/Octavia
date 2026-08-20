<?php

use App\Domain\Courses\Models\Course;
use App\Domain\Courses\Models\CourseModule;
use App\Domain\Courses\Models\Lesson;
use App\Domain\Courses\Models\Track;
use App\Domain\Learning\Actions\EnrollUserInCourse;
use App\Domain\Learning\Actions\RecordLessonCompletion;
use App\Domain\Learning\Models\CourseProgress;
use App\Models\User;
use App\Support\Enums\PublishStatus;
use Illuminate\Support\Facades\Artisan;

function makeCourseWithLessons(int $lessonCount = 3): Course
{
    // Free by construction — this fixture backs direct-enrollment tests
    // (courses.enroll), not purchase-flow tests (those build paid courses
    // explicitly in PaymentTest.php/SubscriptionTest.php). CourseFactory's
    // default price is randomized, so leaving it unset here would make
    // direct enrollment fail intermittently whenever it happened to roll
    // a paid course.
    $course = Course::factory()->create(['status' => PublishStatus::Published, 'published_at' => now(), 'is_free' => true, 'price_cents' => 0]);
    $module = CourseModule::factory()->create(['course_id' => $course->id, 'order' => 1]);

    foreach (range(1, $lessonCount) as $order) {
        Lesson::factory()->create(['course_module_id' => $module->id, 'course_id' => $course->id, 'order' => $order]);
    }

    return $course;
}

test('enrolling a user creates an active enrollment and initializes progress', function () {
    $user = User::factory()->learner()->create();
    $course = makeCourseWithLessons(4);

    $enrollment = app(EnrollUserInCourse::class)->handle($user, $course);

    expect($enrollment->status->value)->toBe('active');

    $progress = CourseProgress::where(['user_id' => $user->id, 'course_id' => $course->id])->first();
    expect($progress)->not->toBeNull()
        ->and($progress->total_lessons)->toBe(4)
        ->and($progress->completed_lessons)->toBe(0);
});

test('enrolling twice is idempotent', function () {
    $user = User::factory()->learner()->create();
    $course = makeCourseWithLessons();

    $action = app(EnrollUserInCourse::class);
    $first = $action->handle($user, $course);
    $second = $action->handle($user, $course);

    expect($first->id)->toBe($second->id)
        ->and($course->enrollments()->count())->toBe(1);
});

test('enrollment is blocked by an incomplete prerequisite', function () {
    $user = User::factory()->learner()->create();
    $prerequisite = makeCourseWithLessons();
    $course = makeCourseWithLessons();
    $course->prerequisites()->attach($prerequisite->id);

    app(EnrollUserInCourse::class)->handle($user, $course);
})->throws(RuntimeException::class, 'Complete the prerequisite course(s) first.');

test('completing all lessons marks the course complete and enrollment completed', function () {
    $user = User::factory()->learner()->create();
    $course = makeCourseWithLessons(2);

    app(EnrollUserInCourse::class)->handle($user, $course);

    foreach ($course->lessons as $lesson) {
        app(RecordLessonCompletion::class)->handle($user, $lesson);
    }

    Artisan::call('queue:work', ['--stop-when-empty' => true, '--queue' => 'default']);

    $progress = CourseProgress::where(['user_id' => $user->id, 'course_id' => $course->id])->first();
    $enrollment = $course->enrollments()->where('user_id', $user->id)->first();

    expect($progress->progress_percentage)->toBe(100)
        ->and($progress->completed_at)->not->toBeNull()
        ->and($enrollment->status->value)->toBe('completed');
});

test('a course listing page only shows published courses', function () {
    $published = makeCourseWithLessons();
    $draft = Course::factory()->draft()->create();

    $this->actingAs(User::factory()->learner()->create())
        ->get(route('courses.index'))
        ->assertOk()
        ->assertSee($published->title)
        ->assertDontSee($draft->title);
});

test('the dashboard shows track progress for an active enrollment in a track course', function () {
    $user = User::factory()->learner()->create();
    $track = Track::factory()->create(['title' => 'Backend Engineering']);
    $course = makeCourseWithLessons();
    $course->update(['track_id' => $track->id, 'path_order' => 0]);

    app(EnrollUserInCourse::class)->handle($user, $course);

    $this->actingAs($user)
        ->get(route('courses.index'))
        ->assertOk()
        ->assertSee('Track Progress')
        ->assertSee('Backend Engineering')
        ->assertSee($course->title);
});

test('an enrolled learner can view a lesson and mark it complete', function () {
    $user = User::factory()->learner()->create();
    $course = makeCourseWithLessons(2);
    app(EnrollUserInCourse::class)->handle($user, $course);
    $lesson = $course->lessons->first();

    $this->actingAs($user)->get(route('lessons.show', $lesson))->assertOk();

    $this->actingAs($user)
        ->post(route('lessons.complete', $lesson))
        ->assertRedirect();

    expect($user->lessonProgress()->where('lesson_id', $lesson->id)->first()->status->value)->toBe('completed');
});

test('a non-enrolled user cannot view a non-preview lesson', function () {
    $user = User::factory()->learner()->create();
    $course = makeCourseWithLessons(1);
    $lesson = $course->lessons->first();

    $this->actingAs($user)->get(route('lessons.show', $lesson))->assertForbidden();
});

test('a course detail page renders and can be enrolled into', function () {
    $user = User::factory()->learner()->create();
    $course = makeCourseWithLessons(3);

    $this->actingAs($user)
        ->get(route('courses.show', $course->slug))
        ->assertOk()
        ->assertSee($course->title);

    $this->actingAs($user)
        ->post(route('courses.enroll', $course->slug))
        ->assertRedirect(route('courses.show', $course->slug));

    expect($course->isEnrolledBy($user->fresh()))->toBeTrue();
});

test('a draft course is not visible to the public but its creator can preview it', function () {
    $creator = User::factory()->instructor()->create();
    $course = Course::factory()->create(['status' => PublishStatus::Draft, 'published_at' => null, 'created_by' => $creator->id]);

    $stranger = User::factory()->learner()->create();
    $this->actingAs($stranger)->get(route('courses.show', $course->slug))->assertNotFound();

    $this->actingAs($creator)->get(route('courses.show', $course->slug))->assertOk()->assertSee($course->title);
});

test('an administrator can preview any draft course', function () {
    $admin = User::factory()->administrator()->create();
    $course = Course::factory()->create(['status' => PublishStatus::Draft, 'published_at' => null]);

    $this->actingAs($admin)->get(route('courses.show', $course->slug))->assertOk()->assertSee($course->title);
});

test('a logged-out visitor never reaches the draft-vs-published check at all', function () {
    // courses.show sits behind auth|verified — course browsing is
    // member-area only, not a public marketing catalog (see routes/courses.php)
    // — so a guest is redirected to login well before the controller runs.
    $course = Course::factory()->create(['status' => PublishStatus::Draft, 'published_at' => null]);

    $this->get(route('courses.show', $course->slug))->assertRedirect(route('login'));
});

test('a stranger sees a plain 404 for a draft course rather than a 403 leaking that it exists', function () {
    $course = Course::factory()->create(['status' => PublishStatus::Draft, 'published_at' => null]);
    $stranger = User::factory()->learner()->create();

    $this->actingAs($stranger)->get(route('courses.show', $course->slug))->assertNotFound();
});
