<?php

namespace Database\Factories;

use App\Domain\Assignments\Models\Assignment;
use App\Domain\Courses\Models\Course;
use App\Support\Enums\AssignmentKind;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Assignment>
 */
class AssignmentFactory extends Factory
{
    protected $model = Assignment::class;

    public function definition(): array
    {
        return [
            'ulid' => (string) Str::ulid(),
            'kind' => AssignmentKind::Assignment,
            'course_id' => Course::factory(),
            'title' => fake()->words(4, true),
            'description' => fake()->sentence(),
            'instructions' => fake()->paragraphs(2, true),
            'requirements' => '- '.implode("\n- ", fake()->sentences(3)),
            'deadline' => now()->addDays(fake()->numberBetween(3, 30)),
            'max_score' => 100,
            'difficulty' => fake()->randomElement(['beginner', 'intermediate', 'advanced']),
            'estimated_minutes' => fake()->numberBetween(30, 240),
        ];
    }

    public function project(): static
    {
        return $this->state(fn () => ['kind' => AssignmentKind::Project, 'estimated_minutes' => fake()->numberBetween(300, 1200)]);
    }
}
