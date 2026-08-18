<?php

namespace App\Http\Controllers\Payments;

use App\Domain\Payments\Actions\FulfillPayment;
use App\Domain\Payments\Services\PaystackClient;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class PaystackWebhookController extends Controller
{
    public function __invoke(Request $request, PaystackClient $paystack, FulfillPayment $fulfillPayment): JsonResponse
    {
        $valid = $paystack->verifyWebhookSignature(
            $request->getContent(),
            $request->header('x-paystack-signature')
        );

        abort_unless($valid, 401, 'Invalid webhook signature.');

        $payload = $request->json()->all();
        $event = $payload['event'] ?? null;
        $reference = $payload['data']['reference'] ?? null;

        if ($event !== 'charge.success' || ! $reference) {
            return response()->json(['status' => 'ignored']);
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
