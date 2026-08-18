<?php

use App\Http\Controllers\Messaging\ConversationController;
use App\Http\Controllers\Messaging\MessageController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/messages', [ConversationController::class, 'index'])->name('messages.index');
    Route::get('/messages/start/{user:ulid}', [ConversationController::class, 'start'])->name('messages.start');
    Route::get('/messages/{conversation:ulid}', [MessageController::class, 'show'])->name('messages.show');
    Route::post('/messages/{conversation:ulid}', [MessageController::class, 'store'])
        ->middleware('throttle:messaging')
        ->name('messages.store');
});
