<?php

namespace App\Domain\Courses\Models;

use App\Domain\Media\Models\Media;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LessonContentBlock extends Model
{
    use HasFactory;

    protected $fillable = ['lesson_id', 'type', 'body', 'media_id', 'caption', 'order'];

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

    public function isHtml(): bool
    {
        return $this->type === 'html';
    }

    public function isImage(): bool
    {
        return $this->type === 'image';
    }

    /**
     * Images are embedded permanently into rendered lesson pages, so this
     * needs the disk's real (non-expiring) URL, same as inline content
     * images and thumbnails elsewhere — always uploaded with visibility
     * 'public' for exactly that reason.
     */
    public function imageUrl(): ?string
    {
        return $this->media?->temporaryUrl();
    }
}
