<?php

namespace App\Support\Enums;

use Illuminate\Support\Carbon;

enum SubscriptionInterval: string
{
    case Monthly = 'monthly';
    case Quarterly = 'quarterly';
    case Yearly = 'yearly';

    public function label(): string
    {
        return match ($this) {
            self::Monthly => 'Monthly',
            self::Quarterly => 'Quarterly',
            self::Yearly => 'Yearly',
        };
    }

    /**
     * Paystack's Create Plan `interval` values don't match ours 1:1 — it
     * has no "yearly", only "annually".
     */
    public function toPaystackInterval(): string
    {
        return match ($this) {
            self::Monthly => 'monthly',
            self::Quarterly => 'quarterly',
            self::Yearly => 'annually',
        };
    }

    public function addOnePeriodTo(Carbon $date): Carbon
    {
        return match ($this) {
            self::Monthly => $date->copy()->addMonthNoOverflow(),
            self::Quarterly => $date->copy()->addMonthsNoOverflow(3),
            self::Yearly => $date->copy()->addYearNoOverflow(),
        };
    }
}
