<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Stores bookmarked ayahs with optional notes per user.
    public function up(): void
    {
        Schema::create('user_ayah_bookmarks', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->unsignedSmallInteger('surah_number');
            $table->unsignedSmallInteger('ayah_number');
            $table->text('note')->nullable();
            $table->timestamps();

            $table->unique(['user_id', 'surah_number', 'ayah_number']);
        });
    }

    // Rolls back bookmarks table.
    public function down(): void
    {
        Schema::dropIfExists('user_ayah_bookmarks');
    }
};
