<?php

use App\Http\Controllers\Payments\CoursePurchaseController;
use App\Http\Controllers\Payments\PaystackWebhookController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'verified'])->group(function () {
    Route::post('/courses/{course:slug}/purchase', [CoursePurchaseController::class, 'store'])->name('payments.purchase');
});

// No auth — Paystack redirects the learner's browser here after checkout.
// Purely informational: fulfillment only ever happens via the webhook.
Route::get('/payments/callback', [CoursePurchaseController::class, 'callback'])->name('payments.callback');

// No auth, no CSRF (see bootstrap/app.php) — authenticated by the
// x-paystack-signature HMAC instead, which is how Paystack itself proves
// the request is genuine.
Route::post('/payments/paystack/webhook', PaystackWebhookController::class)->name('payments.webhook');
