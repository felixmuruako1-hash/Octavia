<?php

namespace App\Http\Controllers\Coding;

use App\Domain\Coding\Actions\SubmitCodeExercise;
use App\Domain\Coding\Models\CodeExercise;
use App\Domain\Coding\Models\CodeSubmission;
use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CodingController extends Controller
{
    public function index(Request $request): View
    {
        $exercises = CodeExercise::whereHas(
            'course.enrollments',
            fn ($query) => $query->where('user_id', $request->user()->id)
        )->with('course')->paginate(12);

        return view('coding.index', ['exercises' => $exercises]);
    }

    public function show(Request $request, CodeExercise $exercise): View
    {
        abort_unless($exercise->course->isEnrolledBy($request->user()), 403);

        $lastSubmission = CodeSubmission::where(['code_exercise_id' => $exercise->id, 'user_id' => $request->user()->id])
            ->latest()
            ->first();

        return view('coding.show', ['exercise' => $exercise, 'lastSubmission' => $lastSubmission]);
    }

    public function submit(Request $request, CodeExercise $exercise, SubmitCodeExercise $submitCodeExercise): JsonResponse
    {
        abort_unless($exercise->course->isEnrolledBy($request->user()), 403);

        $validated = $request->validate(['code' => ['required', 'string', 'max:50000']]);

        $submission = $submitCodeExercise->handle($request->user(), $exercise, $validated['code']);

        return response()->json(['ulid' => $submission->ulid, 'status' => $submission->status]);
    }

    public function status(Request $request, CodeSubmission $submission): JsonResponse
    {
        abort_unless($submission->user_id === $request->user()->id, 403);

        return response()->json([
            'status' => $submission->status,
            'passed' => $submission->passed,
            'runtime_ms' => $submission->runtime_ms,
            'result' => $submission->result,
            'error' => $submission->error,
        ]);
    }
}
