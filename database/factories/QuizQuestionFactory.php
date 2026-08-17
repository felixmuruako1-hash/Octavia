<?php

namespace Database\Factories;

use App\Domain\Assessments\Models\Quiz;
use App\Domain\Assessments\Models\QuizQuestion;
use App\Support\Enums\QuizQuestionType;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<QuizQuestion>
 */
class QuizQuestionFactory extends Factory
{
    protected $model = QuizQuestion::class;

    public function definition(): array
    {
        return [
            'quiz_id' => Quiz::factory(),
            'type' => QuizQuestionType::MultipleChoice,
            'prompt' => fake()->sentence().'?',
            'order' => 0,
            'points' => 1,
        ];
    }
}
