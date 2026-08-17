<?php

namespace Database\Factories;

use App\Domain\Courses\Models\Course;
use App\Domain\Learning\Models\CourseEnrollment;
use App\Models\User;
use App\Support\Enums\EnrollmentStatus;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<CourseEnrollment>
 */
class CourseEnrollmentFactory extends Factory
{
    protected $model = CourseEnrollment::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'course_id' => Course::factory(),
            'status' => EnrollmentStatus::Active,
            'enrolled_at' => now()->subDays(fake()->numberBetween(0, 30)),
        ];
    }
}
