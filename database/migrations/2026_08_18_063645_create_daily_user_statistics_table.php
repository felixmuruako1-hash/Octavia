<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * One row per day (prompt.md §31): the admin dashboard reads these,
     * it never runs a live COUNT/SUM over users/courses/payments.
     * AggregateDailyStatistics (a scheduled job, not a request) is the
     * only writer.
     */
    public function up(): void
    {
        Schema::create('daily_user_statistics', function (Blueprint $table) {
            $table->id();
            $table->date('date')->unique();
            $table->unsignedInteger('new_users')->default(0);
            $table->unsignedInteger('active_users')->default(0);
            $table->unsignedInteger('total_users')->default(0);
            $table->unsignedInteger('new_learners')->default(0);
            $table->unsignedInteger('new_mentors')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('daily_user_statistics');
    }
};
