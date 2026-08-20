<?php

namespace App\Domain\Courses\Models;

use App\Domain\Media\Models\Media;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LessonVideo extends Model
{
    protected $fillable = [
        'lesson_id', 'media_id', 'provider', 'external_id', 'external_url', 'duration_seconds', 'thumbnail_path', 'order',
    ];

    protected function casts(): array
    {
        return [
            'order' => 'integer',
        ];
    }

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

    public function isYoutube(): bool
    {
        return $this->provider === 'youtube' && $this->external_id !== null;
    }

    /**
     * youtube-nocookie.com defers setting any cookies until the viewer
     * actually presses play, instead of on iframe load.
     */
    public function youtubeEmbedUrl(): ?string
    {
        return $this->isYoutube()
            ? 'https://www.youtube-nocookie.com/embed/'.$this->external_id.'?rel=0'
            : null;
    }

    public function youtubeThumbnailUrl(): ?string
    {
        return $this->isYoutube()
            ? 'https://img.youtube.com/vi/'.$this->external_id.'/maxresdefault.jpg'
            : null;
    }

    /**
     * Recognizes youtube.com/watch, youtu.be/, /embed/, and /shorts/ links
     * (with or without extra query params) and returns the 11-character
     * video id, or null if the URL isn't a YouTube link at all.
     */
    public static function parseYoutubeId(string $url): ?string
    {
        $pattern = '~^https?://(?:www\.|m\.)?(?:youtube\.com/(?:watch\?v=|embed/|shorts/)|youtu\.be/)([A-Za-z0-9_-]{11})~i';

        return preg_match($pattern, trim($url), $matches) ? $matches[1] : null;
    }
}
