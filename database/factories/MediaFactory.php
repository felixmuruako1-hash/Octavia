<?php

namespace Database\Factories;

use App\Domain\Media\Models\Media;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Media>
 */
class MediaFactory extends Factory
{
    protected $model = Media::class;

    public function definition(): array
    {
        return [
            'ulid' => (string) Str::ulid(),
            'owner_id' => User::factory(),
            'disk' => 'media',
            'path' => 'demo/'.Str::random(20).'.jpg',
            'mime_type' => 'image/jpeg',
            'size' => fake()->numberBetween(20_000, 4_000_000),
            'original_name' => fake()->word().'.jpg',
            'visibility' => 'public',
            'metadata' => null,
        ];
    }
}
