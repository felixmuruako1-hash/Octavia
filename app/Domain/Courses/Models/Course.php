<?php

namespace App\Domain\Courses\Models;

use App\Domain\Assessments\Models\Quiz;
use App\Domain\Assignments\Models\Assignment;
use App\Domain\Cohorts\Models\CohortEnrollment;
use App\Domain\Learning\Models\CourseEnrollment;
use App\Domain\Learning\Models\CourseProgress;
use App\Models\User;
use App\Support\Concerns\HasUlidIdentifier;
use App\Support\Enums\CourseLevel;
use App\Support\Enums\PublishStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Course extends Model
{
    use HasFactory, HasUlidIdentifier;

    protected $fillable = [
        'track_id', 'path_order', 'category_id', 'created_by', 'title', 'slug', 'subtitle',
        'description', 'thumbnail_path', 'level', 'status', 'price_cents', 'currency', 'is_free',
        'excluded_from_subscription', 'is_cohort_exclusive', 'estimated_minutes', 'published_at',
    ];

    protected function casts(): array
    {
        return [
            'status' => PublishStatus::class,
            'level' => CourseLevel::class,
            'is_free' => 'boolean',
            'excluded_from_subscription' => 'boolean',
            'is_cohort_exclusive' => 'boolean',
            'published_at' => 'datetime',
            'price_cents' => 'integer',
        ];
    }

    public function track(): BelongsTo
    {
        return $this->belongsTo(Track::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(CourseCategory::class, 'category_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function modules(): HasMany
    {
        return $this->hasMany(CourseModule::class)->orderBy('order');
    }

    public function lessons(): HasMany
    {
        return $this->hasMany(Lesson::class)->orderBy('order');
    }

    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(CourseTag::class, 'course_tag_course');
    }

    public function prerequisites(): BelongsToMany
    {
        return $this->belongsToMany(self::class, 'course_prerequisites', 'course_id', 'prerequisite_course_id');
    }

    public function enrollments(): HasMany
    {
        return $this->hasMany(CourseEnrollment::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(CourseReview::class);
    }

    public function progressRecords(): HasMany
    {
        return $this->hasMany(CourseProgress::class);
    }

    public function quizzes(): HasMany
    {
        return $this->hasMany(Quiz::class);
    }

    public function assignments(): HasMany
    {
        return $this->hasMany(Assignment::class);
    }

    public function enrolledUsers(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'course_enrollments')
            ->withPivot(['status', 'enrolled_at', 'completed_at']);
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', PublishStatus::Published)
            ->whereNotNull('published_at');
    }

    public function isEnrolledBy(User $user): bool
    {
        return $this->enrollments()->where('user_id', $user->id)->exists();
    }

    /**
     * Null for every non-cohort course, and for any user who isn't
     * cohort-enrolled in this specific course — a single indexed lookup
     * that costs nothing for the overwhelming majority of lesson views.
     */
    public function cohortEnrollmentFor(User $user): ?CohortEnrollment
    {
        return CohortEnrollment::where('user_id', $user->id)->where('course_id', $this->id)->first();
    }

    /**
     * Checked both before a free enrollment and before a paid purchase is
     * even allowed to start checkout — a prerequisite gates access
     * regardless of how that access is obtained, and it must be enforced
     * before money changes hands, not after (a payment fulfilled via the
     * webhook has nowhere good to go if this fails at that point: the
     * charge already succeeded on Paystack's side, but locally there'd be
     * nothing to roll it back to without stranding the payment).
     */
    public function hasIncompletePrerequisiteFor(User $user): bool
    {
        if (! $this->prerequisites()->exists()) {
            return false;
        }

        return $this->prerequisites()
            ->whereDoesntHave('progressRecords', fn ($query) => $query->where('user_id', $user->id)->whereNotNull('completed_at'))
            ->exists();
    }

    public function averageRating(): float
    {
        return round((float) $this->reviews()->avg('rating'), 1);
    }

    public function formattedPrice(): string
    {
        if ($this->is_free) {
            return 'Free';
        }

        $symbol = match ($this->currency) {
            'NGN' => '₦',
            'USD' => '$',
            default => $this->currency.' ',
        };

        return $symbol.number_format($this->price_cents / 100, 2);
    }
}
