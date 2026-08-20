<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * `current_period_end` is our own cached "access valid until" —
     * checked locally on every request instead of calling Paystack live,
     * and refreshed by both the subscription-renewal webhook and (as a
     * fallback if a webhook is ever missed) the daily expiry sweep.
     */
    public function up(): void
    {
        Schema::create('subscriptions', function (Blueprint $table) {
            $table->id();
            $table->ulid('ulid')->unique();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('subscription_plan_id')->constrained('subscription_plans')->restrictOnDelete();
            $table->string('paystack_customer_code')->nullable();
            $table->string('paystack_subscription_code')->nullable()->unique();
            $table->string('paystack_email_token')->nullable();
            $table->string('status')->default('pending')->index();
            $table->timestamp('current_period_end')->nullable()->index();
            $table->timestamp('cancelled_at')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('subscriptions');
    }
};
