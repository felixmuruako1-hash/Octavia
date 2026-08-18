<?php

namespace Database\Seeders;

use App\Domain\Community\Actions\CreateComment;
use App\Domain\Community\Actions\ToggleReaction;
use App\Domain\Community\Models\CommunityCategory;
use App\Domain\Community\Models\CommunityPost;
use App\Models\User;
use Illuminate\Database\Seeder;

class CommunitySeeder extends Seeder
{
    public function run(): void
    {
        $categories = CommunityCategory::factory()->count(5)->create();
        $users = User::inRandomOrder()->limit(20)->get();

        $comment = app(CreateComment::class);
        $react = app(ToggleReaction::class);

        foreach (range(1, 15) as $i) {
            $post = CommunityPost::factory()->create([
                'user_id' => $users->random()->id,
                'category_id' => $categories->random()->id,
            ]);

            foreach ($users->random(fake()->numberBetween(0, 5)) as $commenter) {
                $comment->handle($commenter, $post, fake()->sentence(10));
            }

            foreach ($users->random(fake()->numberBetween(0, 8)) as $reactor) {
                $react->handle($reactor, $post);
            }
        }

        $this->command?->info('Community seeded: 15 posts across 5 categories.');
    }
}
