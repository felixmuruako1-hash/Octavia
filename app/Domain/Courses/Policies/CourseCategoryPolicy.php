<?php

namespace App\Domain\Courses\Policies;

use App\Domain\Courses\Models\CourseCategory;
use App\Models\User;

class CourseCategoryPolicy
{
    public function create(User $user): bool
    {
        return $user->can('manage-categories');
    }

    public function update(User $user, CourseCategory $category): bool
    {
        return $user->can('manage-categories');
    }

    public function delete(User $user, CourseCategory $category): bool
    {
        return $user->can('manage-categories');
    }
}
