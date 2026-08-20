<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::rename('learning_paths', 'tracks');
    }

    public function down(): void
    {
        Schema::rename('tracks', 'learning_paths');
    }
};
