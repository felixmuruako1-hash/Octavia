<?php

namespace App\Http\Controllers\Cohorts;

use App\Domain\Certificates\Models\Certificate;
use App\Domain\Cohorts\Models\Cohort;
use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class CohortDashboardController extends Controller
{
    public function show(Request $request, Cohort $cohort): View
    {
        $user = $request->user();

        $enrollment = $user->cohortEnrollments()
            ->where('cohort_id', $cohort->id)
            ->with(['course', 'cohort'])
            ->first();

        abort_unless($enrollment, 403);

        $courseProgress = $user->courseProgress()->where('course_id', $enrollment->course_id)->first();

        $sessions = $cohort->sessions()
            ->where('course_id', $enrollment->course_id)
            ->orderBy('scheduled_at')
            ->get();

        $certificate = Certificate::where('user_id', $user->id)->where('course_id', $enrollment->course_id)->first();

        return view('cohorts.dashboard', [
            'cohort' => $cohort,
            'enrollment' => $enrollment,
            'courseProgress' => $courseProgress,
            'upcomingSessions' => $sessions->filter->isUpcoming()->values(),
            'pastSessions' => $sessions->reject->isUpcoming()->values(),
            'certificate' => $certificate,
        ]);
    }
}
