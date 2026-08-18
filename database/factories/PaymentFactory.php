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
            'amount_cents' => 9900,
            'currency' => 'USD',
            'status' => 'pending',
            'gateway' => 'paystack',
        ];
    }
}
