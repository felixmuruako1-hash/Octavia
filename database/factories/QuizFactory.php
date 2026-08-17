<?php

namespace Database\Factories;

use App\Domain\Assessments\Models\Quiz;
use App\Domain\Courses\Models\Course;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Quiz>
 */
class QuizFactory extends Factory
{
    protected $model = Quiz::class;

    public function definition(): array
    {
        return [
            'ulid' => (string) Str::ulid(),
            'course_id' => Course::factory(),
            'title' => fake()->words(3, true).' quiz',
            'description' => fake()->sentence(),
            'passing_score_percentage' => 70,
            'max_attempts' => 3,
            'shuffle_questions' => true,
        ];
    }
}
