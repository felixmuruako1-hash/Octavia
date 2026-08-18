<?php

namespace App\Domain\Analytics\Models;

use Illuminate\Database\Eloquent\Model;

class DailyLearningStatistic extends Model
{
    protected $fillable = [
        'date', 'lessons_completed', 'quizzes_attempted', 'assignments_submitted',
        'code_submissions', 'mentor_sessions_held',
    ];
}
