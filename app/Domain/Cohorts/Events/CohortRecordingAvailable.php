<?php

namespace App\Domain\Cohorts\Events;

use App\Domain\Cohorts\Models\CohortSession;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class CohortRecordingAvailable
{
    use Dispatchable, SerializesModels;

    public function __construct(public CohortSession $session) {}
}
