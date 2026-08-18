<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('daily_course_statistics', function (Blueprint $table) {
            $table->id();
            $table->date('date');
            $table->unsignedInteger('new_enrollments')->default(0);
            $table->unsignedInteger('total_enrollments')->default(0);
            $table->unsignedInteger('completions')->default(0);
            $table->unsignedInteger('published_courses')->default(0);
            $table->decimal('average_progress_percentage', 5, 2)->default(0);
            $table->timestamps();

            $table->unique(['date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('daily_course_statistics');
    }
};
