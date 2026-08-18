<?php

use App\Http\Controllers\Community\CommunityPostController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/community', [CommunityPostController::class, 'index'])->name('community.index');
    Route::post('/community', [CommunityPostController::class, 'store'])
        ->middleware('throttle:community-posting')
        ->name('community.store');
    Route::get('/community/{post:slug}', [CommunityPostController::class, 'show'])->name('community.show');
    Route::post('/community/{post:slug}/comments', [CommunityPostController::class, 'comment'])
        ->middleware('throttle:community-posting')
        ->name('community.comments.store');
    Route::post('/community/{post:slug}/react', [CommunityPostController::class, 'react'])->name('community.react');
    Route::post('/community/{post:slug}/bookmark', [CommunityPostController::class, 'bookmark'])->name('community.bookmark');
});
