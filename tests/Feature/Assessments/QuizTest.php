<?php

use App\Domain\Assessments\Actions\StartQuizAttempt;
use App\Domain\Assessments\Actions\SubmitQuizAttempt;
use App\Domain\Assessments\Models\Quiz;
use App\Domain\Assessments\Models\QuizQuestion;
use App\Domain\Courses\Models\Course;
use App\Domain\Learning\Actions\EnrollUserInCourse;
use App\Models\User;
use Illuminate\Support\Facades\Artisan;

function makeQuizWithQuestions(Course $course): Quiz
{
    $quiz = Quiz::factory()->create(['course_id' => $course->id, 'passing_score_percentage' => 50]);

    foreach (range(1, 2) as $order) {
        $question = QuizQuestion::factory()->create(['quiz_id' => $quiz->id, 'order' => $order, 'points' => 1]);
        $question->options()->create(['text' => 'Correct', 'is_correct' => true, 'order' => 0]);
        $question->options()->create(['text' => 'Wrong', 'is_correct' => false, 'order' => 1]);
    }

    return $quiz->fresh(['questions.options']);
}

test('a learner can start and submit a quiz, and it grades correctly', function () {
    $user = User::factory()->learner()->create();
    $course = Course::factory()->create();
    app(EnrollUserInCourse::class)->handle($user, $course);
    $quiz = makeQuizWithQuestions($course);

    $attempt = app(StartQuizAttempt::class)->handle($user, $quiz);

    $answers = $quiz->questions->mapWithKeys(fn ($q) => [
        $q->id => $q->options->where('is_correct', true)->first()->id,
    ])->all();

    app(SubmitQuizAttempt::class)->handle($attempt, $answers);
    Artisan::call('queue:work', ['--stop-when-empty' => true, '--queue' => 'default']);

    $attempt->refresh();
    expect($attempt->status->value)->toBe('graded')
        ->and($attempt->score_percentage)->toBe(100)
        ->and($attempt->passed)->toBeTrue();
});

test('quiz attempts respect the max_attempts limit', function () {
    $user = User::factory()->learner()->create();
    $course = Course::factory()->create();
    app(EnrollUserInCourse::class)->handle($user, $course);
    $quiz = makeQuizWithQuestions($course);
    $quiz->update(['max_attempts' => 1]);

    $attempt = app(StartQuizAttempt::class)->handle($user, $quiz);
    app(SubmitQuizAttempt::class)->handle($attempt, []);

    app(StartQuizAttempt::class)->handle($user, $quiz);
})->throws(RuntimeException::class, 'Maximum attempts reached for this quiz.');

test('an enrolled user can take a quiz over HTTP', function () {
    $user = User::factory()->learner()->create();
    $course = Course::factory()->create();
    app(EnrollUserInCourse::class)->handle($user, $course);
    $quiz = makeQuizWithQuestions($course);

    $this->actingAs($user)->get(route('quizzes.show', $quiz))->assertOk();

    $answers = $quiz->questions->mapWithKeys(fn ($q) => [
        $q->id => $q->options->where('is_correct', true)->first()->id,
    ])->all();

    $this->actingAs($user)
        ->post(route('quizzes.submit', $quiz), ['answers' => $answers])
        ->assertRedirect(route('quizzes.show', $quiz));
});
