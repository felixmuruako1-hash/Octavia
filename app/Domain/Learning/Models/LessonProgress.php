<?php

namespace App\Domain\Learning\Models;

use App\Domain\Courses\Models\Course;
use App\Domain\Courses\Models\Lesson;
use App\Models\User;
use App\Support\Enums\ProgressStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LessonProgress extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'lesson_id', 'course_id', 'status', 'completed_at', 'last_accessed_at'];

    protected function casts(): array
    {
        return [
            'status' => ProgressStatus::class,
            'completed_at' => 'datetime',
            'last_accessed_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function lesson(): BelongsTo
    {
        return $this->belongsTo(Lesson::class);
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }
}
