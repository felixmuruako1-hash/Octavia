<?php

use App\Http\Controllers\Coding\CodingController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/coding', [CodingController::class, 'index'])->name('coding.index');
    Route::get('/coding/{exercise:ulid}', [CodingController::class, 'show'])->name('coding.show');
    Route::post('/coding/{exercise:ulid}/submit', [CodingController::class, 'submit'])
        ->middleware('throttle:submissions')
        ->name('coding.submit');
    Route::get('/coding/submissions/{submission:ulid}/status', [CodingController::class, 'status'])->name('coding.status');
});
