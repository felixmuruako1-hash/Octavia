<?php

namespace Database\Seeders;

use App\Support\Enums\UserRole;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolesAndPermissionsSeeder extends Seeder
{
    /**
     * Baseline permissions grouped by the domain that owns them. Admin
     * capabilities from prompt.md §19 map to `manage-*`; day-to-day actions
     * (submitting an assignment, messaging a mentor) are governed by
     * ownership checks in policies rather than a permission row, so this
     * list stays intentionally short and grows only for admin-gated
     * actions and cross-cutting moderation powers.
     */
    private const PERMISSIONS = [
        'manage-users',
        'manage-mentors',
        'manage-courses',
        'manage-tracks',
        'manage-categories',
        'manage-assignments',
        'manage-quizzes',
        'manage-projects',
        'manage-coding-exercises',
        'manage-mentorship',
        'manage-community',
        'manage-payments',
        'manage-certificates',
        'view-analytics',
        'manage-notifications',
        'manage-settings',
        'manage-cohorts',
        'moderate-community',
        'moderate-messages',
        'review-assignments',
        'review-code',
        'conduct-mentor-sessions',
    ];

    private const ROLE_PERMISSIONS = [
        'administrator' => self::PERMISSIONS,
        'moderator' => ['moderate-community', 'moderate-messages'],
        'instructor' => ['manage-courses', 'manage-tracks', 'manage-categories', 'manage-assignments', 'manage-quizzes', 'manage-projects', 'manage-coding-exercises', 'review-assignments'],
        'mentor' => ['review-assignments', 'review-code', 'conduct-mentor-sessions'],
        'learner' => [],
    ];

    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        foreach (self::PERMISSIONS as $permission) {
            Permission::findOrCreate($permission, 'web');
        }

        foreach (UserRole::cases() as $role) {
            $roleModel = Role::findOrCreate($role->value, 'web');
            $roleModel->syncPermissions(self::ROLE_PERMISSIONS[$role->value]);
        }

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
}
