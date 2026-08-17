<?php

namespace App\Http\Controllers\Assignments;

use App\Domain\Assignments\Actions\SubmitAssignment;
use App\Domain\Assignments\Models\Assignment;
use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use RuntimeException;

class AssignmentController extends Controller
{
    public function show(Request $request, Assignment $assignment): View
    {
        abort_unless($assignment->course->isEnrolledBy($request->user()), 403);

        $submissions = $assignment->submissions()
            ->where('user_id', $request->user()->id)
            ->orderByDesc('attempt_number')
            ->get();

        return view('assignments.show', [
            'assignment' => $assignment,
            'submissions' => $submissions,
            'latest' => $submissions->first(),
        ]);
    }

    public function submit(Request $request, Assignment $assignment, SubmitAssignment $submitAssignment): RedirectResponse
    {
        abort_unless($assignment->course->isEnrolledBy($request->user()), 403);

        $validated = $request->validate([
            'content_text' => ['nullable', 'string', 'max:20000'],
            'github_url' => ['nullable', 'url', 'max:255'],
            'live_url' => ['nullable', 'url', 'max:255'],
        ]);

        abort_if(collect($validated)->filter()->isEmpty(), 422, 'Provide at least one submission field.');

        try {
            $submitAssignment->handle($request->user(), $assignment, $validated);
        } catch (RuntimeException $exception) {
            return back()->withErrors(['submission' => $exception->getMessage()]);
        }

        return redirect()->route('assignments.show', $assignment)->with('status', 'submitted');
    }
}
