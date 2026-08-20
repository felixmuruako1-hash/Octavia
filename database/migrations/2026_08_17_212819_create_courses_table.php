<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('courses', function (Blueprint $table) {
            $table->id();
            $table->ulid('ulid')->unique();
            $table->foreignId('learning_path_id')->nullable()->constrained('learning_paths')->nullOnDelete();
            $table->unsignedInteger('path_order')->default(0);
            $table->foreignId('category_id')->nullable()->constrained('course_categories')->nullOnDelete();
            $table->foreignId('created_by')->constrained('users')->cascadeOnDelete();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('subtitle')->nullable();
            $table->text('description')->nullable();
            $table->string('thumbnail_path')->nullable();
            $table->string('level')->default('beginner');
            $table->string('status')->default('draft')->index();
            // `price_cents` holds the smallest currency subunit regardless of
            // currency — kobo for NGN (Octavia's default), cents for USD.
            $table->unsignedInteger('price_cents')->default(0);
            $table->string('currency', 3)->default('NGN');
            $table->boolean('is_free')->default(true);
            $table->unsignedInteger('estimated_minutes')->default(0);
            $table->timestamp('published_at')->nullable()->index();
            $table->timestamps();

            $table->index(['status', 'published_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('courses');
    }
};
