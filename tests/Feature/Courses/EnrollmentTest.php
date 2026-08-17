<?php

use App\Domain\Courses\Models\Course;
use App\Domain\Courses\Models\CourseModule;
use App\Domain\Courses\Models\Lesson;
use App\Domain\Learning\Actions\EnrollUserInCourse;
use App\Domain\Learning\Actions\RecordLessonCompletion;
use App\Domain\Learning\Models\CourseProgress;
use App\Models\User;
use App\Support\Enums\PublishStatus;
use Illuminate\Support\Facades\Artisan;

function makeCourseWithLessons(int $lessonCount = 3): Course
{
    $course = Course::factory()->create(['status' => PublishStatus::Published, 'published_at' => now()]);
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
        ->assertRedirect(route('courses.show', $course));

    expect($course->isEnrolledBy($user->fresh()))->toBeTrue();
});
