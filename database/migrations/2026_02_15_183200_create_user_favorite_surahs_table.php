<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Stores each user's favorite surahs.
    public function up(): void
    {
        Schema::create('user_favorite_surahs', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->unsignedSmallInteger('surah_number');
            $table->timestamps();

            $table->unique(['user_id', 'surah_number']);
        });
    }

    // Rolls back favorite surahs table.
    public function down(): void
    {
        Schema::dropIfExists('user_favorite_surahs');
    }
};
