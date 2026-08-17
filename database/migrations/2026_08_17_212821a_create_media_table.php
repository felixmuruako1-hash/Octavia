<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * `media` is intentionally schema-owned here (ahead of the Media
     * domain phase) because Lessons/Courses need to reference it for
     * thumbnails, video, and attachments. Storage location is driven by
     * the `disk` column + config('filesystems.disks.media') so a single
     * env var moves every file from local disk to S3 (prompt.md §11).
     */
    public function up(): void
    {
        Schema::create('media', function (Blueprint $table) {
            $table->id();
            $table->ulid('ulid')->unique();
            $table->foreignId('owner_id')->constrained('users')->cascadeOnDelete();
            $table->string('disk')->default('media');
            $table->string('path');
            $table->string('mime_type');
            $table->unsignedBigInteger('size');
            $table->string('original_name');
            $table->string('visibility')->default('private');
            $table->json('metadata')->nullable();
            $table->timestamps();

            $table->index(['owner_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('media');
    }
};
