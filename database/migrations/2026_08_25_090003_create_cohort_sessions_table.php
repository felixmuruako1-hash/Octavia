<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * A weekly live class for one course-track within a cohort — group
     * based (unlike MentorSession, which is one row per 1:1 learner), so
     * this has no learner_id: every student enrolled in that cohort+course
     * pair attends the same row. Stores an external meeting URL only,
     * matching mentor_sessions' `meeting_url` precedent — no in-house video
     * conferencing. `recording_url` is filled in by an admin after the
     * session runs.
     */
    public function up(): void
    {
        Schema::create('cohort_sessions', function (Blueprint $table) {
            $table->id();
            $table->ulid('ulid')->unique();
            $table->foreignId('cohort_id')->constrained('cohorts')->cascadeOnDelete();
            $table->foreignId('course_id')->constrained('courses')->cascadeOnDelete();
            $table->unsignedTinyInteger('week_number');
            $table->string('title');
            $table->timestamp('scheduled_at');
            $table->unsignedInteger('duration_minutes')->default(60);
            $table->string('meeting_url')->nullable();
            $table->string('recording_url')->nullable();
            $table->string('status')->default('scheduled')->index();
            $table->timestamp('reminder_sent_at')->nullable();
            $table->timestamps();

            $table->unique(['cohort_id', 'course_id', 'week_number']);
            $table->index('scheduled_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cohort_sessions');
    }
};
