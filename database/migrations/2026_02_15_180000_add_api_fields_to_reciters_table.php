<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Adds API-related fields used to cache reciter metadata.
    public function up(): void
    {
        Schema::table('reciters', function (Blueprint $table): void {
            $table->string('identifier')->nullable()->after('id')->unique();
            $table->string('language', 8)->nullable()->after('name');
            $table->string('recitation_type', 40)->nullable()->after('language');
        });
    }

    // Removes API cache fields.
    public function down(): void
    {
        Schema::table('reciters', function (Blueprint $table): void {
            $table->dropColumn(['identifier', 'language', 'recitation_type']);
        });
    }
};
