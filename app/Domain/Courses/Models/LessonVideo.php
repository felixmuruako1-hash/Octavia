<?php

namespace App\Domain\Courses\Models;

use App\Domain\Media\Models\Media;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LessonVideo extends Model
{
    protected $fillable = [
        'lesson_id', 'media_id', 'provider', 'external_id', 'external_url', 'duration_seconds', 'thumbnail_path',
    ];

    public function lesson(): BelongsTo
    {
        return $this->belongsTo(Lesson::class);
    }

    public function media(): BelongsTo
    {
        return $this->belongsTo(Media::class);
    }

    /**
     * Browser gets a signed URL straight from object storage/CDN — never
     * a proxied stream through this app (prompt.md §10).
     */
    public function playbackUrl(): ?string
    {
        if ($this->external_url) {
            return $this->external_url;
        }

        return $this->media?->temporaryUrl(120);
    }
}
