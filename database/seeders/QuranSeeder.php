<?php

namespace Database\Seeders;

use App\Models\Ayah;
use App\Models\Reciter;
use App\Models\Surah;
use Illuminate\Database\Seeder;

class QuranSeeder extends Seeder
{
    // Seeds starter Quran content for local fallback and demos.
    public function run(): void
    {
        // Minimal surah catalog used across home/search/member features.
        $surahs = [
            ['number' => 1, 'name_ar' => 'الفاتحة', 'name_en' => 'Al-Fatihah', 'ayahs_count' => 7],
            ['number' => 2, 'name_ar' => 'البقرة', 'name_en' => 'Al-Baqarah', 'ayahs_count' => 286],
            ['number' => 36, 'name_ar' => 'يس', 'name_en' => 'Ya-Sin', 'ayahs_count' => 83],
            ['number' => 55, 'name_ar' => 'الرحمن', 'name_en' => 'Ar-Rahman', 'ayahs_count' => 78],
            ['number' => 67, 'name_ar' => 'الملك', 'name_en' => 'Al-Mulk', 'ayahs_count' => 30],
            ['number' => 112, 'name_ar' => 'الإخلاص', 'name_en' => 'Al-Ikhlas', 'ayahs_count' => 4],
        ];

        foreach ($surahs as $surah) {
            Surah::query()->updateOrCreate(
                ['number' => $surah['number']],
                $surah
            );
        }

        // Minimal ayah sample set used by local search fallback.
        $ayahs = [
            [1, 1, 'بِسْمِ اللَّهِ الرَّحْمَٰنِ الرَّحِيمِ', 'In the name of Allah, the Entirely Merciful, the Especially Merciful.'],
            [1, 2, 'الْحَمْدُ لِلَّهِ رَبِّ الْعَالَمِينَ', 'All praise is due to Allah, Lord of the worlds.'],
            [2, 255, 'اللَّهُ لَا إِلَٰهَ إِلَّا هُوَ الْحَيُّ الْقَيُّومُ', 'Allah! There is no deity except Him, the Ever-Living, the Sustainer of all.'],
            [36, 58, 'سَلَامٌ قَوْلًا مِّن رَّبٍّ رَّحِيمٍ', 'Peace, a word from a Merciful Lord.'],
            [55, 13, 'فَبِأَيِّ آلَاءِ رَبِّكُمَا تُكَذِّبَانِ', 'So which of your Lord’s favors will you both deny?'],
            [67, 1, 'تَبَارَكَ الَّذِي بِيَدِهِ الْمُلْكُ', 'Blessed is He in whose hand is dominion.'],
            [112, 1, 'قُلْ هُوَ اللَّهُ أَحَدٌ', 'Say: He is Allah, One.'],
        ];

        foreach ($ayahs as [$surahNumber, $ayahNumber, $textAr, $textEn]) {
            $surahId = Surah::query()->where('number', $surahNumber)->value('id');

            if (! $surahId) {
                continue;
            }

            Ayah::query()->updateOrCreate(
                ['surah_id' => $surahId, 'ayah_number' => $ayahNumber],
                ['text_ar' => $textAr, 'text_en' => $textEn]
            );
        }

        // Default reciter entry used if external audio endpoints are unavailable.
        Reciter::query()->updateOrCreate(
            ['identifier' => 'ar.abdulbasitmurattal'],
            [
                'name' => 'Abdul Basit Murattal',
                'language' => 'ar',
                'recitation_type' => 'murattal',
                'stream_url' => 'https://download.quranicaudio.com/quran/abdul_basit_murattal/001.mp3',
                'is_live' => true,
            ]
        );
    }
}
