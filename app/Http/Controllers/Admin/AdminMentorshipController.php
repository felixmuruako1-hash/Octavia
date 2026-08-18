<?php

namespace App\Http\Controllers\Admin;

use App\Domain\Mentorship\Models\MentorAssignment;
use App\Domain\Mentorship\Models\MentorProfile;
use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

class AdminMentorshipController extends Controller
{
    public function index(): View
    {
        return view('admin.mentorship.index', [
            'mentors' => MentorProfile::with('user')->orderByDesc('average_rating')->get(),
            'assignments' => MentorAssignment::with(['mentor', 'learner'])->where('status', 'active')->latest('assigned_at')->paginate(20),
        ]);
    }
}
