<?php

namespace App\Http\Controllers\Payments;

use App\Domain\Payments\Actions\DeactivateSubscriptionFromPaystack;
use App\Domain\Payments\Actions\FulfillPayment;
use App\Domain\Payments\Actions\MarkSubscriptionPastDue;
use App\Domain\Payments\Actions\RecordSubscriptionRenewal;
use App\Domain\Payments\Actions\SyncSubscriptionFromPaystack;
use App\Domain\Payments\Models\Payment;
use App\Domain\Payments\Services\PaystackClient;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class PaystackWebhookController extends Controller
{
    public function __invoke(
        Request $request,
        PaystackClient $paystack,
        FulfillPayment $fulfillPayment,
        SyncSubscriptionFromPaystack $syncSubscription,
        RecordSubscriptionRenewal $recordRenewal,
        MarkSubscriptionPastDue $markPastDue,
        DeactivateSubscriptionFromPaystack $deactivateSubscription,
    ): JsonResponse {
        $valid = $paystack->verifyWebhookSignature(
            $request->getContent(),
            $request->header('x-paystack-signature')
        );

        abort_unless($valid, 401, 'Invalid webhook signature.');

        $payload = $request->json()->all();
        $event = $payload['event'] ?? null;
        $data = $payload['data'] ?? [];

        // subscription.create can arrive before or after the charge.success
        // for the same first payment — both sides are idempotent, so
        // processing order between them doesn't matter.
        switch ($event) {
            case 'charge.success':
                return $this->handleChargeSuccess($data, $paystack, $fulfillPayment, $recordRenewal);
            case 'subscription.create':
                $syncSubscription->handle($data);
                break;
            case 'invoice.payment_failed':
                $markPastDue->handle($data);
                break;
            case 'subscription.disable':
                $deactivateSubscription->handle($data);
                break;
            default:
                return response()->json(['status' => 'ignored']);
        }

        return response()->json(['status' => 'ok']);
    }

    private function handleChargeSuccess(array $data, PaystackClient $paystack, FulfillPayment $fulfillPayment, RecordSubscriptionRenewal $recordRenewal): JsonResponse
    {
        $reference = $data['reference'] ?? null;

        if (! $reference) {
            return response()->json(['status' => 'ignored']);
        }

        // A charge we initiated ourselves (course purchase, or the first
        // charge of a new subscription) always has a Payment row waiting
        // under this reference. A charge Paystack triggered on its own —
        // an auto-billed subscription renewal — never does; that's the
        // signal to route it to the renewal path instead of re-verifying
        // a transaction we have no local record of.
        if (! Payment::where('reference', $reference)->exists()) {
            if (! empty($data['plan'])) {
                $recordRenewal->handle($data);
            }

            return response()->json(['status' => 'ok']);
        }

        try {
            // Re-verify server-to-server rather than trusting the webhook
            // body's own `status` field — the signature only proves the
            // request came from Paystack, not that the transaction is
            // genuinely successful (prompt.md §34).
            $verified = $paystack->verifyTransaction($reference);
        } catch (\Throwable $e) {
            Log::error('Paystack transaction verification failed', ['reference' => $reference, 'error' => $e->getMessage()]);

            return response()->json(['status' => 'verification_failed'], 502);
        }

        $fulfillPayment->handle($reference, $verified);

        return response()->json(['status' => 'ok']);
    }
}
