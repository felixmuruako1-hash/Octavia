<?php

namespace App\Domain\Mentorship\Models;

use App\Models\User;
use App\Support\Concerns\HasUlidIdentifier;
use App\Support\Enums\MentorSessionStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MentorSession extends Model
{
    use HasFactory, HasUlidIdentifier;

    protected $fillable = [
        'mentor_id', 'learner_id', 'title', 'scheduled_at', 'duration_minutes',
        'meeting_url', 'status', 'notes',
    ];

    protected function casts(): array
    {
        return [
            'scheduled_at' => 'datetime',
            'status' => MentorSessionStatus::class,
        ];
    }

    public function mentor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'mentor_id');
    }

    public function learner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'learner_id');
    }

    public function isUpcoming(): bool
    {
        return $this->status === MentorSessionStatus::Scheduled && $this->scheduled_at->isFuture();
    }
}
