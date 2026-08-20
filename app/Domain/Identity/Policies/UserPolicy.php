<?php

namespace App\Domain\Identity\Policies;

use App\Models\User;

class UserPolicy
{
    public function view(User $viewer, User $profile): bool
    {
        return true;
    }

    public function create(User $viewer): bool
    {
        return $viewer->can('manage-users');
    }

    public function update(User $viewer, User $profile): bool
    {
        return $viewer->is($profile);
    }

    public function suspend(User $viewer, User $target): bool
    {
        return $viewer->can('manage-users') && ! $viewer->is($target);
    }

    public function delete(User $viewer, User $target): bool
    {
        return $viewer->can('manage-users') && ! $viewer->is($target);
    }
}
