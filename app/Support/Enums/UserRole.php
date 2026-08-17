<?php

namespace App\Support\Enums;

/**
 * Canonical role names backing spatie/laravel-permission's DB-driven
 * roles table (see RolesAndPermissionsSeeder). Kept as an enum purely so
 * role names are referenced as `UserRole::Mentor->value` instead of
 * scattering the string 'mentor' across the codebase — spatie still owns
 * assignment/authorization, and a user may hold more than one of these
 * simultaneously (prompt.md §6: "A user may eventually have multiple
 * roles").
 */
enum UserRole: string
{
    case Learner = 'learner';
    case Mentor = 'mentor';
    case Instructor = 'instructor';
    case Moderator = 'moderator';
    case Administrator = 'administrator';

    public function label(): string
    {
        return match ($this) {
            self::Learner => 'Learner',
            self::Mentor => 'Mentor',
            self::Instructor => 'Instructor',
            self::Moderator => 'Moderator',
            self::Administrator => 'Administrator',
        };
    }

    /**
     * @return list<string>
     */
    public static function values(): array
    {
        return array_map(fn (self $role) => $role->value, self::cases());
    }
}
