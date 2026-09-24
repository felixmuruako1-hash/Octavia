<?php

namespace App\Support\Enums;

enum CohortEnrollmentStatus: string
{
    case Trial = 'trial';
    case Paid = 'paid';
    case Withdrawn = 'withdrawn';

    public function label(): string
    {
        return match ($this) {
            self::Trial => 'Trial',
            self::Paid => 'Paid',
            self::Withdrawn => 'Withdrawn',
        };
    }
}
