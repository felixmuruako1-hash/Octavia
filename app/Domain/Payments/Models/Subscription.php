<?php

namespace App\Domain\Payments\Models;

use App\Models\User;
use App\Support\Concerns\HasUlidIdentifier;
use App\Support\Enums\SubscriptionStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class Subscription extends Model
{
    use HasFactory, HasUlidIdentifier;

    protected $fillable = [
        'user_id', 'subscription_plan_id', 'paystack_customer_code', 'paystack_subscription_code',
        'paystack_email_token', 'status', 'current_period_end', 'cancelled_at',
    ];

    protected function casts(): array
    {
        return [
            'status' => SubscriptionStatus::class,
            'current_period_end' => 'datetime',
            'cancelled_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function plan(): BelongsTo
    {
        return $this->belongsTo(SubscriptionPlan::class, 'subscription_plan_id');
    }

    public function payments(): MorphMany
    {
        return $this->morphMany(Payment::class, 'payable');
    }

    /**
     * Access tracks the period already paid for, not the billing status —
     * Cancelled means "won't renew," not "revoke immediately," so it still
     * grants access until `current_period_end`. Pending (checkout started,
     * first charge not yet confirmed) and Expired never grant access. The
     * date check is what keeps access correct even if a renewal or
     * cancellation webhook is ever missed (prompt.md §50: "what happens if
     * a queue worker crashes?").
     */
    public function hasAccess(): bool
    {
        if (in_array($this->status, [SubscriptionStatus::Pending, SubscriptionStatus::Expired], true)) {
            return false;
        }

        return $this->current_period_end !== null && $this->current_period_end->isFuture();
    }
}
