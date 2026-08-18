<?php

use App\Http\Controllers\Admin\AdminAnalyticsController;
use App\Http\Controllers\Admin\AdminCourseController;
use App\Http\Controllers\Admin\AdminMentorshipController;
use App\Http\Controllers\Admin\AdminPaymentController;
use App\Http\Controllers\Admin\AdminUserController;
use Illuminate\Support\Facades\Route;

// Policies (never the frontend) are still the real authorization boundary
// underneath this — the role check here just keeps non-admins from ever
// reaching the admin UI at all (prompt.md §19).
Route::middleware(['auth', 'verified', 'role:administrator'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
    Route::get('/users/{user:ulid}', [AdminUserController::class, 'show'])->name('users.show');
    Route::put('/users/{user:ulid}/status', [AdminUserController::class, 'updateStatus'])->name('users.status');

    Route::get('/courses', [AdminCourseController::class, 'index'])->name('courses.index');
    Route::put('/courses/{course:slug}/status', [AdminCourseController::class, 'updateStatus'])->name('courses.status');

    Route::get('/mentorship', [AdminMentorshipController::class, 'index'])->name('mentorship.index');

    Route::get('/payments', [AdminPaymentController::class, 'index'])->name('payments.index');

    Route::get('/analytics', [AdminAnalyticsController::class, 'index'])->name('analytics.index');
});
