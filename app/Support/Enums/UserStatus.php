<?php

namespace App\Support\Enums;

enum UserStatus: string
{
    case Active = 'active';
    case Suspended = 'suspended';
    case PendingReview = 'pending_review';
    case Deactivated = 'deactivated';

    public function label(): string
    {
        return match ($this) {
            self::Active => 'Active',
            self::Suspended => 'Suspended',
            self::PendingReview => 'Pending Review',
            self::Deactivated => 'Deactivated',
        };
    }
}
