<?php

namespace App\Http\Controllers\Mentorship;

use App\Domain\Assignments\Models\AssignmentSubmission;
use App\Domain\Learning\Models\CourseProgress;
use App\Domain\Mentorship\Actions\AssignMentorToLearner;
use App\Domain\Mentorship\Models\MentorProfile;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Support\Enums\SubmissionStatus;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class MentorshipController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        if ($user->hasRole('mentor')) {
            $mentees = $user->mentees()->wherePivot('status', 'active')->get();

            $latestProgressByUser = $mentees->isEmpty() ? collect() : CourseProgress::with('course')
                ->whereIn('user_id', $mentees->pluck('id'))
                ->orderByDesc('last_accessed_at')
                ->get()
                ->unique('user_id')
                ->keyBy('user_id');

            $needsAttentionByUser = AssignmentSubmission::whereIn('user_id', $mentees->pluck('id'))
                ->whereIn('status', [SubmissionStatus::Submitted, SubmissionStatus::ResubmissionRequired])
                ->get()
                ->groupBy('user_id');

            return view('mentorship.mentor-index', [
                'mentees' => $mentees,
                'latestProgressByUser' => $latestProgressByUser,
                'needsAttentionByUser' => $needsAttentionByUser,
            ]);
        }

        $myMentors = $user->mentors()->wherePivot('status', 'active')->get();

        $availableMentors = MentorProfile::with('user')
            ->where('accepting_learners', true)
            ->whereNotIn('user_id', $myMentors->pluck('id'))
            ->paginate(12);

        return view('mentorship.index', ['myMentors' => $myMentors, 'availableMentors' => $availableMentors]);
    }

    public function requestMentor(Request $request, User $mentor, AssignMentorToLearner $assignMentorToLearner): RedirectResponse
    {
        $assignMentorToLearner->handle($mentor, $request->user());

        return redirect()->route('mentorship.index')->with('status', 'mentor-assigned');
    }
}
