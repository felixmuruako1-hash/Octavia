<?php

namespace Database\Factories;

use App\Domain\Courses\Models\CourseTag;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<CourseTag>
 */
class CourseTagFactory extends Factory
{
    protected $model = CourseTag::class;

    public function definition(): array
    {
        $name = fake()->unique()->randomElement([
            'PHP', 'Laravel', 'JavaScript', 'TypeScript', 'React', 'Vue', 'Python', 'Docker', 'Kubernetes',
            'MySQL', 'PostgreSQL', 'Redis', 'AWS', 'System Design', 'Testing', 'APIs', 'GraphQL', 'Git',
        ]);

        return [
            'name' => $name,
            'slug' => Str::slug($name),
        ];
    }
}
