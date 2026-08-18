<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('daily_learning_statistics', function (Blueprint $table) {
            $table->id();
            $table->date('date')->unique();
            $table->unsignedInteger('lessons_completed')->default(0);
            $table->unsignedInteger('quizzes_attempted')->default(0);
            $table->unsignedInteger('assignments_submitted')->default(0);
            $table->unsignedInteger('code_submissions')->default(0);
            $table->unsignedInteger('mentor_sessions_held')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('daily_learning_statistics');
    }
};
