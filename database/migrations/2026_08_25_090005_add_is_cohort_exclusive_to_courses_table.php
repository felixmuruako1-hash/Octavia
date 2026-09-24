<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Marks a course as reachable only through Cohort enrollment — blocks
     * the normal self-enroll (CoursePolicy::enroll) and self-purchase
     * (CoursePurchaseController) paths so a cohort course can never be
     * picked up "for free" outside its cohort's payment/trial gating.
     */
    public function up(): void
    {
        Schema::table('courses', function (Blueprint $table) {
            $table->boolean('is_cohort_exclusive')->default(false)->after('excluded_from_subscription');
        });
    }

    public function down(): void
    {
        Schema::table('courses', function (Blueprint $table) {
            $table->dropColumn('is_cohort_exclusive');
        });
    }
};
