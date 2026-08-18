<?php

namespace App\Domain\Community\Policies;

use App\Domain\Community\Models\CommunityPost;
use App\Models\User;

class CommunityPostPolicy
{
    public function update(User $user, CommunityPost $post): bool
    {
        return $user->id === $post->user_id || $user->can('moderate-community');
    }

    public function delete(User $user, CommunityPost $post): bool
    {
        return $user->id === $post->user_id || $user->can('moderate-community');
    }

    public function moderate(User $user, CommunityPost $post): bool
    {
        return $user->can('moderate-community');
    }
}
