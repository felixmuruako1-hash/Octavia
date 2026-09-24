<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * One row per student per cohort — the unique (cohort_id, user_id) pair
     * enforces "pick exactly one course" at the database level, not just in
     * the signup form. `price_cents`/`currency` snapshot the cohort_courses
     * price at signup time so a later price change doesn't retroactively
     * alter what an already-enrolled student owes.
     */
    public function up(): void
    {
        Schema::create('cohort_enrollments', function (Blueprint $table) {
            $table->id();
            $table->ulid('ulid')->unique();
            $table->foreignId('cohort_id')->constrained('cohorts')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('course_id')->constrained('courses')->cascadeOnDelete();
            $table->string('status')->default('trial')->index();
            $table->unsignedInteger('price_cents')->default(0);
            $table->string('currency', 3)->default('NGN');
            $table->timestamp('paid_at')->nullable();
            $table->timestamp('free_trial_reminder_sent_at')->nullable();
            $table->boolean('referral_eligible')->default(false);
            $table->text('referral_note')->nullable();
            $table->foreignId('flagged_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('flagged_at')->nullable();
            $table->timestamps();

            $table->unique(['cohort_id', 'user_id']);
            $table->index('course_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cohort_enrollments');
    }
};
