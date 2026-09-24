<?php

namespace App\Http\Controllers;

use App\Domain\Assignments\Models\AssignmentSubmission;
use App\Models\User;
use App\Support\Enums\EnrollmentStatus;
use App\Support\Enums\MentorSessionStatus;
use App\Support\Enums\SubmissionStatus;
use App\Support\Enums\UserRole;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Fortify's `home` redirect target. Routes each authenticated user to
     * the dashboard shell built for their primary role — a learner never
     * sees the admin console and vice versa (prompt.md §44/§19).
     */
    public function __invoke(Request $request): View
    {
        $user = $request->user();

        return match (true) {
            $user->hasRole(UserRole::Administrator->value) => view('dashboard.admin'),
            $user->hasRole(UserRole::Mentor->value) => $this->mentorDashboard($user),
            default => $this->studentDashboard($user),
        };
    }

    private function mentorDashboard(User $user): View
    {
        $mentees = $user->mentees()->wherePivot('status', 'active')->get();

        $upcomingSessions = $user->mentorSessionsAsMentor()
            ->with('learner')
            ->where('status', MentorSessionStatus::Scheduled)
            ->where('scheduled_at', '>=', now())
            ->orderBy('scheduled_at')
            ->take(5)
            ->get();

        $pendingSubmissionsQuery = AssignmentSubmission::whereIn('user_id', $mentees->pluck('id'))
            ->where('status', SubmissionStatus::Submitted);

        $pendingSubmissions = (clone $pendingSubmissionsQuery)
            ->with(['assignment', 'user'])
            ->orderBy('submitted_at')
            ->take(8)
            ->get();

        $menteeProgress = $mentees->map(function (User $mentee) {
            return $mentee->courseProgress()->with('course')->orderByDesc('last_accessed_at')->first();
        })->filter();

        return view('dashboard.mentor', [
            'mentees' => $mentees,
            'upcomingSessions' => $upcomingSessions,
            'pendingSubmissions' => $pendingSubmissions,
            'pendingReviewCount' => (clone $pendingSubmissionsQuery)->count(),
            'menteeProgress' => $menteeProgress,
            'mentorProfile' => $user->mentorProfile,
        ]);
    }

    private function studentDashboard(User $user): View
    {
        $continueLearning = $user->courseProgress()
            ->with(['course', 'lastLesson'])
            ->whereNull('completed_at')
            ->orderByDesc('last_accessed_at')
            ->first();

        $enrollments = $user->courseEnrollments()->with('course')->latest('enrolled_at')->get();

        $pendingPayments = $user->payments()->where('status', 'pending')->latest()->get();

        $mentor = $user->mentors()->with('mentorProfile')->first();

        $cohortEnrollment = $user->cohortEnrollments()->with(['cohort', 'course'])->latest('created_at')->first();

        $weekStart = now()->startOfWeek();
        $lessonsThisWeek = $user->lessonProgress()
            ->whereNotNull('completed_at')
            ->where('completed_at', '>=', $weekStart)
            ->get()
            ->groupBy(fn ($progress) => $progress->completed_at->format('N'))
            ->map->count();

        return view('dashboard.student', [
            'continueLearning' => $continueLearning,
            'enrollments' => $enrollments,
            'completedCount' => $enrollments->where('status', EnrollmentStatus::Completed)->count(),
            'pendingPayments' => $pendingPayments,
            'mentor' => $mentor,
            'cohortEnrollment' => $cohortEnrollment,
            'certificatesCount' => $user->certificates()->count(),
            'lessonsThisWeek' => $lessonsThisWeek,
        ]);
    }
}
