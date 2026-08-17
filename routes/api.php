<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
| Versioned per prompt.md §26 (/api/v1/...) even though Octavia is a
| monolith — this is the seam a future mobile client or third-party
| integration attaches to without touching the web/Livewire surface.
*/
Route::prefix('v1')->name('api.v1.')->group(function () {
    Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
        return $request->user();
    })->name('user');
});
