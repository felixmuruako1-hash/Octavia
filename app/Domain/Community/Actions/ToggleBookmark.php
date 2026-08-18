<?php

namespace App\Domain\Community\Actions;

use App\Domain\Community\Models\CommunityBookmark;
use App\Domain\Community\Models\CommunityPost;
use App\Models\User;

class ToggleBookmark
{
    public function handle(User $user, CommunityPost $post): bool
    {
        $existing = CommunityBookmark::where(['user_id' => $user->id, 'community_post_id' => $post->id])->first();

        if ($existing) {
            $existing->delete();

            return false;
        }

        CommunityBookmark::create(['user_id' => $user->id, 'community_post_id' => $post->id]);

        return true;
    }
}
