<?php

namespace App\Models;

use App\Domain\Certificates\Models\Certificate;
use App\Domain\Courses\Models\Course;
use App\Domain\Learning\Models\CourseEnrollment;
use App\Domain\Learning\Models\CourseProgress;
use App\Domain\Learning\Models\LessonProgress;
use App\Domain\Mentorship\Models\MentorAssignment;
use App\Domain\Mentorship\Models\MentorProfile;
use App\Domain\Mentorship\Models\MentorSession;
use App\Domain\Messaging\Models\Conversation;
use App\Support\Concerns\HasUlidIdentifier;
use App\Support\Enums\UserRole;
use App\Support\Enums\UserStatus;
use Database\Factories\UserFactory;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Fortify\TwoFactorAuthenticatable;
use Laravel\Passkeys\Contracts\PasskeyUser;
use Laravel\Passkeys\PasskeyAuthenticatable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable implements MustVerifyEmail, PasskeyUser
{
    /** @use HasFactory<UserFactory> */
    use HasApiTokens, HasFactory, HasRoles, HasUlidIdentifier, Notifiable, PasskeyAuthenticatable, TwoFactorAuthenticatable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'avatar_path',
        'bio',
        'timezone',
        // `status` is intentionally mass-assignable: the only caller is
        // AdminUserController::updateStatus, gated by the `administrator`
        // role middleware and UserPolicy::suspend — never on the
        // self-service profile update path.
        'status',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
        'two_factor_recovery_codes',
        'two_factor_secret',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'last_active_at' => 'datetime',
            'password' => 'hashed',
            'status' => UserStatus::class,
        ];
    }

    public function isAdministrator(): bool
    {
        return $this->hasRole(UserRole::Administrator->value);
    }

    public function isActive(): bool
    {
        return $this->status === UserStatus::Active;
    }

    public function touchLastActive(): void
    {
        $this->forceFill(['last_active_at' => now()])->saveQuietly();
    }

    public function courseEnrollments(): HasMany
    {
        return $this->hasMany(CourseEnrollment::class);
    }

    public function enrolledCourses(): BelongsToMany
    {
        return $this->belongsToMany(Course::class, 'course_enrollments')
            ->withPivot(['status', 'enrolled_at', 'completed_at']);
    }

    public function lessonProgress(): HasMany
    {
        return $this->hasMany(LessonProgress::class);
    }

    public function courseProgress(): HasMany
    {
        return $this->hasMany(CourseProgress::class);
    }

    public function mentorProfile(): HasOne
    {
        return $this->hasOne(MentorProfile::class);
    }

    public function mentees(): BelongsToMany
    {
        return $this->belongsToMany(self::class, 'mentor_assignments', 'mentor_id', 'learner_id')
            ->withPivot(['status', 'assigned_at', 'ended_at']);
    }

    public function mentors(): BelongsToMany
    {
        return $this->belongsToMany(self::class, 'mentor_assignments', 'learner_id', 'mentor_id')
            ->withPivot(['status', 'assigned_at', 'ended_at']);
    }

    public function mentorAssignmentsAsMentor(): HasMany
    {
        return $this->hasMany(MentorAssignment::class, 'mentor_id');
    }

    public function mentorAssignmentsAsLearner(): HasMany
    {
        return $this->hasMany(MentorAssignment::class, 'learner_id');
    }

    public function mentorSessionsAsMentor(): HasMany
    {
        return $this->hasMany(MentorSession::class, 'mentor_id');
    }

    public function mentorSessionsAsLearner(): HasMany
    {
        return $this->hasMany(MentorSession::class, 'learner_id');
    }

    public function conversations(): BelongsToMany
    {
        return $this->belongsToMany(Conversation::class, 'conversation_participants')
            ->withPivot(['last_read_message_id', 'last_read_at', 'joined_at']);
    }

    public function certificates(): HasMany
    {
        return $this->hasMany(Certificate::class);
    }
}
