<?php

use App\Http\Controllers\Courses\CourseController;
use App\Http\Controllers\Courses\EnrollmentController;
use App\Http\Controllers\Courses\LessonController;
use App\Http\Controllers\Courses\TrackController;
use Illuminate\Support\Facades\Route;

// Course browsing lives inside the member area (x-layouts.app assumes an
// authenticated user for the sidebar/nav). A logged-out marketing view of
// the catalog is a landing-page concern (prompt.md §44), not this one.
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/courses', [CourseController::class, 'index'])->name('courses.index');

    Route::get('/tracks', [TrackController::class, 'index'])->name('tracks.index');
    Route::get('/tracks/{slug}', [TrackController::class, 'show'])->name('tracks.show');

    Route::get('/courses/{slug}', [CourseController::class, 'show'])->name('courses.show');

    Route::post('/courses/{course:slug}/enroll', [EnrollmentController::class, 'store'])
        ->middleware('throttle:submissions')
        ->name('courses.enroll');

    Route::get('/lessons/{lesson:ulid}', [LessonController::class, 'show'])->name('lessons.show');
    Route::post('/lessons/{lesson:ulid}/complete', [LessonController::class, 'complete'])->name('lessons.complete');
});
