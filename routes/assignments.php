<?php

use App\Http\Controllers\Assignments\AssignmentController;
use App\Http\Controllers\Assignments\SubmissionReviewController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/assignments/{assignment:ulid}', [AssignmentController::class, 'show'])->name('assignments.show');
    Route::post('/assignments/{assignment:ulid}/submit', [AssignmentController::class, 'submit'])
        ->middleware('throttle:submissions')
        ->name('assignments.submit');

    Route::get('/review-queue', [SubmissionReviewController::class, 'index'])->name('assignments.review-queue');
    Route::put('/submissions/{submission:ulid}/review', [SubmissionReviewController::class, 'update'])->name('submissions.review');
});
