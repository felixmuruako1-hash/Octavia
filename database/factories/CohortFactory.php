<?php

namespace Database\Factories;

use App\Domain\Cohorts\Models\Cohort;
use App\Models\User;
use App\Support\Enums\PublishStatus;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Cohort>
 */
class CohortFactory extends Factory
{
    protected $model = Cohort::class;

    public function definition(): array
    {
        $title = 'Cohort '.fake()->unique()->numberBetween(1, 999999);

        return [
            'title' => $title,
            'slug' => Str::slug($title),
            'description' => fake()->sentence(),
            'status' => PublishStatus::Published,
            'starts_at' => now()->subWeek(),
            'ends_at' => now()->addWeeks(5),
            'free_weeks' => 2,
            'created_by' => User::factory(),
        ];
    }
}
