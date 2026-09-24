<?php

use App\Http\Controllers\Cohorts\CohortController;
use App\Http\Controllers\Cohorts\CohortDashboardController;
use App\Http\Controllers\Cohorts\CohortSignupController;
use App\Http\Controllers\Payments\CohortPurchaseController;
use Illuminate\Support\Facades\Route;

// Public — no auth, mirrors partners.php exactly.
Route::get('/cohorts/{cohort:slug}', [CohortController::class, 'show'])->name('cohorts.show');
Route::get('/cohorts/{cohort:slug}/signup', [CohortSignupController::class, 'create'])->name('cohorts.signup.create');
Route::post('/cohorts/{cohort:slug}/signup', [CohortSignupController::class, 'store'])
    ->middleware('throttle:cohort-signups')
    ->name('cohorts.signup.store');

// `verified`, matching every route in routes/courses.php: lessons.show and
// lessons.complete already require it, so a dashboard reachable without it
// would just show links that bounce straight back to the verify-email
// screen anyway. Fortify's verification-notice page (with its resend
// button) is the same first step every other learner already goes through.
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/cohorts/{cohort:slug}/dashboard', [CohortDashboardController::class, 'show'])->name('cohorts.dashboard');
    Route::post('/cohort-enrollments/{cohortEnrollment:ulid}/purchase', [CohortPurchaseController::class, 'store'])->name('cohorts.purchase');
});
