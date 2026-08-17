<?php

namespace Database\Factories;

use App\Domain\Assessments\Models\QuizOption;
use App\Domain\Assessments\Models\QuizQuestion;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<QuizOption>
 */
class QuizOptionFactory extends Factory
{
    protected $model = QuizOption::class;

    public function definition(): array
    {
        return [
            'quiz_question_id' => QuizQuestion::factory(),
            'text' => fake()->words(3, true),
            'is_correct' => false,
            'order' => 0,
        ];
    }
}
