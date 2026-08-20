<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('partner_inquiries', function (Blueprint $table) {
            $table->id();
            $table->ulid('ulid')->unique();
            $table->string('company_name');
            $table->string('contact_name');
            $table->string('email');
            $table->string('industry')->nullable();
            $table->string('expertise_needed');
            $table->string('experience_level')->nullable();
            $table->string('engagement_type')->nullable();
            $table->string('location')->nullable();
            $table->text('message')->nullable();
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamps();

            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('partner_inquiries');
    }
};
