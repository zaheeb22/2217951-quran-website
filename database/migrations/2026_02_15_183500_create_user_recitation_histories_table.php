<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Stores recitation playback history per user.
    public function up(): void
    {
        Schema::create('user_recitation_histories', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('edition_identifier', 100);
            $table->unsignedSmallInteger('surah_number');
            $table->unsignedSmallInteger('ayahs_count')->default(0);
            $table->timestamp('played_at')->useCurrent();

            $table->index(['user_id', 'played_at']);
        });
    }

    // Rolls back recitation history table.
    public function down(): void
    {
        Schema::dropIfExists('user_recitation_histories');
    }
};
