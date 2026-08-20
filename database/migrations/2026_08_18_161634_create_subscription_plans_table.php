<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('subscription_plans', function (Blueprint $table) {
            $table->id();
            $table->ulid('ulid')->unique();
            $table->string('interval')->unique();
            $table->string('name');
            $table->unsignedInteger('price_cents');
            $table->string('currency', 3)->default('NGN');
            // Null until an admin syncs this plan with Paystack (Create Plan
            // API) — price/currency are only mutable locally before that;
            // once a plan_code exists it's live and price changes require a
            // new plan rather than mutating the one active subscribers are on.
            $table->string('paystack_plan_code')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('subscription_plans');
    }
};
