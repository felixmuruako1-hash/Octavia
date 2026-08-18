<?php

namespace App\Domain\Coding\Models;

use App\Domain\Courses\Models\Course;
use App\Domain\Courses\Models\Lesson;
use App\Support\Concerns\HasUlidIdentifier;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CodeExercise extends Model
{
    use HasFactory, HasUlidIdentifier;

    protected $fillable = [
        'course_id', 'lesson_id', 'title', 'description', 'language', 'starter_code',
        'solution_code', 'test_cases', 'time_limit_seconds', 'memory_limit_mb',
    ];

    protected function casts(): array
    {
        return ['test_cases' => 'array'];
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function lesson(): BelongsTo
    {
        return $this->belongsTo(Lesson::class);
    }

    public function submissions(): HasMany
    {
        return $this->hasMany(CodeSubmission::class);
    }
}
