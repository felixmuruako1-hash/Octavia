<?php

use App\Http\Controllers\Mentorship\MentorSessionController;
use App\Http\Controllers\Mentorship\MentorshipController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/mentorship', [MentorshipController::class, 'index'])->name('mentorship.index');
    Route::post('/mentorship/{mentor}/request', [MentorshipController::class, 'requestMentor'])->name('mentorship.request');

    Route::get('/mentorship/sessions', [MentorSessionController::class, 'index'])->name('mentorship.sessions.index');
    Route::post('/mentorship/{mentor}/sessions', [MentorSessionController::class, 'store'])->name('mentorship.sessions.store');
    Route::put('/mentorship/sessions/{session:ulid}', [MentorSessionController::class, 'update'])->name('mentorship.sessions.update');
});
