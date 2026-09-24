<?php

use App\Http\Controllers\Admin\AdminAnalyticsController;
use App\Http\Controllers\Admin\AdminCohortController;
use App\Http\Controllers\Admin\AdminCohortEnrollmentController;
use App\Http\Controllers\Admin\AdminCohortSessionController;
use App\Http\Controllers\Admin\AdminCourseCategoryController;
use App\Http\Controllers\Admin\AdminCourseController;
use App\Http\Controllers\Admin\AdminCourseImportController;
use App\Http\Controllers\Admin\AdminLessonController;
use App\Http\Controllers\Admin\AdminMentorshipController;
use App\Http\Controllers\Admin\AdminPaymentController;
use App\Http\Controllers\Admin\AdminSubscriptionPlanController;
use App\Http\Controllers\Admin\AdminTrackController;
use App\Http\Controllers\Admin\AdminUserController;
use Illuminate\Support\Facades\Route;

// Policies (never the frontend) are still the real authorization boundary
// underneath this — the role check here just keeps non-admins from ever
// reaching the admin UI at all (prompt.md §19).
Route::middleware(['auth', 'verified', 'role:administrator'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
    Route::get('/users/create', [AdminUserController::class, 'create'])->name('users.create');
    Route::post('/users', [AdminUserController::class, 'store'])->name('users.store');
    Route::get('/users/{user:ulid}', [AdminUserController::class, 'show'])->name('users.show');
    Route::put('/users/{user:ulid}/status', [AdminUserController::class, 'updateStatus'])->name('users.status');

    Route::get('/courses', [AdminCourseController::class, 'index'])->name('courses.index');
    Route::get('/courses/create', [AdminCourseController::class, 'create'])->name('courses.create');
    Route::post('/courses', [AdminCourseController::class, 'store'])->name('courses.store');
    Route::get('/courses/import', [AdminCourseImportController::class, 'create'])->name('courses.import.create');
    Route::post('/courses/import', [AdminCourseImportController::class, 'store'])->name('courses.import.store');
    Route::get('/courses/{course:slug}/edit', [AdminCourseController::class, 'edit'])->name('courses.edit');
    Route::put('/courses/{course:slug}', [AdminCourseController::class, 'update'])->name('courses.update');
    Route::put('/courses/{course:slug}/status', [AdminCourseController::class, 'updateStatus'])->name('courses.status');
    Route::get('/courses/{course:slug}/builder', [AdminCourseController::class, 'builder'])->name('courses.builder');

    Route::prefix('courses/{course:slug}/lessons/{lesson:ulid}')->name('lessons.')->group(function () {
        Route::get('/edit', [AdminLessonController::class, 'edit'])->name('edit');
        Route::get('/preview', [AdminLessonController::class, 'preview'])->name('preview');
        Route::put('/', [AdminLessonController::class, 'update'])->name('update');
        Route::post('/content-image', [AdminLessonController::class, 'uploadContentImage'])->name('content-image');
        Route::post('/content-blocks', [AdminLessonController::class, 'addContentBlock'])->name('content-blocks.add');
        Route::put('/content-blocks/{block}', [AdminLessonController::class, 'updateContentBlock'])->name('content-blocks.update');
        Route::delete('/content-blocks/{block}', [AdminLessonController::class, 'removeContentBlock'])->name('content-blocks.remove');
        Route::post('/content-order', [AdminLessonController::class, 'moveContentItem'])->name('content-order.move');
        Route::post('/video', [AdminLessonController::class, 'attachVideo'])->name('video.attach');
        Route::delete('/video', [AdminLessonController::class, 'removeVideo'])->name('video.remove');
        Route::post('/resources', [AdminLessonController::class, 'addResource'])->name('resources.add');
        Route::delete('/resources/{resource}', [AdminLessonController::class, 'removeResource'])->name('resources.remove');
        Route::post('/attachments', [AdminLessonController::class, 'addAttachment'])->name('attachments.add');
        Route::delete('/attachments/{attachment}', [AdminLessonController::class, 'removeAttachment'])->name('attachments.remove');
    });

    Route::get('/mentorship', [AdminMentorshipController::class, 'index'])->name('mentorship.index');

    Route::get('/payments', [AdminPaymentController::class, 'index'])->name('payments.index');
    Route::post('/payments/{payment:ulid}/confirm', [AdminPaymentController::class, 'confirm'])->name('payments.confirm');

    Route::get('/subscription-plans', [AdminSubscriptionPlanController::class, 'index'])->name('subscription-plans.index');
    Route::get('/subscription-plans/{plan:interval}/edit', [AdminSubscriptionPlanController::class, 'edit'])->name('subscription-plans.edit');
    Route::put('/subscription-plans/{plan:interval}', [AdminSubscriptionPlanController::class, 'update'])->name('subscription-plans.update');
    Route::post('/subscription-plans/{plan:interval}/sync', [AdminSubscriptionPlanController::class, 'sync'])->name('subscription-plans.sync');

    Route::get('/analytics', [AdminAnalyticsController::class, 'index'])->name('analytics.index');

    Route::get('/cohorts', [AdminCohortController::class, 'index'])->name('cohorts.index');
    Route::get('/cohorts/create', [AdminCohortController::class, 'create'])->name('cohorts.create');
    Route::post('/cohorts', [AdminCohortController::class, 'store'])->name('cohorts.store');
    Route::get('/cohorts/{cohort:slug}/edit', [AdminCohortController::class, 'edit'])->name('cohorts.edit');
    Route::put('/cohorts/{cohort:slug}', [AdminCohortController::class, 'update'])->name('cohorts.update');
    Route::put('/cohorts/{cohort:slug}/status', [AdminCohortController::class, 'updateStatus'])->name('cohorts.status');
    Route::post('/cohorts/{cohort:slug}/courses', [AdminCohortController::class, 'attachCourse'])->name('cohorts.courses.attach');
    Route::delete('/cohorts/{cohort:slug}/courses/{course:slug}', [AdminCohortController::class, 'detachCourse'])->name('cohorts.courses.detach');

    Route::prefix('cohorts/{cohort:slug}/sessions')->name('cohort-sessions.')->group(function () {
        Route::get('/', [AdminCohortSessionController::class, 'index'])->name('index');
        Route::get('/create', [AdminCohortSessionController::class, 'create'])->name('create');
        Route::post('/', [AdminCohortSessionController::class, 'store'])->name('store');
        Route::get('/{session:ulid}/edit', [AdminCohortSessionController::class, 'edit'])->name('edit');
        Route::put('/{session:ulid}', [AdminCohortSessionController::class, 'update'])->name('update');
        Route::post('/{session:ulid}/recording', [AdminCohortSessionController::class, 'attachRecording'])->name('recording.attach');
    });

    Route::get('/cohort-enrollments', [AdminCohortEnrollmentController::class, 'index'])->name('cohort-enrollments.index');
    Route::post('/cohort-enrollments/{cohortEnrollment:ulid}/confirm-payment', [AdminCohortEnrollmentController::class, 'confirmPayment'])->name('cohort-enrollments.confirm-payment');
    Route::put('/cohort-enrollments/{cohortEnrollment:ulid}/referral', [AdminCohortEnrollmentController::class, 'updateReferralStatus'])->name('cohort-enrollments.referral');
});

