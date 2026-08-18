<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('code_exercises', function (Blueprint $table) {
            $table->id();
            $table->ulid('ulid')->unique();
            $table->foreignId('course_id')->constrained('courses')->cascadeOnDelete();
            $table->foreignId('lesson_id')->nullable()->constrained('lessons')->nullOnDelete();
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('language');
            $table->longText('starter_code')->nullable();
            $table->longText('solution_code')->nullable();
            // Test cases the submitted code is run against by the worker;
            // stdin/expected stdout pairs keep the grading contract
            // language-agnostic.
            $table->json('test_cases')->nullable();
            $table->unsignedInteger('time_limit_seconds')->default(10);
            $table->unsignedInteger('memory_limit_mb')->default(128);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('code_exercises');
    }
};
