<?php

namespace App\Http\Controllers\Admin;

use App\Domain\Payments\Actions\FulfillPayment;
use App\Domain\Payments\Models\Payment;
use App\Domain\Payments\Services\PaystackClient;
use App\Http\Controllers\Controller;
use App\Support\Enums\PaymentStatus;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class AdminPaymentController extends Controller
{
    public function index(Request $request): View
    {
        $payments = Payment::with(['user', 'payable', 'confirmedBy'])
            ->when($request->string('status')->value(), fn ($q, $status) => $q->where('status', $status))
            ->orderByDesc('created_at')
            ->cursorPaginate(25);

        return view('admin.payments.index', ['payments' => $payments]);
    }

    /**
     * Manually re-triggers the same server-to-server Paystack
     * verification the webhook would have done, for a payment stuck
     * `pending` because the webhook never arrived (e.g. a misconfigured
     * webhook URL). Never trusts the admin's say-so alone — it still
     * only fulfills if Paystack itself reports the charge successful.
     */
    public function confirm(Request $request, Payment $payment, PaystackClient $paystack, FulfillPayment $fulfillPayment): RedirectResponse
    {
        if ($payment->status === PaymentStatus::Success) {
            return back()->with('status', 'payment-already-confirmed');
        }

        try {
            $verified = $paystack->verifyTransaction($payment->reference);
        } catch (\Throwable $e) {
            Log::error('Admin-triggered Paystack verification failed', ['reference' => $payment->reference, 'error' => $e->getMessage()]);

            return back()->withErrors(['confirm' => 'Could not reach Paystack to verify this transaction. Try again shortly.']);
        }

        $fulfillPayment->handle($payment->reference, $verified, $request->user());

        if ($payment->fresh()->status !== PaymentStatus::Success) {
            return back()->withErrors(['confirm' => 'Paystack does not report this transaction as successful — nothing was fulfilled.']);
        }

        return back()->with('status', 'payment-confirmed');
    }
}
