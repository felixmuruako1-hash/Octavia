<?php

namespace Database\Factories;

use App\Domain\Courses\Models\CourseCategory;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<CourseCategory>
 */
class CourseCategoryFactory extends Factory
{
    protected $model = CourseCategory::class;

    public function definition(): array
    {
        $name = fake()->unique()->randomElement([
            'Backend Engineering', 'Frontend Engineering', 'DevOps', 'Databases', 'Mobile Development', 'Data Engineering',
        ]);

        return [
            'name' => $name,
            'slug' => Str::slug($name),
            'description' => fake()->sentence(),
            'icon' => 'menu_book',
            'order' => fake()->numberBetween(0, 10),
        ];
    }
}
