<?php

namespace App\Domain\Cohorts\Models;

use App\Domain\Courses\Models\Course;
use App\Support\Concerns\HasUlidIdentifier;
use App\Support\Enums\CohortSessionStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CohortSession extends Model
{
    use HasFactory, HasUlidIdentifier;

    protected $fillable = [
        'cohort_id', 'course_id', 'week_number', 'title', 'scheduled_at', 'duration_minutes',
        'meeting_url', 'recording_url', 'status', 'reminder_sent_at',
    ];

    protected function casts(): array
    {
        return [
            'week_number' => 'integer',
            'scheduled_at' => 'datetime',
            'status' => CohortSessionStatus::class,
            'reminder_sent_at' => 'datetime',
        ];
    }

    public function cohort(): BelongsTo
    {
        return $this->belongsTo(Cohort::class);
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function isUpcoming(): bool
    {
        return $this->status === CohortSessionStatus::Scheduled && $this->scheduled_at->isFuture();
    }
}
