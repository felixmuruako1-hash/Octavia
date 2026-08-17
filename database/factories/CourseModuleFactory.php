<?php

namespace Database\Factories;

use App\Domain\Courses\Models\Course;
use App\Domain\Courses\Models\CourseModule;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<CourseModule>
 */
class CourseModuleFactory extends Factory
{
    protected $model = CourseModule::class;

    public function definition(): array
    {
        return [
            'course_id' => Course::factory(),
            'title' => 'Module: '.fake()->words(3, true),
            'description' => fake()->sentence(),
            'order' => 0,
        ];
    }
}
