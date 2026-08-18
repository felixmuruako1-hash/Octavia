<?php

namespace Database\Factories;

use App\Domain\Community\Models\CommunityCategory;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<CommunityCategory>
 */
class CommunityCategoryFactory extends Factory
{
    protected $model = CommunityCategory::class;

    public function definition(): array
    {
        $name = fake()->unique()->randomElement([
            'Technical Questions', 'Course Discussions', 'Project Showcase', 'Career Discussions', 'Announcements',
        ]);

        return [
            'name' => $name,
            'slug' => Str::slug($name),
            'order' => fake()->numberBetween(0, 5),
        ];
    }
}
