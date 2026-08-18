<?php

namespace App\Domain\Analytics\Models;

use Illuminate\Database\Eloquent\Model;

class DailyCourseStatistic extends Model
{
    protected $fillable = [
        'date', 'new_enrollments', 'total_enrollments', 'completions',
        'published_courses', 'average_progress_percentage',
    ];
}
