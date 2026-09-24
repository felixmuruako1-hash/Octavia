<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Which of the platform's courses a given cohort offers as a pickable
     * track, and what unlocking weeks 3-6 costs for that specific course
     * within that specific cohort — priced per cohort-course pair rather
     * than solely off `courses.price_cents` so a future cohort can re-offer
     * the same course at a different price without touching the catalog.
     */
    public function up(): void
    {
        Schema::create('cohort_courses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cohort_id')->constrained('cohorts')->cascadeOnDelete();
            $table->foreignId('course_id')->constrained('courses')->cascadeOnDelete();
            $table->unsignedInteger('price_cents')->default(0);
            $table->string('currency', 3)->default('NGN');
            $table->unsignedSmallInteger('order')->default(0);
            $table->timestamps();

            $table->unique(['cohort_id', 'course_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cohort_courses');
    }
};
