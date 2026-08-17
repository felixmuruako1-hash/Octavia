<?php

namespace App\Domain\Assessments\Actions;

use App\Domain\Assessments\Models\Quiz;
use App\Domain\Assessments\Models\QuizAttempt;
use App\Models\User;
use RuntimeException;

class StartQuizAttempt
{
    public function handle(User $user, Quiz $quiz): QuizAttempt
    {
        $existingAttempts = QuizAttempt::where(['user_id' => $user->id, 'quiz_id' => $quiz->id])->count();

        if ($quiz->max_attempts && $existingAttempts >= $quiz->max_attempts) {
            throw new RuntimeException('Maximum attempts reached for this quiz.');
        }

        $inProgress = QuizAttempt::where(['user_id' => $user->id, 'quiz_id' => $quiz->id, 'status' => 'in_progress'])->first();

        if ($inProgress) {
            return $inProgress;
        }

        return QuizAttempt::create([
            'user_id' => $user->id,
            'quiz_id' => $quiz->id,
            'attempt_number' => $existingAttempts + 1,
            'status' => 'in_progress',
            'started_at' => now(),
        ]);
    }
}
