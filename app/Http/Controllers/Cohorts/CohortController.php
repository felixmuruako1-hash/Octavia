<?php

namespace App\Http\Controllers\Cohorts;

use App\Domain\Cohorts\Models\Cohort;
use App\Http\Controllers\Controller;
use App\Support\Cohorts\CohortTrackCopy;
use App\Support\Enums\PublishStatus;
use Illuminate\Contracts\View\View;

class CohortController extends Controller
{
    public function show(Cohort $cohort): View
    {
        abort_unless($cohort->status === PublishStatus::Published, 404);

        $cohort->load(['courses' => fn ($query) => $query->orderByPivot('order')]);

        return view('cohorts.show', ['cohort' => $cohort, 'trackCopy' => CohortTrackCopy::all()]);
    }
}
