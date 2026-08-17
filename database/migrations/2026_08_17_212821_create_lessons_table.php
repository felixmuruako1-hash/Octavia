<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lessons', function (Blueprint $table) {
            $table->id();
            $table->ulid('ulid')->unique();
            $table->foreignId('course_module_id')->constrained('course_modules')->cascadeOnDelete();
            // Denormalized for cheap "all lessons in this course" queries
            // without joining through course_modules on every progress calc.
            $table->foreignId('course_id')->constrained('courses')->cascadeOnDelete();
            $table->string('title');
            $table->string('slug');
            $table->string('type')->default('text')->index();
            $table->longText('content')->nullable();
            $table->unsignedInteger('order')->default(0);
            $table->unsignedInteger('estimated_minutes')->default(5);
            $table->boolean('is_preview')->default(false);
            $table->timestamps();

            $table->unique(['course_id', 'slug']);
            $table->index(['course_module_id', 'order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lessons');
    }
};
