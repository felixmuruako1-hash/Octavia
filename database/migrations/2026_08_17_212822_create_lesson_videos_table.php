<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Metadata + authorization only per prompt.md §10 — the actual bytes
     * live in object storage/CDN and are served via signed URL, never
     * proxied through PHP-FPM.
     */
    public function up(): void
    {
        Schema::create('lesson_videos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lesson_id')->constrained('lessons')->cascadeOnDelete();
            $table->foreignId('media_id')->nullable()->constrained('media')->nullOnDelete();
            $table->string('provider')->default('storage');
            $table->string('external_id')->nullable();
            $table->string('external_url')->nullable();
            $table->unsignedInteger('duration_seconds')->default(0);
            $table->string('thumbnail_path')->nullable();
            $table->timestamps();

            $table->unique('lesson_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lesson_videos');
    }
};
