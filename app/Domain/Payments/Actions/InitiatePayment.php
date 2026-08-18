<?php

namespace App\Domain\Payments\Actions;

use App\Domain\Payments\Models\Payment;
use App\Domain\Payments\Services\PaystackClient;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class InitiatePayment
{
    public function __construct(private readonly PaystackClient $paystack) {}

    /**
     * @return array{payment: Payment, authorization_url: string}
     */
    public function handle(User $user, Model $payable, int $amountCents, string $currency = 'USD'): array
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

        // Paystack expects the smallest currency unit (kobo for NGN,
        // cents for USD) — amount_cents already IS that unit, no
        // conversion needed regardless of currency.
        $data = $this->paystack->initializeTransaction(
            email: $user->email,
            amountKobo: $amountCents,
            reference: $reference,
            callbackUrl: route('payments.callback'),
            metadata: ['payment_ulid' => $payment->ulid],
        );

        return ['payment' => $payment, 'authorization_url' => $data['authorization_url']];
    }
}
