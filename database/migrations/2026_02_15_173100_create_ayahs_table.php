<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Creates ayah table linked to surahs.
    public function up(): void
    {
        Schema::create('ayahs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('surah_id')->constrained()->cascadeOnDelete();
            $table->unsignedSmallInteger('ayah_number');
            $table->text('text_ar');
            $table->text('text_en')->nullable();
            $table->timestamps();

            $table->unique(['surah_id', 'ayah_number']);
            $table->index('ayah_number');
        });
    }

    // Rolls back ayah table.
    public function down(): void
    {
        Schema::dropIfExists('ayahs');
    }
};
