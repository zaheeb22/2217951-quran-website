<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Seed Quran base content first (surahs/ayahs/reciter).
        $this->call(QuranSeeder::class);

        // Default admin account.
        User::query()->updateOrCreate(
            ['email' => 'admin@quran.local'],
            [
                'name' => 'Admin User',
                'password' => 'password123',
                'role' => 'admin',
            ]
        );

        // Default member account for testing member-only features.
        User::query()->updateOrCreate(
            ['email' => 'member@quran.local'],
            [
                'name' => 'Member User',
                'password' => 'password123',
                'role' => 'member',
            ]
        );
    }
}
