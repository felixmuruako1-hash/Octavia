<?php

namespace App\Http\Controllers\Assessments;

use App\Domain\Assessments\Actions\StartQuizAttempt;
use App\Domain\Assessments\Actions\SubmitQuizAttempt;
use App\Domain\Assessments\Models\Quiz;
use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use RuntimeException;

class QuizController extends Controller
{
    public function show(Request $request, Quiz $quiz, StartQuizAttempt $startQuizAttempt): View|RedirectResponse
    {
        abort_unless($quiz->course->isEnrolledBy($request->user()), 403);

        try {
            $attempt = $startQuizAttempt->handle($request->user(), $quiz);
        } catch (RuntimeException $exception) {
            return redirect()->route('courses.show', $quiz->course->slug)->withErrors(['quiz' => $exception->getMessage()]);
        }

        if ($attempt->status->value === 'in_progress') {
            return view('assessments.quiz', [
                'quiz' => $quiz->load('questions.options'),
                'attempt' => $attempt,
            ]);
        }

        return view('assessments.result', ['quiz' => $quiz, 'attempt' => $attempt]);
    }

    public function submit(Request $request, Quiz $quiz, SubmitQuizAttempt $submitQuizAttempt): RedirectResponse
    {
        $attempt = $quiz->attempts()
            ->where(['user_id' => $request->user()->id, 'status' => 'in_progress'])
            ->latest('started_at')
            ->firstOrFail();

        $responses = collect($request->input('answers', []))
            ->mapWithKeys(fn ($value, $questionId) => [(int) $questionId => $value])
            ->all();

        $submitQuizAttempt->handle($attempt, $responses);

        return redirect()->route('quizzes.show', $quiz)->with('status', 'quiz-submitted');
    }
}
