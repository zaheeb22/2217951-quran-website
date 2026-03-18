<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Creates master table for surah metadata.
    public function up(): void
    {
        Schema::create('surahs', function (Blueprint $table) {
            $table->id();
            $table->unsignedSmallInteger('number')->unique();
            $table->string('name_ar');
            $table->string('name_en');
            $table->unsignedSmallInteger('ayahs_count');
            $table->timestamps();
        });
    }

    // Rolls back surah table.
    public function down(): void
    {
        Schema::dropIfExists('surahs');
    }
};
