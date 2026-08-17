<?php

namespace Database\Factories;

use App\Models\User;
use App\Support\Enums\UserRole;
use App\Support\Enums\UserStatus;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    /**
     * The current password being used by the factory.
     */
    protected static ?string $password;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'ulid' => (string) Str::ulid(),
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('password'),
            'avatar_path' => null,
            'bio' => fake()->optional()->sentence(12),
            'timezone' => fake()->randomElement(['UTC', 'America/New_York', 'Europe/London', 'Africa/Lagos', 'Asia/Kolkata']),
            'status' => UserStatus::Active,
            'last_active_at' => fake()->dateTimeBetween('-1 month', 'now'),
            'remember_token' => Str::random(10),
        ];
    }

    /**
     * Indicate that the model's email address should be unverified.
     */
    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null,
        ]);
    }

    public function suspended(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => UserStatus::Suspended,
        ]);
    }

    public function withRole(UserRole $role): static
    {
        return $this->afterCreating(function (User $user) use ($role): void {
            $user->assignRole($role->value);
        });
    }

    public function learner(): static
    {
        return $this->withRole(UserRole::Learner);
    }

    public function mentor(): static
    {
        return $this->withRole(UserRole::Mentor);
    }

    public function instructor(): static
    {
        return $this->withRole(UserRole::Instructor);
    }

    public function administrator(): static
    {
        return $this->withRole(UserRole::Administrator);
    }
}
