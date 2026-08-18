<?php

namespace App\Domain\Coding\Models;

use App\Models\User;
use App\Support\Concerns\HasUlidIdentifier;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CodeSubmission extends Model
{
    use HasFactory, HasUlidIdentifier;

    protected $fillable = [
        'code_exercise_id', 'user_id', 'code', 'status', 'result', 'passed',
        'runtime_ms', 'error', 'queued_at', 'started_at', 'completed_at',
    ];

    protected function casts(): array
    {
        return [
            'result' => 'array',
            'passed' => 'boolean',
            'queued_at' => 'datetime',
            'started_at' => 'datetime',
            'completed_at' => 'datetime',
        ];
    }

    public function exercise(): BelongsTo
    {
        return $this->belongsTo(CodeExercise::class, 'code_exercise_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
