<?php

namespace App\Support\Navigation;

use App\Models\User;
use App\Support\Enums\UserRole;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Route;

/**
 * Builds the primary sidebar/bottom-nav item list per prompt.md §45 nav
 * ("Dashboard, My Learning, Practice, Projects, Mentorship, Messages,
 * Community, Profile") for the authenticated user's role. Routes that
 * belong to a domain not yet built resolve to '#' instead of throwing, so
 * each phase can light up its own entry just by defining the route name
 * — nothing here needs to change when Courses/Mentorship/etc. land.
 */
class NavigationBuilder
{
    public static function forUser(?User $user): Collection
    {
        if (! $user) {
            return collect();
        }

        $items = match (true) {
            $user->hasRole(UserRole::Administrator->value) => self::adminItems(),
            $user->hasRole(UserRole::Instructor->value) => self::instructorItems(),
            $user->hasRole(UserRole::Mentor->value) => self::mentorItems(),
            default => self::studentItems(),
        };

        return collect($items)->map(fn (array $item) => [
            ...$item,
            'href' => Route::has($item['route']) ? route($item['route']) : '#',
            'active' => Route::has($item['route']) && request()->routeIs($item['route'].'*'),
        ]);
    }

    private static function studentItems(): array
    {
        return [
            ['route' => 'dashboard', 'icon' => 'dashboard', 'label' => 'Dashboard'],
            ['route' => 'courses.index', 'icon' => 'menu_book', 'label' => 'My Courses'],
            ['route' => 'tracks.index', 'icon' => 'route', 'label' => 'Tracks'],
            ['route' => 'subscriptions.index', 'icon' => 'workspace_premium', 'label' => 'Membership'],
            ['route' => 'coding.index', 'icon' => 'code', 'label' => 'Coding Sandbox'],
            ['route' => 'community.index', 'icon' => 'group', 'label' => 'Community'],
            ['route' => 'mentorship.index', 'icon' => 'psychology', 'label' => 'Mentorship'],
            ['route' => 'messages.index', 'icon' => 'forum', 'label' => 'Messages'],
        ];
    }

    private static function mentorItems(): array
    {
        return [
            ['route' => 'dashboard', 'icon' => 'dashboard', 'label' => 'Dashboard'],
            ['route' => 'mentorship.index', 'icon' => 'psychology', 'label' => 'My Learners'],
            ['route' => 'mentorship.sessions.index', 'icon' => 'calendar_month', 'label' => 'Sessions'],
            ['route' => 'assignments.review-queue', 'icon' => 'fact_check', 'label' => 'Review Queue'],
            ['route' => 'messages.index', 'icon' => 'forum', 'label' => 'Messages'],
            ['route' => 'community.index', 'icon' => 'group', 'label' => 'Community'],
        ];
    }

    private static function instructorItems(): array
    {
        return [
            ['route' => 'dashboard', 'icon' => 'dashboard', 'label' => 'Dashboard'],
            ['route' => 'admin.tracks.index', 'icon' => 'route', 'label' => 'Tracks'],
            ['route' => 'admin.categories.index', 'icon' => 'category', 'label' => 'Categories'],
            ['route' => 'assignments.review-queue', 'icon' => 'fact_check', 'label' => 'Review Queue'],
            ['route' => 'messages.index', 'icon' => 'forum', 'label' => 'Messages'],
            ['route' => 'community.index', 'icon' => 'group', 'label' => 'Community'],
        ];
    }

    private static function adminItems(): array
    {
        return [
            ['route' => 'dashboard', 'icon' => 'dashboard', 'label' => 'Overview'],
            ['route' => 'admin.users.index', 'icon' => 'group', 'label' => 'Users'],
            ['route' => 'admin.courses.index', 'icon' => 'menu_book', 'label' => 'Courses'],
            ['route' => 'admin.tracks.index', 'icon' => 'route', 'label' => 'Tracks'],
            ['route' => 'admin.categories.index', 'icon' => 'category', 'label' => 'Categories'],
            ['route' => 'admin.mentorship.index', 'icon' => 'psychology', 'label' => 'Mentorship'],
            ['route' => 'admin.cohorts.index', 'icon' => 'groups', 'label' => 'Cohorts'],
            ['route' => 'admin.cohort-enrollments.index', 'icon' => 'how_to_reg', 'label' => 'Cohort Students'],
            ['route' => 'admin.payments.index', 'icon' => 'payments', 'label' => 'Payments'],
            ['route' => 'admin.subscription-plans.index', 'icon' => 'workspace_premium', 'label' => 'Subscription plans'],
            ['route' => 'admin.analytics.index', 'icon' => 'monitoring', 'label' => 'Analytics'],
        ];
    }
}
