<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Stores an external meeting URL only (prompt.md §21) — no video
     * conferencing infrastructure. Architecture leaves room for a future
     * `provider` field (zoom/meet/teams) driving a real API integration.
     */
    public function up(): void
    {
        Schema::create('mentor_sessions', function (Blueprint $table) {
            $table->id();
            $table->ulid('ulid')->unique();
            $table->foreignId('mentor_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('learner_id')->constrained('users')->cascadeOnDelete();
            $table->string('title')->nullable();
            $table->timestamp('scheduled_at');
            $table->unsignedInteger('duration_minutes')->default(30);
            $table->string('meeting_url')->nullable();
            $table->string('status')->default('scheduled')->index();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['mentor_id', 'scheduled_at']);
            $table->index(['learner_id', 'scheduled_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mentor_sessions');
    }
};
