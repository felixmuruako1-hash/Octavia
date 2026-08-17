<?php

namespace App\Domain\Assessments\Actions;

use App\Domain\Assessments\Jobs\GradeQuizAttempt;
use App\Domain\Assessments\Models\QuizAnswer;
use App\Domain\Assessments\Models\QuizAttempt;
use App\Support\Enums\QuizQuestionType;
use Illuminate\Support\Facades\DB;

class SubmitQuizAttempt
{
    /**
     * @param  array<int, mixed>  $responses  quiz_question_id => response
     */
    public function handle(QuizAttempt $attempt, array $responses): QuizAttempt
    {
        DB::transaction(function () use ($attempt, $responses) {
            $questions = $attempt->quiz->questions()->with('options')->get()->keyBy('id');

            foreach ($responses as $questionId => $response) {
                $question = $questions->get((int) $questionId);

                if (! $question) {
                    continue;
                }

                $isAutoGradable = $question->type->isAutoGradable();

                QuizAnswer::updateOrCreate(
                    ['quiz_attempt_id' => $attempt->id, 'quiz_question_id' => $question->id],
                    [
                        'response' => is_array($response) ? $response : [$response],
                        'is_correct' => $isAutoGradable ? $this->gradeObjective($question, $response) : null,
                        'points_awarded' => 0,
                    ]
                );
            }

            $attempt->update(['status' => 'submitted', 'submitted_at' => now()]);
        });

        // Finalizing the score (and any question-level point awards) is
        // pushed to a queued job — cheap today with only objective
        // questions, but this is also where manually-graded short-answer/
        // code question scores get folded in without ever blocking the
        // learner's submit request (prompt.md §13/§50).
        GradeQuizAttempt::dispatch($attempt);

        return $attempt->fresh();
    }

    private function gradeObjective(mixed $question, mixed $response): bool
    {
        $correctOptionIds = $question->options->where('is_correct', true)->pluck('id')->sort()->values();

        if ($question->type === QuizQuestionType::TrueFalse || $question->type === QuizQuestionType::MultipleChoice) {
            $selected = is_array($response) ? ($response[0] ?? null) : $response;

            return $correctOptionIds->count() === 1 && (int) $selected === (int) $correctOptionIds->first();
        }

        $selectedIds = collect(is_array($response) ? $response : [$response])->map(fn ($id) => (int) $id)->sort()->values();

        return $selectedIds->all() === $correctOptionIds->all();
    }
}
