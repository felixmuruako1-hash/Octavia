<?php

namespace Database\Factories;

use App\Domain\Cohorts\Models\Cohort;
use App\Domain\Cohorts\Models\CohortSession;
use App\Domain\Courses\Models\Course;
use App\Support\Enums\CohortSessionStatus;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<CohortSession>
 */
class CohortSessionFactory extends Factory
{
    protected $model = CohortSession::class;

    public function definition(): array
    {
        return [
            'cohort_id' => Cohort::factory(),
            'course_id' => Course::factory(),
            'week_number' => fake()->numberBetween(1, 6),
            'title' => 'Live Class: '.fake()->words(3, true),
            'scheduled_at' => now()->addWeek(),
            'duration_minutes' => 60,
            'meeting_url' => 'https://meet.example.com/'.fake()->slug(3),
            'status' => CohortSessionStatus::Scheduled,
        ];
    }
}
