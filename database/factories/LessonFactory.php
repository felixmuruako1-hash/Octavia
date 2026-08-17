<?php

namespace Database\Factories;

use App\Domain\Courses\Models\CourseModule;
use App\Domain\Courses\Models\Lesson;
use App\Support\Enums\LessonType;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Lesson>
 */
class LessonFactory extends Factory
{
    protected $model = Lesson::class;

    public function definition(): array
    {
        $title = fake()->sentence(4);

        return [
            'ulid' => (string) Str::ulid(),
            'course_module_id' => CourseModule::factory(),
            'title' => rtrim($title, '.'),
            'slug' => Str::slug($title).'-'.fake()->unique()->numberBetween(1, 999999),
            'type' => fake()->randomElement([LessonType::Text, LessonType::Text, LessonType::Video, LessonType::Code]),
            'content' => fake()->paragraphs(4, true),
            'order' => 0,
            'estimated_minutes' => fake()->numberBetween(5, 30),
            'is_preview' => false,
        ];
    }
}
