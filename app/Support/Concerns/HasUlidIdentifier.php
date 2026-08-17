<?php

namespace App\Support\Concerns;

use Illuminate\Support\Str;

/**
 * Adds a public-facing ULID alongside the model's normal auto-increment
 * primary key. Internal foreign keys and joins keep using the fast,
 * narrow bigint `id`; anything user-visible (routes, API payloads) uses
 * `ulid` instead, so we never leak sequential database identifiers
 * (prompt.md §5 / §27) without paying the cost of ULID primary keys
 * across every foreign key and package migration in the schema.
 */
trait HasUlidIdentifier
{
    public static function bootHasUlidIdentifier(): void
    {
        static::creating(function ($model): void {
            if (empty($model->ulid)) {
                $model->ulid = (string) Str::ulid();
            }
        });
    }

    public function getRouteKeyName(): string
    {
        return 'ulid';
    }
}
