<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * A lesson's body is an ordered sequence of these blocks, interleaved
     * with the (separately-tracked) lesson_videos row by comparing
     * lesson_content_blocks.order against lesson_videos.order — see
     * Lesson::orderedContent(). 'html' covers both Quill-authored and
     * uploaded-.html-file content: both end up as sanitized HTML in
     * `body`, the authoring method doesn't change how it's stored.
     */
    public function up(): void
    {
        Schema::create('lesson_content_blocks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lesson_id')->constrained('lessons')->cascadeOnDelete();
            $table->string('type');
            $table->longText('body')->nullable();
            $table->foreignId('media_id')->nullable()->constrained('media')->nullOnDelete();
            $table->string('caption')->nullable();
            $table->unsignedInteger('order')->default(0);
            $table->timestamps();

            $table->index(['lesson_id', 'order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lesson_content_blocks');
    }
};