// Track and category authoring is delegated to instructors alongside
// administrators (both already hold manage-tracks/manage-categories per
// RolesAndPermissionsSeeder) — kept as its own group rather than widening
// the role:administrator group above, so instructors don't gain reach into
// Users/Payments/Mentorship/Analytics as a side effect.
Route::middleware(['auth', 'verified', 'role:administrator|instructor'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/tracks', [AdminTrackController::class, 'index'])->name('tracks.index');
    Route::get('/tracks/create', [AdminTrackController::class, 'create'])->name('tracks.create');
    Route::post('/tracks', [AdminTrackController::class, 'store'])->name('tracks.store');
    Route::get('/tracks/{track:slug}/edit', [AdminTrackController::class, 'edit'])->name('tracks.edit');
    Route::put('/tracks/{track:slug}', [AdminTrackController::class, 'update'])->name('tracks.update');
    Route::put('/tracks/{track:slug}/status', [AdminTrackController::class, 'updateStatus'])->name('tracks.status');
    Route::delete('/tracks/{track:slug}', [AdminTrackController::class, 'destroy'])->name('tracks.destroy');

    Route::get('/categories', [AdminCourseCategoryController::class, 'index'])->name('categories.index');
    Route::get('/categories/create', [AdminCourseCategoryController::class, 'create'])->name('categories.create');
    Route::post('/categories', [AdminCourseCategoryController::class, 'store'])->name('categories.store');
    Route::get('/categories/{category:slug}/edit', [AdminCourseCategoryController::class, 'edit'])->name('categories.edit');
    Route::put('/categories/{category:slug}', [AdminCourseCategoryController::class, 'update'])->name('categories.update');
    Route::delete('/categories/{category:slug}', [AdminCourseCategoryController::class, 'destroy'])->name('categories.destroy');
});
