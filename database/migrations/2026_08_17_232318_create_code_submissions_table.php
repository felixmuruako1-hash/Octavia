<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Records the submit -> queue -> worker -> result lifecycle from
     * prompt.md §14. Nothing here ever runs inside this table's owning
     * request — `status` starts at `queued` and is only ever advanced by
     * a queue worker (CodeExecutionService).
     */
    public function up(): void
    {
        Schema::create('code_submissions', function (Blueprint $table) {
            $table->id();
            $table->ulid('ulid')->unique();
            $table->foreignId('code_exercise_id')->constrained('code_exercises')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->longText('code');
            $table->string('status')->default('queued')->index();
            $table->json('result')->nullable();
            $table->boolean('passed')->nullable();
            $table->unsignedInteger('runtime_ms')->nullable();
            $table->text('error')->nullable();
            $table->timestamp('queued_at')->useCurrent();
            $table->timestamp('started_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'code_exercise_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('code_submissions');
    }
};
