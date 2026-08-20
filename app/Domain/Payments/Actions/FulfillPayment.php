<?php

namespace App\Domain\Payments\Actions;

use App\Domain\Courses\Models\Course;
use App\Domain\Learning\Actions\EnrollUserInCourse;
use App\Domain\Payments\Events\PaymentSucceeded;
use App\Domain\Payments\Models\Payment;
use App\Domain\Payments\Models\Subscription;
use App\Support\Enums\PaymentStatus;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

/**
 * The only place a payment is ever marked successful and its purchase
 * fulfilled. Called exclusively from the webhook handler after
 * PaystackClient::verifyTransaction has independently confirmed the
 * charge server-to-server — never from the browser callback redirect
 * (prompt.md §34: "never trust frontend payment success").
 */
class FulfillPayment
{
    public function handle(string $reference, array $verifiedTransaction): ?Payment
    {
        return DB::transaction(function () use ($reference, $verifiedTransaction) {
            $payment = Payment::where('reference', $reference)->lockForUpdate()->first();

            if (! $payment) {
                Log::warning('Paystack webhook for unknown payment reference', ['reference' => $reference]);

                return null;
            }

            // Idempotent: a retried webhook for an already-fulfilled
            // payment is a no-op, not a double-enrollment.
            if ($payment->status === PaymentStatus::Success) {
                return $payment;
            }

            $success = ($verifiedTransaction['status'] ?? null) === 'success'
                && (int) ($verifiedTransaction['amount'] ?? 0) === $payment->amount_cents;

            $payment->update([
                'status' => $success ? PaymentStatus::Success : PaymentStatus::Failed,
                'gateway_response' => $verifiedTransaction,
                'paid_at' => $success ? now() : null,
            ]);

            if ($success) {
                $this->fulfill($payment);
                PaymentSucceeded::dispatch($payment->fresh());
            }

            return $payment;
        });
    }

    private function fulfill(Payment $payment): void
    {
        $payable = $payment->payable;

        if ($payable instanceof Course) {
            app(EnrollUserInCourse::class)->handle($payment->user, $payable);
        } elseif ($payable instanceof Subscription) {
            app(ActivateSubscription::class)->handle($payable);
        }

        // Mentorship/cohort purchases plug in here as those payable types
        // are introduced — same reference-based idempotency guard covers
        // them without changes to the webhook handler.
    }
}
