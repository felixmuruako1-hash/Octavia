<?php

use App\Domain\Cohorts\Models\Cohort;
use App\Domain\Cohorts\Models\CohortEnrollment;
use App\Domain\Courses\Models\Course;
use App\Domain\Courses\Models\CourseModule;
use App\Domain\Courses\Models\Lesson;
use App\Domain\Learning\Actions\EnrollUserInCourse;
use App\Models\User;
use App\Support\Enums\PublishStatus;

/**
 * Builds a cohort-exclusive course with one lesson per week (1-6), and a
 * Trial CohortEnrollment for $user, already enrolled in the course itself
 * via the normal Learning domain (exactly what SubmitCohortSignup does).
 *
 * @return array{course: Course, lessons: array<int, Lesson>, enrollment: CohortEnrollment}
 */
function makeGatedCohortCourseFor(User $user): array
{
    $course = Course::factory()->create([
        'status' => PublishStatus::Published,
        'published_at' => now(),
        'is_free' => false,
        'is_cohort_exclusive' => true,
    ]);

    $lessons = [];
    foreach (range(1, 6) as $week) {
        $module = CourseModule::factory()->create(['course_id' => $course->id, 'order' => $week, 'unlock_week' => $week]);
        $lessons[$week] = Lesson::factory()->create(['course_module_id' => $module->id, 'course_id' => $course->id, 'order' => 1]);
    }

    app(EnrollUserInCourse::class)->handle($user, $course);

    $cohort = Cohort::factory()->create(['free_weeks' => 2]);
    $cohort->courses()->attach($course->id, ['price_cents' => 4_000_000, 'currency' => 'NGN', 'order' => 1]);

    $enrollment = CohortEnrollment::factory()->create([
        'cohort_id' => $cohort->id,
        'user_id' => $user->id,
        'course_id' => $course->id,
    ]);

    return ['course' => $course, 'lessons' => $lessons, 'enrollment' => $enrollment];
}

test('a trial-tier cohort student can view and complete a free-week lesson', function () {
    $user = User::factory()->learner()->create();
    ['lessons' => $lessons] = makeGatedCohortCourseFor($user);

    $this->actingAs($user)->get(route('lessons.show', $lessons[1]))->assertOk();
    $this->actingAs($user)->post(route('lessons.complete', $lessons[1]))->assertRedirect();
});

test('a trial-tier cohort student is blocked from a paid-week lesson with a 402, both viewing and completing it', function () {
    $user = User::factory()->learner()->create();
    ['lessons' => $lessons] = makeGatedCohortCourseFor($user);

    $this->actingAs($user)->get(route('lessons.show', $lessons[3]))->assertStatus(402);
    $this->actingAs($user)->post(route('lessons.complete', $lessons[3]))->assertStatus(402);
});

test('once the cohort enrollment is paid, the same paid-week lesson unlocks', function () {
    $user = User::factory()->learner()->create();
    ['lessons' => $lessons, 'enrollment' => $enrollment] = makeGatedCohortCourseFor($user);

    $enrollment->update(['status' => 'paid', 'paid_at' => now()]);

    $this->actingAs($user)->get(route('lessons.show', $lessons[3]))->assertOk();
    $this->actingAs($user)->post(route('lessons.complete', $lessons[3]))->assertRedirect();
});

test('a cohort-exclusive course cannot be self-enrolled into directly', function () {
    $user = User::factory()->learner()->create();
    $course = Course::factory()->create([
        'status' => PublishStatus::Published,
        'published_at' => now(),
        'is_free' => true,
        'is_cohort_exclusive' => true,
    ]);

    $this->actingAs($user)->post(route('courses.enroll', $course->slug))->assertForbidden();
    expect($course->isEnrolledBy($user))->toBeFalse();
});

test('a cohort-exclusive course cannot be purchased directly either', function () {
    $user = User::factory()->learner()->create();
    $course = Course::factory()->create([
        'status' => PublishStatus::Published,
        'published_at' => now(),
        'is_free' => false,
        'price_cents' => 500000,
        'is_cohort_exclusive' => true,
    ]);

    $this->actingAs($user)->post(route('payments.purchase', $course->slug))->assertStatus(422);
});

test('a lesson in a non-cohort course is never gated by the cohort check', function () {
    $user = User::factory()->learner()->create();
    $course = Course::factory()->create(['status' => PublishStatus::Published, 'published_at' => now(), 'is_free' => true]);
    $module = CourseModule::factory()->create(['course_id' => $course->id, 'order' => 1]);
    $lesson = Lesson::factory()->create(['course_module_id' => $module->id, 'course_id' => $course->id, 'order' => 1]);

    app(EnrollUserInCourse::class)->handle($user, $course);

    $this->actingAs($user)->get(route('lessons.show', $lesson))->assertOk();
});
