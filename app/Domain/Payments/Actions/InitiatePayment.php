<?php

namespace App\Domain\Payments\Actions;

use App\Domain\Payments\Models\Payment;
use App\Domain\Payments\Services\PaystackClient;
use App\Models\User;
use App\Support\Enums\PaymentStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Str;
use RuntimeException;

class InitiatePayment
{
    public function __construct(private readonly PaystackClient $paystack) {}

    /**
     * @return array{payment: Payment, authorization_url: string}
     *
     * @throws RuntimeException if the gateway rejects or is unreachable — the
     *                          already-created Payment row is marked failed
     *                          rather than left stranded in 'pending'.
     */
    public function handle(User $user, Model $payable, int $amountCents, string $currency = 'NGN', ?string $paystackPlanCode = null): array
    {
        $reference = 'octavia_'.Str::lower(Str::random(24));

        $payment = Payment::create([
            'user_id' => $user->id,
            'payable_type' => $payable->getMorphClass(),
            'payable_id' => $payable->id,
            'reference' => $reference,
            'amount_cents' => $amountCents,
            'currency' => $currency,
            'status' => 'pending',
            'gateway' => 'paystack',
        ]);

        try {
            // Paystack expects the smallest currency unit (kobo for NGN,
            // cents for USD) — amount_cents already IS that unit, no
            // conversion needed regardless of currency.
            $data = $this->paystack->initializeTransaction(
                email: $user->email,
                amountKobo: $amountCents,
                reference: $reference,
                callbackUrl: route('payments.callback'),
                metadata: ['payment_ulid' => $payment->ulid],
                plan: $paystackPlanCode,
            );
        } catch (RequestException $exception) {
            $payment->update(['status' => PaymentStatus::Failed]);

            throw new RuntimeException(
                'We could not start checkout with the payment provider. Please try again in a moment.',
                previous: $exception,
            );
        }

        return ['payment' => $payment, 'authorization_url' => $data['authorization_url']];
    }
}
