<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Nullable and not unique: general registration never collects
            // it, so most users won't have one. The cohort signup form is
            // the first flow to require it (for session logistics), via its
            // own validation -- CreateNewUser's rule stays nullable so
            // regular Fortify registration, which never sends this field,
            // is unaffected.
            $table->string('phone')->nullable()->after('email');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('phone');
        });
    }
};
