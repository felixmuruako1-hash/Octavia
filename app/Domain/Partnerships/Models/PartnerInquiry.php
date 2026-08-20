<?php

namespace App\Domain\Partnerships\Models;

use App\Support\Concerns\HasUlidIdentifier;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * A company's expression of interest in Octavia's learner pool
 * (prompt addendum §9 — "Talent interest / company registration").
 * Deliberately minimal: no matching, scoring, or portal — just a
 * durable record an administrator can act on manually until the
 * employer ecosystem (documented in FUTURE_EMPLOYER_ECOSYSTEM.md)
 * is actually built.
 */
class PartnerInquiry extends Model
{
    use HasFactory, HasUlidIdentifier;

    protected $fillable = [
        'company_name',
        'contact_name',
        'email',
        'industry',
        'expertise_needed',
        'experience_level',
        'engagement_type',
        'location',
        'message',
    ];

    protected function casts(): array
    {
        return [
            'reviewed_at' => 'datetime',
        ];
    }
}
