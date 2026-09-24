<?php

namespace App\Domain\Cohorts\Models;

use App\Domain\Courses\Models\Course;
use App\Models\User;
use App\Support\Concerns\HasUlidIdentifier;
use App\Support\Enums\PublishStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Cohort extends Model
{
    use HasFactory, HasUlidIdentifier;

    protected $fillable = [
        'title', 'slug', 'description', 'status', 'starts_at', 'ends_at', 'free_weeks', 'created_by',
    ];

    protected function casts(): array
    {
        return [
            'status' => PublishStatus::class,
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
            'free_weeks' => 'integer',
        ];
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function courses(): BelongsToMany
    {
        return $this->belongsToMany(Course::class, 'cohort_courses')
            ->withPivot(['price_cents', 'currency', 'order'])
            ->orderByPivot('order');
    }

    public function enrollments(): HasMany
    {
        return $this->hasMany(CohortEnrollment::class);
    }

    public function sessions(): HasMany
    {
        return $this->hasMany(CohortSession::class);
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', PublishStatus::Published);
    }

    /**
     * The active program week (1-based), or null before it starts / after
     * it ends. Derived on the fly rather than stored so nothing has to keep
     * it in sync — "what week is it" changes every 7 days on its own.
     */
    public function currentWeek(): ?int
    {
        if (! $this->starts_at || ! $this->ends_at || now()->lt($this->starts_at) || now()->gt($this->ends_at)) {
            return null;
        }

        return min(6, intdiv(now()->diffInDays($this->starts_at), 7) + 1);
    }
}
