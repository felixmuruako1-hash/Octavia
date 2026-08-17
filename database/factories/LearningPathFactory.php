<?php

namespace Database\Factories;

use App\Domain\Courses\Models\CourseCategory;
use App\Domain\Courses\Models\LearningPath;
use App\Support\Enums\PublishStatus;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<LearningPath>
 */
class LearningPathFactory extends Factory
{
    protected $model = LearningPath::class;

    public function definition(): array
    {
        $title = fake()->unique()->randomElement([
            'Backend Engineering', 'Full-Stack Web Development', 'Cloud & DevOps', 'Data Engineering Foundations',
        ]);

        return [
            'ulid' => (string) Str::ulid(),
            'category_id' => CourseCategory::factory(),
            'title' => $title,
            'slug' => Str::slug($title).'-'.fake()->unique()->numberBetween(1, 99999),
            'description' => fake()->paragraph(),
            'status' => PublishStatus::Published,
            'order' => fake()->numberBetween(0, 10),
            'published_at' => now()->subDays(fake()->numberBetween(1, 60)),
        ];
    }
}
