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

test('revisiting the quiz page after submitting shows the result instead of a blank new attempt', function () {
    $user = User::factory()->learner()->create();
    $course = Course::factory()->create();
    app(EnrollUserInCourse::class)->handle($user, $course);
    $quiz = makeQuizWithQuestions($course);
    $quiz->update(['max_attempts' => 3]);

    $answers = $quiz->questions->mapWithKeys(fn ($q) => [
        $q->id => $q->options->where('is_correct', true)->first()->id,
    ])->all();

    // Visiting the quiz page is what actually starts the attempt — matches
    // the real learner flow of opening the quiz before answering it.
    $this->actingAs($user)->get(route('quizzes.show', $quiz));
    $this->actingAs($user)->post(route('quizzes.submit', $quiz), ['answers' => $answers]);

    // The bug: show() unconditionally called StartQuizAttempt, which
    // silently created attempt #2 and rendered a blank quiz form here
    // instead of the result of attempt #1 that was just submitted.
    // (QUEUE_CONNECTION=sync in testing, so grading has already finished
    // by the time this request runs — the result page reads "Passed!"
    // rather than "Grading in progress".)
    $this->actingAs($user)
        ->get(route('quizzes.show', $quiz))
        ->assertOk()
        ->assertSee('Passed!')
        ->assertDontSee('Submit quiz');

    expect($quiz->attempts()->where('user_id', $user->id)->count())->toBe(1);
});

test('a learner can explicitly retake a quiz that allows more attempts', function () {
    $user = User::factory()->learner()->create();
    $course = Course::factory()->create();
    app(EnrollUserInCourse::class)->handle($user, $course);
    $quiz = makeQuizWithQuestions($course);
    $quiz->update(['max_attempts' => 3]);

    $attempt = app(StartQuizAttempt::class)->handle($user, $quiz);
    app(SubmitQuizAttempt::class)->handle($attempt, []);

    $this->actingAs($user)
        ->get(route('quizzes.show', $quiz).'?retake=1')
        ->assertOk()
        ->assertSee('Submit quiz');

    expect($quiz->attempts()->where('user_id', $user->id)->count())->toBe(2);
});

test('the result page offers no retake link once max_attempts is exhausted', function () {
    $user = User::factory()->learner()->create();
    $course = Course::factory()->create();
    app(EnrollUserInCourse::class)->handle($user, $course);
    $quiz = makeQuizWithQuestions($course);
    $quiz->update(['max_attempts' => 1]);

    $attempt = app(StartQuizAttempt::class)->handle($user, $quiz);
    app(SubmitQuizAttempt::class)->handle($attempt, []);

    $this->actingAs($user)
        ->get(route('quizzes.show', $quiz))
        ->assertOk()
        ->assertDontSee('Retake quiz');

    expect($quiz->attempts()->where('user_id', $user->id)->count())->toBe(1);
});
