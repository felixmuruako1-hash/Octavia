<?php

namespace App\Domain\Cohorts\Events;

use App\Domain\Cohorts\Models\CohortEnrollment;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class CohortPaidTierUnlocked
{
    use Dispatchable, SerializesModels;

    public function __construct(public CohortEnrollment $enrollment) {}
}
