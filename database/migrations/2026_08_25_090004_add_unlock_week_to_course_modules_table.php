<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Which week of a cohort this module unlocks in (1-6). Null for every
     * non-cohort course's modules — the gating check in LessonController
     * treats a null unlock_week as "no cohort gating applies here" so this
     * column is entirely inert outside the Cohort feature.
     */
    public function up(): void
    {
        Schema::table('course_modules', function (Blueprint $table) {
            $table->unsignedTinyInteger('unlock_week')->nullable()->after('order');
        });
    }

    public function down(): void
    {
        Schema::table('course_modules', function (Blueprint $table) {
            $table->dropColumn('unlock_week');
        });
    }
};
