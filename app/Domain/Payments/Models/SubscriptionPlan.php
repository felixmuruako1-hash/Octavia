<?php

namespace App\Domain\Payments\Models;

use App\Support\Concerns\HasUlidIdentifier;
use App\Support\Enums\SubscriptionInterval;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SubscriptionPlan extends Model
{
    use HasFactory, HasUlidIdentifier;

    protected $fillable = [
        'interval', 'name', 'price_cents', 'currency', 'paystack_plan_code', 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'interval' => SubscriptionInterval::class,
            'price_cents' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function subscriptions(): HasMany
    {
        return $this->hasMany(Subscription::class);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function isSyncedWithPaystack(): bool
    {
        return $this->paystack_plan_code !== null;
    }

    public function formattedPrice(): string
    {
        $symbol = match ($this->currency) {
            'NGN' => '₦',
            'USD' => '$',
            default => $this->currency.' ',
        };

        return $symbol.number_format($this->price_cents / 100, 2);
    }
}
