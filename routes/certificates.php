<?php

use App\Http\Controllers\CertificateController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/certificates', [CertificateController::class, 'index'])->name('certificates.index');
    Route::get('/certificates/{certificate:ulid}/download', [CertificateController::class, 'download'])->name('certificates.download');
});
