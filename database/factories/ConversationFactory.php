<?php

namespace Database\Factories;

use App\Domain\Messaging\Models\Conversation;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Conversation>
 */
class ConversationFactory extends Factory
{
    protected $model = Conversation::class;

    public function definition(): array
    {
        return [
            'ulid' => (string) Str::ulid(),
            'type' => 'direct',
            'created_by' => User::factory(),
        ];
    }
}
