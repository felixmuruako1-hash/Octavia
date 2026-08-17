<?php

namespace App\Support\Caching;

use Illuminate\Support\Facades\Cache;

/**
 * Tag-free cache invalidation that works on every driver, including the
 * `database` store this app runs on locally (native cache tags require
 * Redis/Memcached/array/DynamoDB — prompt.md §24 says "use cache tags
 * where supported", this is the supported-everywhere fallback for that
 * intent). Each named "bucket" (e.g. 'courses', 'mentors') has a version
 * counter; cache keys embed the current version, and bumping the counter
 * instantly orphans every previously-cached key for that bucket without
 * having to enumerate or delete them.
 */
class CacheVersion
{
    public static function key(string $bucket, string $suffix): string
    {
        return "{$bucket}:v".self::current($bucket).":{$suffix}";
    }

    public static function current(string $bucket): int
    {
        return (int) Cache::rememberForever(self::versionKey($bucket), fn () => 1);
    }

    public static function bump(string $bucket): void
    {
        Cache::forever(self::versionKey($bucket), self::current($bucket) + 1);
    }

    private static function versionKey(string $bucket): string
    {
        return "cache-version:{$bucket}";
    }
}
