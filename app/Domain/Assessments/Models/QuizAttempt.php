<?php

namespace App\Domain\Assessments\Models;

use App\Models\User;
use App\Support\Concerns\HasUlidIdentifier;
use App\Support\Enums\QuizAttemptStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class QuizAttempt extends Model
{
    use HasFactory, HasUlidIdentifier;

    protected $fillable = [
        'user_id', 'quiz_id', 'attempt_number', 'status', 'score_percentage', 'passed',
        'started_at', 'submitted_at', 'graded_at',
    ];

    protected function casts(): array
    {
        return [
            'status' => QuizAttemptStatus::class,
            'passed' => 'boolean',
            'started_at' => 'datetime',
            'submitted_at' => 'datetime',
            'graded_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function quiz(): BelongsTo
    {
        return $this->belongsTo(Quiz::class);
    }

    public function answers(): HasMany
    {
        return $this->hasMany(QuizAnswer::class);
    }
}
