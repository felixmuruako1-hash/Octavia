<?php

namespace App\Http\Controllers\Admin;

use App\Domain\Cohorts\Actions\FlagCohortReferralEligibility;
use App\Domain\Cohorts\Models\CohortEnrollment;
use App\Domain\Payments\Actions\FulfillPayment;
use App\Domain\Payments\Models\Payment;
use App\Domain\Payments\Services\PaystackClient;
use App\Http\Controllers\Controller;
use App\Support\Enums\PaymentStatus;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Throwable;

class AdminCohortEnrollmentController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('manageEnrollments', CohortEnrollment::class);

        $enrollments = CohortEnrollment::with(['user', 'cohort', 'course'])
            ->when($request->string('status')->value(), fn ($q, $status) => $q->where('status', $status))
            ->when($request->string('cohort')->value(), fn ($q, $slug) => $q->whereHas('cohort', fn ($c) => $c->where('slug', $slug)))
            ->orderByDesc('created_at')
            ->paginate(25)
            ->withQueryString();

        return view('admin.cohort-enrollments.index', ['enrollments' => $enrollments]);
    }

    /**
     * Mirrors AdminPaymentController::confirm exactly — re-verifies against
     * Paystack itself rather than taking the admin's word for it, and
     * routes through the same FulfillPayment that the webhook uses, so
     * cohort payments keep the one invariant that only FulfillPayment ever
     * marks a payment (and therefore an enrollment) as paid.
     */
    public function confirmPayment(Request $request, CohortEnrollment $cohortEnrollment, PaystackClient $paystack, FulfillPayment $fulfillPayment): RedirectResponse
    {
        $this->authorize('manageEnrollments', CohortEnrollment::class);

        $payment = Payment::where('payable_type', CohortEnrollment::class)
            ->where('payable_id', $cohortEnrollment->id)
            ->where('status', '!=', PaymentStatus::Success)
            ->latest()
            ->first();

        if (! $payment) {
            return back()->withErrors(['confirm' => 'No pending payment found for this enrollment.']);
        }

        try {
            $verified = $paystack->verifyTransaction($payment->reference);
        } catch (Throwable $e) {
            Log::error('Admin-triggered Paystack verification failed', ['reference' => $payment->reference, 'error' => $e->getMessage()]);

            return back()->withErrors(['confirm' => 'Could not reach Paystack to verify this transaction. Try again shortly.']);
        }

        $fulfillPayment->handle($payment->reference, $verified, $request->user());

        if ($payment->fresh()->status !== PaymentStatus::Success) {
            return back()->withErrors(['confirm' => 'Paystack does not report this transaction as successful — nothing was fulfilled.']);
        }

        return back()->with('status', 'cohort-payment-confirmed');
    }

    public function updateReferralStatus(Request $request, CohortEnrollment $cohortEnrollment, FlagCohortReferralEligibility $action): RedirectResponse
    {
        $this->authorize('manageEnrollments', CohortEnrollment::class);

        $validated = $request->validate([
            'referral_eligible' => ['required', 'boolean'],
            'referral_note' => ['nullable', 'string', 'max:2000'],
        ]);

        $action->handle($cohortEnrollment, $validated['referral_eligible'], $validated['referral_note'] ?? null, $request->user());

        return back()->with('status', 'cohort-referral-updated');
    }
}
