<?php

namespace App\Domain\Courses\Policies;

use App\Domain\Courses\Models\Course;
use App\Models\User;
use App\Support\Enums\PublishStatus;

class CoursePolicy
{
    public function view(?User $user, Course $course): bool
    {
        if ($course->status === PublishStatus::Published) {
            return true;
        }

        return $user && ($user->id === $course->created_by || $user->can('manage-courses'));
    }

    public function create(User $user): bool
    {
        return $user->can('manage-courses');
    }

    public function update(User $user, Course $course): bool
    {
        return $user->can('manage-courses') || $user->id === $course->created_by;
    }

    public function delete(User $user, Course $course): bool
    {
        return $user->can('manage-courses');
    }

    public function enroll(User $user, Course $course): bool
    {
        return $course->status === PublishStatus::Published && ! $course->isEnrolledBy($user);
    }
}
