<?php

namespace App\Http\Controllers\Mentorship;

use App\Domain\Mentorship\Actions\CompleteMentorSession;
use App\Domain\Mentorship\Actions\ScheduleMentorSession;
use App\Domain\Mentorship\Models\MentorSession;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Support\Enums\MentorSessionStatus;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class MentorSessionController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $sessions = ($user->hasRole('mentor') ? $user->mentorSessionsAsMentor() : $user->mentorSessionsAsLearner())
            ->with(['mentor', 'learner'])
            ->orderBy('scheduled_at')
            ->cursorPaginate(15);

        return view('mentorship.sessions.index', ['sessions' => $sessions]);
    }

    public function store(Request $request, User $mentor, ScheduleMentorSession $scheduleMentorSession): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['nullable', 'string', 'max:255'],
            'scheduled_at' => ['required', 'date', 'after:now'],
            'duration_minutes' => ['required', 'integer', 'min:15', 'max:180'],
            'meeting_url' => ['nullable', 'url'],
        ]);

        $scheduleMentorSession->handle(
            $mentor,
            $request->user(),
            Carbon::parse($validated['scheduled_at']),
            $validated['duration_minutes'],
            $validated['title'] ?? null,
            $validated['meeting_url'] ?? null,
        );

        return redirect()->route('mentorship.sessions.index')->with('status', 'session-scheduled');
    }

    public function update(Request $request, MentorSession $session, CompleteMentorSession $completeMentorSession): RedirectResponse
    {
        abort_unless($request->user()->id === $session->mentor_id, 403);

        $validated = $request->validate([
            'status' => ['required', 'in:completed,cancelled,no_show'],
            'notes' => ['nullable', 'string', 'max:5000'],
        ]);

        $completeMentorSession->handle($session, MentorSessionStatus::from($validated['status']), $validated['notes'] ?? null);

        return redirect()->route('mentorship.sessions.index')->with('status', 'session-updated');
    }
}
