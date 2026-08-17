<?php

namespace App\Domain\Learning\Models;

use App\Domain\Courses\Models\Course;
use App\Domain\Courses\Models\Lesson;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * The aggregate row prompt.md §9 requires: read on every dashboard load,
 * written only by UpdateCourseProgress. Never recompute this from a full
 * lesson scan in a controller.
 */
class CourseProgress extends Model
{
    protected $table = 'course_progress';

    protected $fillable = [
        'user_id', 'course_id', 'completed_lessons', 'total_lessons', 'progress_percentage',
        'last_lesson_id', 'started_at', 'completed_at', 'last_accessed_at',
    ];

    protected function casts(): array
    {
        return [
            'started_at' => 'datetime',
            'completed_at' => 'datetime',
            'last_accessed_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function lastLesson(): BelongsTo
    {
        return $this->belongsTo(Lesson::class, 'last_lesson_id');
    }
}
