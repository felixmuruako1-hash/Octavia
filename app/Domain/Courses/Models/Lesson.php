<?php

namespace App\Domain\Courses\Models;

use App\Domain\Assessments\Models\Quiz;
use App\Support\Concerns\HasUlidIdentifier;
use App\Support\Enums\LessonType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Collection;

class Lesson extends Model
{
    use HasFactory, HasUlidIdentifier;

    protected $fillable = [
        'course_module_id', 'course_id', 'title', 'slug', 'type', 'order', 'estimated_minutes', 'is_preview',
    ];

    protected function casts(): array
    {
        return [
            'type' => LessonType::class,
            'is_preview' => 'boolean',
        ];
    }

    public function module(): BelongsTo
    {
        return $this->belongsTo(CourseModule::class, 'course_module_id');
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function video(): HasOne
    {
        return $this->hasOne(LessonVideo::class);
    }

    public function quiz(): HasOne
    {
        return $this->hasOne(Quiz::class);
    }

    public function resources(): HasMany
    {
        return $this->hasMany(LessonResource::class)->orderBy('order');
    }

    public function attachments(): HasMany
    {
        return $this->hasMany(LessonAttachment::class)->orderBy('order');
    }

    public function contentBlocks(): HasMany
    {
        return $this->hasMany(LessonContentBlock::class)->orderBy('order');
    }

    /**
     * The video (if any) and every content block, interleaved into a
     * single sequence by comparing their independently-tracked `order`
     * columns — this is what lets an admin position a block before or
     * after the video rather than the video always leading. Each item
     * carries a `key` ("video" or "block:{id}") that the move/reorder
     * admin endpoints use to identify a specific item.
     *
     * Callers must eager-load both `video` and `contentBlocks` first —
     * this reads the already-loaded relations rather than querying, so a
     * missing eager load fails loudly (lazy loading is disabled app-wide)
     * instead of silently N+1ing.
     */
    public function orderedContent(): Collection
    {
        $items = $this->contentBlocks->map(fn (LessonContentBlock $block) => [
            'key' => "block:{$block->id}",
            'type' => $block->type,
            'order' => $block->order,
            'item' => $block,
        ]);

        if ($this->video) {
            $items->push([
                'key' => 'video',
                'type' => 'video',
                'order' => $this->video->order,
                'item' => $this->video,
            ]);
        }

        return $items->sortBy('order')->values();
    }
}
