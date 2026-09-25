<?php

namespace App\Http\Controllers\Cohorts;

use App\Domain\Cohorts\Actions\SubmitCohortSignup;
use App\Domain\Cohorts\Models\Cohort;
use App\Domain\Courses\Models\Course;
use App\Http\Controllers\Controller;
use App\Support\Cohorts\CohortTrackCopy;
use App\Support\Enums\PublishStatus;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Laravel\Fortify\Contracts\CreatesNewUsers;

class CohortSignupController extends Controller
{
    public function create(Cohort $cohort): View
    {
        abort_unless($cohort->status === PublishStatus::Published, 404);

        $cohort->load(['courses' => fn ($query) => $query->orderByPivot('order')]);

        return view('cohorts.signup', ['cohort' => $cohort, 'trackCopy' => CohortTrackCopy::all()]);
    }

    /**
     * Guests get the full form (name/email/password) and a brand new
     * account — created through the exact same CreatesNewUsers contract
     * Fortify's own registration uses, so a cohort signup is never a
     * second, divergent way to create a user. An already-authenticated
     * visitor only picks a course; their existing account is reused as-is,
     * never re-authenticated or re-validated here.
     */
    public function store(Request $request, Cohort $cohort, SubmitCohortSignup $submitCohortSignup, CreatesNewUsers $createsNewUsers): RedirectResponse
    {
        abort_unless($cohort->status === PublishStatus::Published, 404);

        $courseIds = $cohort->courses()->pluck('courses.id')->all();

        // Required here regardless of guest/authenticated: session
        // logistics (live class reminders) need a phone number on file for
        // every cohort enrollee, not just new accounts, so an
        // already-authenticated user without one on their profile still
        // has to supply it to enroll.
        $validated = $request->validate([
            'course_id' => ['required', Rule::in($courseIds)],
            'phone' => ['required', 'string', 'max:30'],
        ]);

        if (Auth::check()) {
            $user = $request->user();
            $user->forceFill(['phone' => $validated['phone']])->save();
        } else {
            $user = $createsNewUsers->create($request->only('name', 'email', 'phone', 'password', 'password_confirmation'));

            Auth::login($user);
            $request->session()->regenerate();
        }

        $course = Course::whereKey($validated['course_id'])->firstOrFail();

        $submitCohortSignup->handle($cohort, $user, $course);

        return redirect()->route('cohorts.dashboard', $cohort)->with('status', 'cohort-enrolled');
    }
}
