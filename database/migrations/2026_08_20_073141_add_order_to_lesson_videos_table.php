<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Backfills the pre-existing lessons.content field into a
     * lesson_content_blocks row so nothing authored before the content
     * builder existed disappears from the lesson page. The old layout was
     * always "video, then content" — order 0/1 here reproduces that exact
     * order for lessons that had both, and is a no-op ordering-wise for
     * lessons that only had one or the other.
     */
    public function up(): void
    {
        Schema::table('lesson_videos', function (Blueprint $table) {
            $table->unsignedInteger('order')->default(0)->after('lesson_id');
        });

        // New lesson_videos rows default to order 0, so giving every
        // migrated block order 1 reproduces "video first, content after"
        // for lessons that have both, with no further update needed.
        DB::table('lessons')
            ->whereNotNull('content')
            ->where('content', '!=', '')
            ->orderBy('id')
            ->chunkById(200, function ($lessons) {
                $now = now();

                DB::table('lesson_content_blocks')->insert(
                    $lessons->map(fn ($lesson) => [
                        'lesson_id' => $lesson->id,
                        'type' => 'html',
                        'body' => $lesson->content,
                        'order' => 1,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ])->all()
                );
            });
    }

    public function down(): void
    {
        Schema::table('lesson_videos', function (Blueprint $table) {
            $table->dropColumn('order');
        });
    }
};
