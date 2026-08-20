<?php

namespace App\Domain\Courses\Policies;

use App\Domain\Courses\Models\Track;
use App\Models\User;
use App\Support\Enums\PublishStatus;

class TrackPolicy
{
    public function view(?User $user, Track $track): bool
    {
        if ($track->status === PublishStatus::Published) {
            return true;
        }

        return $user !== null && $user->can('manage-tracks');
    }

    public function create(User $user): bool
    {
        return $user->can('manage-tracks');
    }

    public function update(User $user, Track $track): bool
    {
        return $user->can('manage-tracks');
    }

    public function delete(User $user, Track $track): bool
    {
        return $user->can('manage-tracks');
    }
}
