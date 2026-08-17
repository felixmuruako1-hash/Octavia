<?php

use App\Http\Controllers\Assessments\QuizController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/quizzes/{quiz:ulid}', [QuizController::class, 'show'])->name('quizzes.show');
    Route::post('/quizzes/{quiz:ulid}/submit', [QuizController::class, 'submit'])
        ->middleware('throttle:submissions')
        ->name('quizzes.submit');
});
