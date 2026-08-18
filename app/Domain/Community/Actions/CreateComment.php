<?php

namespace App\Domain\Community\Actions;

use App\Domain\Community\Models\CommunityComment;
use App\Domain\Community\Models\CommunityPost;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class CreateComment
{
    public function handle(User $author, CommunityPost $post, string $body, ?int $parentId = null): CommunityComment
    {
        if ($post->locked) {
            throw new RuntimeException('This thread is locked.');
        }

        return DB::transaction(function () use ($author, $post, $body, $parentId) {
            $comment = CommunityComment::create([
                'community_post_id' => $post->id,
                'user_id' => $author->id,
                'parent_id' => $parentId,
                'body' => $body,
            ]);

            $post->increment('comments_count');

            return $comment;
        });
    }
}
