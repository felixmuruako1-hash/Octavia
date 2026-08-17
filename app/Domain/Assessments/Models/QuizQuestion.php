<?php

namespace App\Domain\Assessments\Models;

use App\Support\Enums\QuizQuestionType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class QuizQuestion extends Model
{
    use HasFactory;

    protected $fillable = ['quiz_id', 'type', 'prompt', 'code_language', 'expected_answer', 'order', 'points'];

    protected function casts(): array
    {
        return ['type' => QuizQuestionType::class];
    }

    public function quiz(): BelongsTo
    {
        return $this->belongsTo(Quiz::class);
    }

    public function options(): HasMany
    {
        return $this->hasMany(QuizOption::class)->orderBy('order');
    }
}
