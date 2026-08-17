<?php

namespace App\Http\Controllers\Assignments;

use App\Domain\Assignments\Actions\ReviewAssignmentSubmission;
use App\Domain\Assignments\Models\AssignmentSubmission;
use App\Http\Controllers\Controller;
use App\Support\Enums\SubmissionStatus;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class SubmissionReviewController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', AssignmentSubmission::class);

        $submissions = AssignmentSubmission::with(['assignment', 'user'])
            ->where('status', SubmissionStatus::Submitted)
            ->orderBy('submitted_at')
            ->cursorPaginate(20);

        return view('assignments.review-queue', ['submissions' => $submissions]);
    }

    public function update(Request $request, AssignmentSubmission $submission, ReviewAssignmentSubmission $reviewAssignmentSubmission): RedirectResponse
    {
        $this->authorize('review', $submission);

        $validated = $request->validate([
            'status' => ['required', 'in:reviewed,resubmission_required,approved'],
            'score' => ['nullable', 'integer', 'min:0', 'max:'.$submission->assignment->max_score],
            'feedback' => ['nullable', 'string', 'max:10000'],
        ]);

        $reviewAssignmentSubmission->handle(
            $request->user(),
            $submission,
            SubmissionStatus::from($validated['status']),
            $validated['score'] ?? null,
            $validated['feedback'] ?? null,
        );

        return redirect()->route('assignments.review-queue')->with('status', 'review-saved');
    }
}
