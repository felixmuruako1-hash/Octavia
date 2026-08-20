<?php

namespace Database\Factories;

use App\Domain\Courses\Models\Course;
use App\Domain\Courses\Models\CourseCategory;
use App\Models\User;
use App\Support\Enums\CourseLevel;
use App\Support\Enums\PublishStatus;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Course>
 */
class CourseFactory extends Factory
{
    public function definition(): array
    {
        $title = fake()->unique()->sentence(3);
        // Kobo (NGN's smallest subunit): ₦0, ₦15,000, ₦25,000, ₦45,000.
        $priceCents = fake()->randomElement([0, 0, 1500000, 2500000, 4500000]);

        return [
            'ulid' => (string) Str::ulid(),
            'category_id' => CourseCategory::factory(),
            'created_by' => User::factory()->instructor(),
            'title' => rtrim($title, '.'),
            'slug' => Str::slug($title).'-'.fake()->unique()->numberBetween(1, 99999),
            'subtitle' => fake()->sentence(8),
            'description' => fake()->paragraphs(3, true),
            'level' => fake()->randomElement(CourseLevel::cases()),
            'status' => PublishStatus::Published,
            'price_cents' => $priceCents,
            'currency' => 'NGN',
            'is_free' => $priceCents === 0,
            'estimated_minutes' => fake()->numberBetween(60, 600),
            'published_at' => now()->subDays(fake()->numberBetween(1, 90)),
        ];
    }

    public function draft(): static
    {
        return $this->state(fn () => ['status' => PublishStatus::Draft, 'published_at' => null]);
    }
}
