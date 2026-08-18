<?php

namespace App\Domain\Media\Policies;

use App\Domain\Media\Models\Media;
use App\Models\User;

class MediaPolicy
{
    public function view(User $user, Media $media): bool
    {
        return $media->visibility === 'public' || $user->id === $media->owner_id;
    }

    public function delete(User $user, Media $media): bool
    {
        return $user->id === $media->owner_id;
    }
}
