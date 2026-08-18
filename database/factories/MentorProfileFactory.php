<?php

namespace Database\Factories;

use App\Domain\Mentorship\Models\MentorProfile;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<MentorProfile>
 */
class MentorProfileFactory extends Factory
{
    protected $model = MentorProfile::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'headline' => fake()->jobTitle(),
            'bio' => fake()->paragraph(),
            'expertise' => fake()->randomElements(['Laravel', 'PHP', 'React', 'Node.js', 'AWS', 'System Design', 'Databases'], 3),
            'years_experience' => fake()->numberBetween(2, 20),
            'accepting_learners' => true,
        ];
    }
}
