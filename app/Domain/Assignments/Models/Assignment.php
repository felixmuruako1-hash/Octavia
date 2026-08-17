<?php

namespace App\Domain\Assignments\Models;

use App\Domain\Courses\Models\Course;
use App\Domain\Courses\Models\Lesson;
use App\Support\Concerns\HasUlidIdentifier;
use App\Support\Enums\AssignmentKind;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Assignment extends Model
{
    use HasFactory, HasUlidIdentifier;

    protected $fillable = [
        'kind', 'course_id', 'lesson_id', 'title', 'description', 'instructions', 'requirements',
        'deadline', 'max_score', 'difficulty', 'estimated_minutes',
    ];

    protected function casts(): array
    {
        return [
            'kind' => AssignmentKind::class,
            'deadline' => 'datetime',
        ];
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
        return $this->hasMany(AssignmentSubmission::class);
    }

    public function scopeProjects(Builder $query): Builder
    {
        return $query->where('kind', AssignmentKind::Project);
    }

    public function scopeAssignments(Builder $query): Builder
    {
        return $query->where('kind', AssignmentKind::Assignment);
    }

    public function isPastDeadline(): bool
    {
        return $this->deadline !== null && $this->deadline->isPast();
    }
}
