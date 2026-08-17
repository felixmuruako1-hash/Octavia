<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Assignments and Projects (prompt.md §12 / the Projects domain)
     * share this table via `kind` — the requested fields (instructions,
     * requirements, deadline, max_score, difficulty, GitHub/URL/file
     * submission) are identical between the two; a project is simply a
     * larger-scope assignment. Keeping one table avoids duplicating the
     * entire submission-review workflow twice.
     */
    public function up(): void
    {
        Schema::create('assignments', function (Blueprint $table) {
            $table->id();
            $table->ulid('ulid')->unique();
            $table->string('kind')->default('assignment')->index();
            $table->foreignId('course_id')->constrained('courses')->cascadeOnDelete();
            $table->foreignId('lesson_id')->nullable()->constrained('lessons')->nullOnDelete();
            $table->string('title');
            $table->text('description')->nullable();
            $table->longText('instructions')->nullable();
            $table->longText('requirements')->nullable();
            $table->timestamp('deadline')->nullable();
            $table->unsignedInteger('max_score')->default(100);
            $table->string('difficulty')->default('beginner');
            $table->unsignedInteger('estimated_minutes')->default(60);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('assignments');
    }
};
