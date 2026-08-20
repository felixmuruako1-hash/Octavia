<?php

use App\Domain\Courses\Models\Course;
use App\Domain\Courses\Models\CourseModule;
use App\Domain\Courses\Models\Lesson;
use App\Domain\Learning\Actions\EnrollUserInCourse;
use App\Domain\Learning\Actions\RecordLessonCompletion;
use App\Domain\Payments\Models\Payment;
use App\Models\User;
use App\Support\Enums\PublishStatus;

test('a learner with no enrollments sees the empty state', function () {
    $user = User::factory()->learner()->create();

    $this->actingAs($user)->get(route('dashboard'))
        ->assertOk()
        ->assertSee('Your learning journey starts here');
});

test('a learner mid-course sees it under continue learning', function () {
    $user = User::factory()->learner()->create();
    $course = Course::factory()->create(['status' => PublishStatus::Published, 'published_at' => now()]);
    $module = CourseModule::factory()->create(['course_id' => $course->id, 'order' => 1]);
    $lessons = Lesson::factory()->count(3)->sequence(fn ($sequence) => ['order' => $sequence->index + 1])
        ->create(['course_module_id' => $module->id, 'course_id' => $course->id]);

    app(EnrollUserInCourse::class)->handle($user, $course);
    app(RecordLessonCompletion::class)->handle($user, $lessons->first());

    $this->actingAs($user)->get(route('dashboard'))
        ->assertOk()
        ->assertSee('Continue learning')
        ->assertSee($course->title);
});

test('a learner with a pending payment sees a confirmation notice on the dashboard', function () {
    $user = User::factory()->learner()->create();
    $course = Course::factory()->create(['status' => PublishStatus::Published, 'published_at' => now()]);
    Payment::factory()->create([
        'user_id' => $user->id,
        'payable_type' => (new Course)->getMorphClass(),
        'payable_id' => $course->id,
        'status' => 'pending',
        'amount_cents' => 1500000,
        'currency' => 'NGN',
    ]);

    $this->actingAs($user)->get(route('dashboard'))
        ->assertOk()
        ->assertSee('Confirming a payment');
});
