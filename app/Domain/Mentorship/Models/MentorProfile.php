<?php

namespace App\Domain\Mentorship\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MentorProfile extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'headline', 'bio', 'expertise', 'years_experience', 'availability',
        'average_rating', 'total_reviews', 'accepting_learners',
    ];

    protected function casts(): array
    {
        return [
            'expertise' => 'array',
            'availability' => 'array',
            'average_rating' => 'decimal:2',
            'accepting_learners' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
