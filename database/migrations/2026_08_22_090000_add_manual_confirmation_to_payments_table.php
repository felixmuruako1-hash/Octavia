<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Lets an administrator manually re-verify and fulfill a payment that
     * never got confirmed automatically (e.g. a webhook the gateway
     * couldn't deliver) — `confirmed_by`/`manually_confirmed_at` record
     * who did that and when, distinct from the normal webhook-driven
     * path where both stay null.
     */
    public function up(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->foreignId('confirmed_by')->nullable()->after('paid_at')->constrained('users')->nullOnDelete();
            $table->timestamp('manually_confirmed_at')->nullable()->after('confirmed_by');
        });
    }

    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->dropConstrainedForeignId('confirmed_by');
            $table->dropColumn('manually_confirmed_at');
        });
    }
};
