<?php

namespace App\Domain\Assessments\Jobs;

use App\Domain\Assessments\Events\QuizCompleted;
use App\Domain\Assessments\Models\QuizAttempt;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class GradeQuizAttempt implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;

    public int $timeout = 30;

    public function __construct(public QuizAttempt $attempt) {}

    public function handle(): void
    {
        $this->attempt->loadMissing(['answers.question', 'quiz']);

        $totalPoints = $this->attempt->quiz->totalPoints();
        $awarded = 0;

        foreach ($this->attempt->answers as $answer) {
            $points = $answer->is_correct ? $answer->question->points : 0;
            $answer->update(['points_awarded' => $points]);
            $awarded += $points;
        }

        $percentage = $totalPoints > 0 ? (int) round(($awarded / $totalPoints) * 100) : 0;
        $passed = $percentage >= $this->attempt->quiz->passing_score_percentage;

        $this->attempt->update([
            'status' => 'graded',
            'score_percentage' => $percentage,
            'passed' => $passed,
            'graded_at' => now(),
        ]);

        QuizCompleted::dispatch($this->attempt->fresh());
    }
}
