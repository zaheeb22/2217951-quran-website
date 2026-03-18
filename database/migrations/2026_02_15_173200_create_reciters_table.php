<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Creates base reciter table for live/audio fallback.
    public function up(): void
    {
        Schema::create('reciters', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('stream_url');
            $table->boolean('is_live')->default(true);
            $table->timestamps();
        });
    }

    // Rolls back reciter table.
    public function down(): void
    {
        Schema::dropIfExists('reciters');
    }
};
