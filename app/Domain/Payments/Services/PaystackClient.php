<?php

namespace App\Domain\Payments\Services;

use Illuminate\Support\Facades\Http;

/**
 * Thin wrapper around Paystack's HTTP API. Nothing in this class trusts
 * data the browser hands back — every payment is fulfilled only after
 * this class independently re-verifies the transaction against
 * Paystack's servers (prompt.md §34: "never trust frontend payment
 * success").
 */
class PaystackClient
{
    private readonly string $secretKey;

    private readonly string $baseUrl;

    public function __construct(?string $secretKey = null, ?string $baseUrl = null)
    {
        $this->secretKey = $secretKey ?? (string) config('services.paystack.secret_key');
        $this->baseUrl = $baseUrl ?? (string) config('services.paystack.payment_url');
    }

    /**
     * @return array{authorization_url: string, access_code: string, reference: string}
     */
    public function initializeTransaction(string $email, int $amountKobo, string $reference, string $callbackUrl, array $metadata = []): array
    {
        $response = Http::withToken($this->secretKey)
            ->baseUrl($this->baseUrl)
            ->post('/transaction/initialize', [
                'email' => $email,
                'amount' => $amountKobo,
                'reference' => $reference,
                'callback_url' => $callbackUrl,
                'metadata' => $metadata,
            ])
            ->throw();

        return $response->json('data');
    }

    public function verifyTransaction(string $reference): array
    {
        $response = Http::withToken($this->secretKey)
            ->baseUrl($this->baseUrl)
            ->get("/transaction/verify/{$reference}")
            ->throw();

        return $response->json('data');
    }

    /**
     * Paystack signs the raw webhook body with HMAC-SHA512 using the
     * secret key; the `x-paystack-signature` header must match exactly
     * or the request is rejected outright.
     */
    public function verifyWebhookSignature(string $rawBody, ?string $signatureHeader): bool
    {
        if (! $signatureHeader) {
            return false;
        }

        $expected = hash_hmac('sha512', $rawBody, $this->secretKey);

        return hash_equals($expected, $signatureHeader);
    }
}
