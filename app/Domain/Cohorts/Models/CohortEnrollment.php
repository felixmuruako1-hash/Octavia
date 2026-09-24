<?php

namespace App\Domain\Cohorts\Models;

use App\Domain\Courses\Models\Course;
use App\Models\User;
use App\Support\Concerns\HasUlidIdentifier;
use App\Support\Enums\CohortEnrollmentStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CohortEnrollment extends Model
{
    use HasFactory, HasUlidIdentifier;

    protected $fillable = [
        'cohort_id', 'user_id', 'course_id', 'status', 'price_cents', 'currency', 'paid_at',
        'free_trial_reminder_sent_at', 'referral_eligible', 'referral_note', 'flagged_by', 'flagged_at',
    ];

    protected function casts(): array
    {
        return [
            'status' => CohortEnrollmentStatus::class,
            'price_cents' => 'integer',
            'paid_at' => 'datetime',
            'free_trial_reminder_sent_at' => 'datetime',
            'referral_eligible' => 'boolean',
            'flagged_at' => 'datetime',
        ];
    }

    public function cohort(): BelongsTo
    {
        return $this->belongsTo(Cohort::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function flaggedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'flagged_by');
    }

    /**
     * Whether weeks 3-6 are unlocked for this student. No time component —
     * once paid, access never expires; the free-trial-ending email is a
     * reminder only, not a revocation.
     */
    public function hasAccess(): bool
    {
        return $this->status !== CohortEnrollmentStatus::Withdrawn && $this->paid_at !== null;
    }

    public function formattedPrice(): string
    {
        $symbol = match ($this->currency) {
            'NGN' => '₦',
            'USD' => '$',
            default => $this->currency.' ',
        };

        return $symbol.number_format($this->price_cents / 100, 2);
    }
}
