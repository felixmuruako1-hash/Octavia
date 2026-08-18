<?php

namespace App\Domain\Community\Actions;

use App\Domain\Community\Models\CommunityPost;
use App\Domain\Community\Models\CommunityTag;
use App\Models\User;
use Illuminate\Support\Str;

class CreatePost
{
    public function handle(User $author, string $title, string $body, ?int $categoryId = null, array $tagNames = []): CommunityPost
    {
        $post = CommunityPost::create([
            'user_id' => $author->id,
            'category_id' => $categoryId,
            'title' => $title,
            'slug' => Str::slug($title).'-'.Str::lower(Str::random(6)),
            'body' => $body,
        ]);

        if ($tagNames) {
            $tagIds = collect($tagNames)->map(function ($name) {
                return CommunityTag::firstOrCreate(
                    ['slug' => Str::slug($name)],
                    ['name' => $name]
                )->id;
            });

            $post->tags()->sync($tagIds);
        }

        return $post;
    }
}
