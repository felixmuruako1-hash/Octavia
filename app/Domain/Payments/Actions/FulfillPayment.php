<?php

namespace App\Domain\Payments\Actions;

use App\Domain\Cohorts\Actions\UnlockCohortPaidTier;
use App\Domain\Cohorts\Models\CohortEnrollment;
use App\Domain\Courses\Models\Course;
use App\Domain\Learning\Actions\EnrollUserInCourse;
use App\Domain\Payments\Events\PaymentSucceeded;
use App\Domain\Payments\Models\Payment;
use App\Domain\Payments\Models\Subscription;
use App\Models\User;
use App\Support\Enums\PaymentStatus;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

/**
 * The only place a payment is ever marked successful and its purchase
 * fulfilled. Called from the webhook handler after
 * PaystackClient::verifyTransaction has independently confirmed the
 * charge server-to-server — never from the browser callback redirect
 * (prompt.md §34: "never trust frontend payment success") — or from
 * AdminPaymentController when an administrator manually re-triggers
 * that same re-verification for a payment the webhook never reached
 * (e.g. a misconfigured/undelivered webhook). Either way the charge is
 * still independently re-verified against Paystack; $confirmedBy only
 * records who triggered that manual re-check, it never bypasses it.
 */
class FulfillPayment
{
    public function handle(string $reference, array $verifiedTransaction, ?User $confirmedBy = null): ?Payment
    {
        return DB::transaction(function () use ($reference, $verifiedTransaction, $confirmedBy) {
            $payment = Payment::where('reference', $reference)->lockForUpdate()->first();

            if (! $payment) {
                Log::warning('Paystack webhook for unknown payment reference', ['reference' => $reference]);

                return null;
            }

            // Idempotent: a retried webhook (or an admin manually
            // confirming an already-fulfilled payment) is a no-op, not a
            // double-enrollment.
            if ($payment->status === PaymentStatus::Success) {
                return $payment;
            }

            $success = ($verifiedTransaction['status'] ?? null) === 'success'
                && (int) ($verifiedTransaction['amount'] ?? 0) === $payment->amount_cents;

            $payment->update([
                'status' => $success ? PaymentStatus::Success : PaymentStatus::Failed,
                'gateway_response' => $verifiedTransaction,
                'paid_at' => $success ? now() : null,
                'confirmed_by' => $success && $confirmedBy ? $confirmedBy->id : $payment->confirmed_by,
                'manually_confirmed_at' => $success && $confirmedBy ? now() : $payment->manually_confirmed_at,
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
        } elseif ($payable instanceof CohortEnrollment) {
            app(UnlockCohortPaidTier::class)->handle($payable);
        }

        // Mentorship purchases plug in here the same way, if introduced.
    }
}
