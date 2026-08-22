<?php

namespace App\Domain\Payments\Models;

use App\Models\User;
use App\Support\Concerns\HasUlidIdentifier;
use App\Support\Enums\PaymentStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class Payment extends Model
{
    use HasFactory, HasUlidIdentifier;

    protected $fillable = [
        'user_id', 'payable_type', 'payable_id', 'reference', 'amount_cents', 'currency',
        'status', 'gateway', 'gateway_response', 'paid_at', 'confirmed_by', 'manually_confirmed_at',
    ];

    protected function casts(): array
    {
        return [
            'status' => PaymentStatus::class,
            'gateway_response' => 'array',
            'paid_at' => 'datetime',
            'manually_confirmed_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function payable(): MorphTo
    {
        return $this->morphTo();
    }

    public function confirmedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'confirmed_by');
    }
}
