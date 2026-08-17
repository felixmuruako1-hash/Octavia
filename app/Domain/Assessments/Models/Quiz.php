<?php

namespace App\Domain\Assessments\Models;

use App\Domain\Courses\Models\Course;
use App\Domain\Courses\Models\Lesson;
use App\Support\Concerns\HasUlidIdentifier;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Quiz extends Model
{
    use HasFactory, HasUlidIdentifier;

    protected $fillable = [
        'course_id', 'lesson_id', 'title', 'description', 'time_limit_minutes',
        'passing_score_percentage', 'max_attempts', 'shuffle_questions',
    ];

    protected function casts(): array
    {
        return ['shuffle_questions' => 'boolean'];
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function lesson(): BelongsTo
    {
        return $this->belongsTo(Lesson::class);
    }

    public function questions(): HasMany
    {
        return $this->hasMany(QuizQuestion::class)->orderBy('order');
    }

    public function attempts(): HasMany
    {
        return $this->hasMany(QuizAttempt::class);
    }

    public function totalPoints(): int
    {
        return $this->questions()->sum('points');
    }
}
