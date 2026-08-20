<?php

namespace Database\Factories;

use App\Domain\Payments\Models\Payment;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Payment>
 */
class PaymentFactory extends Factory
{
    protected $model = Payment::class;

    public function definition(): array
    {
        return [
            'ulid' => (string) Str::ulid(),
            'user_id' => User::factory(),
            'reference' => 'octavia_'.Str::lower(Str::random(24)),
            'amount_cents' => 1500000,
            'currency' => 'NGN',
            'status' => 'pending',
            'gateway' => 'paystack',
        ];
    }
}
