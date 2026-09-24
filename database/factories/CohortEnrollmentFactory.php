<?php

namespace Database\Factories;

use App\Domain\Cohorts\Models\Cohort;
use App\Domain\Cohorts\Models\CohortEnrollment;
use App\Domain\Courses\Models\Course;
use App\Models\User;
use App\Support\Enums\CohortEnrollmentStatus;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<CohortEnrollment>
 */
class CohortEnrollmentFactory extends Factory
{
    protected $model = CohortEnrollment::class;

    public function definition(): array
    {
        return [
            'cohort_id' => Cohort::factory(),
            'user_id' => User::factory(),
            'course_id' => Course::factory(),
            'status' => CohortEnrollmentStatus::Trial,
            'price_cents' => fake()->numberBetween(300000, 550000),
            'currency' => 'NGN',
        ];
    }

    public function paid(): static
    {
        return $this->state(fn () => ['status' => CohortEnrollmentStatus::Paid, 'paid_at' => now()]);
    }
}
