<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HealthController;
use App\Http\Controllers\MediaController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/health', [HealthController::class, 'health'])->name('health');
Route::get('/ready', [HealthController::class, 'ready'])->name('ready');

Route::get('/media/{media}', [MediaController::class, 'show'])
    ->middleware('signed')
    ->name('media.show');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::post('/profile/avatar', [ProfileController::class, 'updateAvatar'])->name('profile.avatar.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Each domain phase owns its own route file, required here to keep this
// index thin and to avoid one file growing to hundreds of routes.
require __DIR__.'/courses.php';
require __DIR__.'/assessments.php';
require __DIR__.'/assignments.php';
require __DIR__.'/coding.php';
require __DIR__.'/mentorship.php';
require __DIR__.'/messaging.php';
require __DIR__.'/notifications.php';
require __DIR__.'/community.php';
require __DIR__.'/payments.php';
require __DIR__.'/certificates.php';
require __DIR__.'/partners.php';
require __DIR__.'/cohorts.php';
require __DIR__.'/admin.php';
