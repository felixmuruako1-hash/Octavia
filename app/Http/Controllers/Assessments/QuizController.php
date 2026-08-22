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
    /**
     * StartQuizAttempt only ever returns an in-progress attempt (resumed or
     * freshly created) or throws — it never hands back a finished one — so
     * calling it unconditionally on every visit means the page right after
     * a submit (which redirects back here) would find no in-progress
     * attempt and silently start a brand-new one, burying the result the
     * learner just produced under a blank quiz form. Look for the
     * learner's most recent attempt first: if it's already finished, show
     * its result instead of touching StartQuizAttempt at all. `?retake=1`
     * (linked from the result view) is the one path that's still allowed
     * to fall through and start another attempt.
     */
    public function show(Request $request, Quiz $quiz, StartQuizAttempt $startQuizAttempt): View|RedirectResponse
    {
        abort_unless($quiz->course->isEnrolledBy($request->user()), 403);

        $latestAttempt = $quiz->attempts()
            ->where('user_id', $request->user()->id)
            ->latest('started_at')
            ->first();

        if ($latestAttempt && $latestAttempt->status->value !== 'in_progress' && ! $request->boolean('retake')) {
            return view('assessments.result', [
                'quiz' => $quiz,
                'attempt' => $latestAttempt,
                'canRetake' => $quiz->max_attempts === null || $quiz->attempts()->where('user_id', $request->user()->id)->count() < $quiz->max_attempts,
            ]);
        }

        try {
            $attempt = $startQuizAttempt->handle($request->user(), $quiz);
        } catch (RuntimeException $exception) {
            return redirect()->route('courses.show', $quiz->course->slug)->withErrors(['quiz' => $exception->getMessage()]);
        }

        return view('assessments.quiz', [
            'quiz' => $quiz->load('questions.options'),
            'attempt' => $attempt,
        ]);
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
