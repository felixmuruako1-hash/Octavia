<?php

namespace App\Domain\Courses\Models;

use App\Support\Concerns\HasUlidIdentifier;
use App\Support\Enums\PublishStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LearningPath extends Model
{
    use HasFactory, HasUlidIdentifier;

    protected $fillable = [
        'category_id', 'title', 'slug', 'description', 'thumbnail_path', 'status', 'order', 'published_at',
    ];

    protected function casts(): array
    {
        return [
            'status' => PublishStatus::class,
            'published_at' => 'datetime',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(CourseCategory::class, 'category_id');
    }

    public function courses(): HasMany
    {
        return $this->hasMany(Course::class)->orderBy('path_order');
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', PublishStatus::Published);
    }
}
