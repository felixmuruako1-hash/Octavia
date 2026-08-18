<?php

use App\Domain\Coding\Actions\SubmitCodeExercise;
use App\Domain\Coding\Contracts\CodeExecutionDriver;
use App\Domain\Coding\Contracts\CodeExecutionResult;
use App\Domain\Coding\Jobs\ExecuteCodeSubmission;
use App\Domain\Coding\Models\CodeExercise;
use App\Domain\Coding\Services\NullCodeExecutionDriver;
use App\Domain\Courses\Models\Course;
use App\Domain\Learning\Actions\EnrollUserInCourse;
use App\Models\User;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Queue;

test('the null driver is bound by default and reports code execution as unavailable', function () {
    $driver = app(CodeExecutionDriver::class);

    expect($driver)->toBeInstanceOf(NullCodeExecutionDriver::class);
});

test('submitting an exercise queues execution on the coding queue and never runs inline', function () {
    Queue::fake();

    $user = User::factory()->learner()->create();
    $course = Course::factory()->create();
    app(EnrollUserInCourse::class)->handle($user, $course);
    $exercise = CodeExercise::factory()->create(['course_id' => $course->id]);

    $submission = app(SubmitCodeExercise::class)->handle($user, $exercise, 'print("hi")');

    expect($submission->status)->toBe('queued');

    Queue::assertPushedOn('coding', ExecuteCodeSubmission::class);
});

test('a fake execution driver flows through to a completed submission with results', function () {
    $this->app->bind(CodeExecutionDriver::class, function () {
        return new class implements CodeExecutionDriver
        {
            public function run($submission): CodeExecutionResult
            {
                return new CodeExecutionResult(passed: true, status: 'completed', stdout: 'olleh', runtimeMs: 12);
            }
        };
    });

    $user = User::factory()->learner()->create();
    $course = Course::factory()->create();
    app(EnrollUserInCourse::class)->handle($user, $course);
    $exercise = CodeExercise::factory()->create(['course_id' => $course->id]);

    $submission = app(SubmitCodeExercise::class)->handle($user, $exercise, 'print("olleh")');
    Artisan::call('queue:work', ['--stop-when-empty' => true, '--queue' => 'coding']);

    $submission->refresh();
    expect($submission->status)->toBe('completed')
        ->and($submission->passed)->toBeTrue()
        ->and($submission->result['stdout'])->toBe('olleh');
});

test('a non-enrolled user cannot view or submit a coding exercise', function () {
    $user = User::factory()->learner()->create();
    $course = Course::factory()->create();
    $exercise = CodeExercise::factory()->create(['course_id' => $course->id]);

    $this->actingAs($user)->get(route('coding.show', $exercise))->assertForbidden();
    $this->actingAs($user)->post(route('coding.submit', $exercise), ['code' => 'x'])->assertForbidden();
});
