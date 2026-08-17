<?php

namespace App\Domain\Courses\Services;

use App\Domain\Courses\Models\Course;
use App\Support\Caching\CacheVersion;
use Illuminate\Contracts\Pagination\CursorPaginator;
use Illuminate\Support\Facades\Cache;

/**
 * The only place published-course reads happen. Keeps N+1s and cache
 * invalidation in one spot instead of scattered across controllers —
 * prompt.md §24 (cache published course metadata) and §30 (cursor
 * pagination for large listings).
 */
class CourseCatalog
{
    public function published(?string $categorySlug = null, ?string $cursor = null): CursorPaginator
    {
        return Course::published()
            ->with(['category', 'creator', 'tags'])
            ->withCount('enrollments')
            ->when($categorySlug, fn ($query) => $query->whereHas('category', fn ($q) => $q->where('slug', $categorySlug)))
            ->orderByDesc('published_at')
            ->cursorPaginate(12, ['*'], 'cursor', $cursor);
    }

    public function bySlug(string $slug): ?Course
    {
        $key = CacheVersion::key('courses', "slug:{$slug}");

        return Cache::remember($key, now()->addMinutes(30), function () use ($slug) {
            return Course::published()
                ->with(['category', 'tags', 'learningPath', 'modules.lessons', 'reviews.user'])
                ->where('slug', $slug)
                ->first();
        });
    }

    public static function invalidate(): void
    {
        CacheVersion::bump('courses');
    }
}
