<?php

namespace App\Http\Controllers\Courses;

use App\Domain\Courses\Models\Course;
use App\Domain\Courses\Models\CourseCategory;
use App\Domain\Courses\Services\CourseCatalog;
use App\Domain\Learning\Models\CourseProgress;
use App\Domain\Payments\Models\Payment;
use App\Http\Controllers\Controller;
use App\Support\Enums\EnrollmentStatus;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class CourseController extends Controller
{
    public function __construct(private readonly CourseCatalog $catalog) {}

    public function index(Request $request): View
    {
        $courses = $this->catalog->published(
            $request->string('category')->value() ?: null,
            $request->string('cursor')->value() ?: null,
        );

        $user = $request->user();

        $enrollments = $user->courseEnrollments()->with('course')->latest('enrolled_at')->get();
        $activeEnrollments = $enrollments->where('status', EnrollmentStatus::Active);

        $progressByCourse = CourseProgress::where('user_id', $user->id)
            ->whereIn('course_id', $enrollments->pluck('course_id'))
            ->get()
            ->keyBy('course_id');

        $continueLearning = $progressByCourse
            ->whereNull('completed_at')
            ->sortByDesc('last_accessed_at')
            ->first();

        if ($continueLearning) {
            $continueLearning->loadMissing(['course', 'lastLesson.module']);
        }

        $activeTrack = $activeEnrollments->first()?->course?->track;
        $trackCourses = null;

        if ($activeTrack) {
            $trackCourses = $activeTrack->courses->map(function (Course $trackCourse) use ($progressByCourse, $enrollments) {
                $progress = $progressByCourse->get($trackCourse->id);
                $enrolled = $enrollments->firstWhere('course_id', $trackCourse->id);

                return [
                    'course' => $trackCourse,
                    'status' => match (true) {
                        $progress?->completed_at !== null => 'completed',
                        $enrolled !== null => 'in_progress',
                        default => 'upcoming',
                    },
                    'completed_at' => $progress?->completed_at,
                ];
            });
        }

        return view('courses.index', [
            'courses' => $courses,
            'categories' => CourseCategory::orderBy('order')->get(),
            'continueLearning' => $continueLearning,
            'activeEnrollments' => $activeEnrollments,
            'progressByCourse' => $progressByCourse,
            'activeTrack' => $activeTrack,
            'trackCourses' => $trackCourses,
        ]);
    }

    public function show(string $slug): View
    {
        // bySlug() is deliberately published-only (it's the cached public
        // catalog path — see CourseCatalog). A draft/archived course falls
        // through to this uncached lookup so CoursePolicy::view() — which
        // already allows the course's creator or anyone with
        // manage-courses to preview it — actually gets a chance to run,
        // instead of 404ing before authorization is even checked.
        $course = $this->catalog->bySlug($slug)
            ?? (auth()->check() ? Course::with(['category', 'tags', 'track', 'modules.lessons', 'reviews.user'])->where('slug', $slug)->first() : null);

        abort_unless($course, 404);

        // 404, not the usual authorize()-driven 403: an unpublished course
        // a stranger can't view should look identical to one that doesn't
        // exist at all, rather than confirming via a 403 that the slug is
        // real. Published courses always pass the policy, so this only
        // ever changes behavior for drafts/archived courses.
        abort_unless(Gate::allows('view', $course), 404);

        $progress = auth()->check()
            ? CourseProgress::where(['user_id' => auth()->id(), 'course_id' => $course->id])->first()
            : null;

        $isEnrolled = auth()->check() && $course->isEnrolledBy(auth()->user());

        $subscriptionCoversCourse = auth()->check() && ! $isEnrolled
            && ! $course->excluded_from_subscription
            && auth()->user()->hasActiveSubscription();

        $hasIncompletePrerequisite = auth()->check() && ! $isEnrolled
            && $course->hasIncompletePrerequisiteFor(auth()->user());

        // Surfaced next to the purchase button so a learner who just paid
        // (or whose attempt failed) sees checkout status instead of a bare
        // "Purchase course" button with no memory of what just happened —
        // fulfillment itself only ever happens via the webhook, this is
        // read-only status display (prompt.md §34).
        $recentPayment = (auth()->check() && ! $isEnrolled && ! $course->is_free)
            ? Payment::where('user_id', auth()->id())
                ->where('payable_type', (new Course)->getMorphClass())
                ->where('payable_id', $course->id)
                ->latest()
                ->first()
            : null;

        return view('courses.show', [
            'course' => $course,
            'progress' => $progress,
            'isEnrolled' => $isEnrolled,
            'recentPayment' => $recentPayment,
            'subscriptionCoversCourse' => $subscriptionCoversCourse,
            'hasIncompletePrerequisite' => $hasIncompletePrerequisite,
        ]);
    }
}
