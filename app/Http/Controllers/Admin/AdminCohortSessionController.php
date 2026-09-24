<?php

namespace App\Http\Controllers\Admin;

use App\Domain\Cohorts\Events\CohortRecordingAvailable;
use App\Domain\Cohorts\Models\Cohort;
use App\Domain\Cohorts\Models\CohortSession;
use App\Http\Controllers\Controller;
use App\Support\Enums\CohortSessionStatus;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AdminCohortSessionController extends Controller
{
    public function index(Cohort $cohort): View
    {
        $this->authorize('update', $cohort);

        $sessions = $cohort->sessions()->with('course')->orderBy('scheduled_at')->get();

        return view('admin.cohort-sessions.index', ['cohort' => $cohort, 'sessions' => $sessions]);
    }

    public function create(Cohort $cohort): View
    {
        $this->authorize('update', $cohort);

        return view('admin.cohort-sessions.create', [
            'cohort' => $cohort->load('courses'),
            'session' => new CohortSession(['duration_minutes' => 60]),
        ]);
    }

    public function store(Request $request, Cohort $cohort): RedirectResponse
    {
        $this->authorize('update', $cohort);

        $validated = $this->validated($request, $cohort);

        $cohort->sessions()->create([
            ...$validated,
            'status' => CohortSessionStatus::Scheduled,
        ]);

        return redirect()->route('admin.cohort-sessions.index', $cohort)->with('status', 'cohort-session-created');
    }

    public function edit(Cohort $cohort, CohortSession $session): View
    {
        $this->authorize('update', $cohort);

        return view('admin.cohort-sessions.edit', [
            'cohort' => $cohort->load('courses'),
            'session' => $session,
        ]);
    }

    public function update(Request $request, Cohort $cohort, CohortSession $session): RedirectResponse
    {
        $this->authorize('update', $cohort);

        $validated = $this->validated($request, $cohort);

        $status = $request->validate(['status' => ['required', Rule::enum(CohortSessionStatus::class)]]);

        $session->update([...$validated, ...$status]);

        return redirect()->route('admin.cohort-sessions.index', $cohort)->with('status', 'cohort-session-updated');
    }

    /**
     * Fires the "recording available" email to every student enrolled in
     * this course-track — attaching a recording is the one admin action on
     * a session that's worth notifying students about proactively.
     */
    public function attachRecording(Request $request, Cohort $cohort, CohortSession $session): RedirectResponse
    {
        $this->authorize('update', $cohort);

        $validated = $request->validate(['recording_url' => ['required', 'url', 'max:2048']]);

        $session->update([
            'recording_url' => $validated['recording_url'],
            'status' => CohortSessionStatus::Completed,
        ]);

        CohortRecordingAvailable::dispatch($session->fresh());

        return back()->with('status', 'cohort-session-recording-attached');
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request, Cohort $cohort): array
    {
        return $request->validate([
            'course_id' => ['required', Rule::in($cohort->courses()->pluck('courses.id')->all())],
            'week_number' => ['required', 'integer', 'min:1', 'max:6'],
            'title' => ['required', 'string', 'max:255'],
            'scheduled_at' => ['required', 'date'],
            'duration_minutes' => ['required', 'integer', 'min:1'],
            'meeting_url' => ['nullable', 'url', 'max:2048'],
        ]);
    }
}
