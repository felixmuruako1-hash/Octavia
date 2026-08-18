<?php

namespace App\Http\Controllers\Mentorship;

use App\Domain\Mentorship\Actions\AssignMentorToLearner;
use App\Domain\Mentorship\Models\MentorProfile;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class MentorshipController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        if ($user->hasRole('mentor')) {
            return view('mentorship.mentor-index', [
                'mentees' => $user->mentees()->wherePivot('status', 'active')->get(),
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
