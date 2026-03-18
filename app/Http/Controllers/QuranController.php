<?php

namespace App\Http\Controllers;

use App\Models\Ayah;
use App\Models\Reciter;
use App\Models\Surah;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Schema;

class QuranController extends Controller
{
    // Home page with featured surahs.
    public function home()
    {
        return view('pages.home', [
            'featuredSurahs' => $this->featuredSurahs(),
        ]);
    }

    // Search UI page.
    public function searchPage()
    {
        return view('pages.search');
    }

    // Live recitation UI page with optional saved user defaults.
    public function livePage()
    {
        $user = Auth::user();

        return view('pages.live', [
            'userDefaults' => $user?->preference ? [
                'default_reciter_identifier' => $user->preference->default_reciter_identifier,
                'prayer_method' => $user->preference->prayer_method,
                'latitude' => $user->preference->latitude,
                'longitude' => $user->preference->longitude,
            ] : null,
        ]);
    }

    // Main search endpoint: external API first, local DB fallback.
    public function search(Request $request): JsonResponse
    {
        $query = trim((string) $request->query('q', ''));

        if (mb_strlen($query) < 2) {
            return response()->json([
                'query' => $query,
                'results' => [],
                'source' => 'none',
                'message' => 'Type at least 2 characters to search.',
            ]);
        }

        $results = $this->searchExternalApi($query);
        $source = 'external_api';

        if ($results->isEmpty()) {
            $results = $this->searchLocalData($query);
            $source = 'local_fallback';
        }

        return response()->json([
            'query' => $query,
            'results' => $results->values()->all(),
            'source' => $source,
            'count' => $results->count(),
        ]);
    }

    // Lightweight suggestions for faster search UX.
    public function searchSuggestions(Request $request): JsonResponse
    {
        $query = trim((string) $request->query('q', ''));

        if (mb_strlen($query) < 1) {
            return response()->json(['suggestions' => []]);
        }

        $suggestions = collect();

        if (Schema::hasTable('surahs')) {
            $suggestions = Surah::query()
                ->where('name_en', 'like', '%'.$query.'%')
                ->orWhere('name_ar', 'like', '%'.$query.'%')
                ->orderBy('number')
                ->limit(10)
                ->pluck('name_en');
        }

        if ($suggestions->isEmpty() && mb_strlen($query) >= 2) {
            $external = $this->searchExternalApi($query)
                ->pluck('surah_name')
                ->filter()
                ->unique()
                ->values();

            $suggestions = $external->take(10);
        }

        return response()->json([
            'suggestions' => $suggestions->values()->all(),
        ]);
    }

    // Basic surah list endpoint.
    public function surahs(): JsonResponse
    {
        return response()->json([
            'surahs' => $this->featuredSurahs(),
        ]);
    }

    // Returns audio reciters; caches external list into local DB.
    public function reciters(): JsonResponse
    {
        $baseUrl = rtrim((string) config('services.quran.base_url'), '/');

        if ($baseUrl !== '') {
            try {
                $response = Http::timeout(12)->get($baseUrl.'/edition', [
                    'format' => 'audio',
                    'type' => 'versebyverse',
                ]);

                if ($response->ok()) {
                    $items = collect(data_get($response->json(), 'data', []))
                        ->map(fn (array $edition): array => [
                            'identifier' => (string) data_get($edition, 'identifier'),
                            'name' => (string) (data_get($edition, 'englishName') ?: data_get($edition, 'name')),
                            'language' => (string) data_get($edition, 'language', 'ar'),
                            'type' => (string) data_get($edition, 'type', 'versebyverse'),
                        ])
                        ->filter(fn (array $edition): bool => $edition['identifier'] !== '' && $edition['name'] !== '')
                        ->sortBy('name')
                        ->values();

                    if ($items->isNotEmpty()) {
                        $this->cacheExternalReciters($items);

                        return response()->json([
                            'reciters' => $items->all(),
                            'source' => 'external_api',
                        ]);
                    }
                }
            } catch (\Throwable) {
                // Fall through to local cache.
            }
        }

        $local = Reciter::query()
            ->whereNotNull('identifier')
            ->orderBy('name')
            ->get()
            ->map(fn (Reciter $reciter): array => [
                'identifier' => (string) $reciter->identifier,
                'name' => $reciter->name,
                'language' => (string) ($reciter->language ?: 'ar'),
                'type' => (string) ($reciter->recitation_type ?: 'versebyverse'),
            ])
            ->values();

        if ($local->isEmpty()) {
            $local = Reciter::query()
                ->where('is_live', true)
                ->orderBy('name')
                ->get()
                ->map(fn (Reciter $reciter): array => [
                    'identifier' => 'local.reciter.'.$reciter->id,
                    'name' => $reciter->name,
                    'language' => 'ar',
                    'type' => 'local_stream',
                ])
                ->values();
        }

        return response()->json([
            'reciters' => $local->all(),
            'source' => 'local_fallback',
        ]);
    }

    // Returns full surah catalog.
    public function surahCatalog(): JsonResponse
    {
        $baseUrl = rtrim((string) config('services.quran.base_url'), '/');

        if ($baseUrl !== '') {
            try {
                $response = Http::timeout(12)->get($baseUrl.'/surah');

                if ($response->ok()) {
                    $surahs = collect(data_get($response->json(), 'data', []))
                        ->map(fn (array $surah): array => [
                            'number' => (int) data_get($surah, 'number'),
                            'name' => (string) data_get($surah, 'englishName'),
                            'ayahs' => (int) data_get($surah, 'numberOfAyahs'),
                        ])
                        ->filter(fn (array $surah): bool => $surah['number'] > 0)
                        ->values();

                    if ($surahs->isNotEmpty()) {
                        return response()->json([
                            'surahs' => $surahs->all(),
                            'source' => 'external_api',
                        ]);
                    }
                }
            } catch (\Throwable) {
                // Fall back to local DB surahs.
            }
        }

        return response()->json([
            'surahs' => $this->localSurahCatalog(),
            'source' => 'local_fallback',
        ]);
    }

    // Returns ayah-by-ayah audio queue for selected reciter + surah.
    public function surahAudio(Request $request): JsonResponse
    {
        $payload = $request->validate([
            'surah' => ['required', 'integer', 'min:1', 'max:114'],
            'edition' => ['required', 'string', 'max:100'],
        ]);

        $edition = $payload['edition'];
        $surah = (int) $payload['surah'];

        if (str_starts_with($edition, 'local.reciter.')) {
            $localId = (int) str_replace('local.reciter.', '', $edition);
            $fallback = Reciter::query()->find($localId);

            if ($fallback) {
                return response()->json([
                    'surah' => ['number' => $surah, 'name' => 'Surah '.$surah],
                    'edition' => $edition,
                    'audios' => [$fallback->stream_url],
                    'count' => 1,
                    'source' => 'local_fallback',
                ]);
            }
        }

        $baseUrl = rtrim((string) config('services.quran.base_url'), '/');

        if ($baseUrl !== '') {
            try {
                $response = Http::timeout(15)->get($baseUrl.'/surah/'.$surah.'/'.$edition);

                if ($response->ok()) {
                    $data = (array) data_get($response->json(), 'data', []);
                    $audios = collect((array) data_get($data, 'ayahs', []))
                        ->map(function (array $ayah): ?string {
                            $primary = data_get($ayah, 'audio');
                            if (is_string($primary) && $primary !== '') {
                                return $primary;
                            }

                            $secondary = data_get($ayah, 'audioSecondary.0');
                            return is_string($secondary) && $secondary !== '' ? $secondary : null;
                        })
                        ->filter()
                        ->values();

                    if ($audios->isNotEmpty()) {
                        return response()->json([
                            'surah' => [
                                'number' => (int) data_get($data, 'number', $surah),
                                'name' => (string) data_get($data, 'englishName', 'Surah '.$surah),
                            ],
                            'edition' => $edition,
                            'audios' => $audios->all(),
                            'count' => $audios->count(),
                            'source' => 'external_api',
                        ]);
                    }
                }
            } catch (\Throwable) {
                // Fall back to local reciter stream if available.
            }
        }

        $fallback = Reciter::query()->where('is_live', true)->latest()->first();
        if ($fallback) {
            return response()->json([
                'surah' => ['number' => $surah, 'name' => 'Surah '.$surah],
                'edition' => $edition,
                'audios' => [$fallback->stream_url],
                'count' => 1,
                'source' => 'local_fallback',
            ]);
        }

        return response()->json([
            'message' => 'Unable to load audio for this reciter/surah.',
        ], 422);
    }

    // Prayer times endpoint based on coordinates.
    public function prayerTimes(Request $request): JsonResponse
    {
        $payload = $request->validate([
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
            'method' => ['nullable', 'integer', 'min:1', 'max:25'],
        ]);

        $baseUrl = rtrim((string) config('services.prayer.base_url'), '/');
        $method = (int) ($payload['method'] ?? (int) config('services.prayer.method', 2));

        try {
            $response = Http::timeout(12)->get($baseUrl.'/timings', [
                'latitude' => $payload['latitude'],
                'longitude' => $payload['longitude'],
                'method' => $method,
            ]);

            if (! $response->ok()) {
                return response()->json(['message' => 'Prayer API request failed.'], 502);
            }

            $timings = (array) data_get($response->json(), 'data.timings', []);
            if ($timings === []) {
                return response()->json(['message' => 'No prayer times found for this location.'], 404);
            }

            return response()->json([
                'timings' => [
                    'Fajr' => data_get($timings, 'Fajr'),
                    'Sunrise' => data_get($timings, 'Sunrise'),
                    'Dhuhr' => data_get($timings, 'Dhuhr'),
                    'Asr' => data_get($timings, 'Asr'),
                    'Maghrib' => data_get($timings, 'Maghrib'),
                    'Isha' => data_get($timings, 'Isha'),
                ],
                'date' => data_get($response->json(), 'data.date.readable'),
                'hijri' => data_get($response->json(), 'data.date.hijri.date'),
                'method' => $method,
                'source' => 'external_api',
            ]);
        } catch (\Throwable) {
            return response()->json([
                'message' => 'Unable to load prayer times right now.',
            ], 502);
        }
    }

    // External Quran search integration.
    private function searchExternalApi(string $query): Collection
    {
        $baseUrl = rtrim((string) config('services.quran.base_url'), '/');

        if ($baseUrl === '') {
            return collect();
        }

        try {
            $response = Http::timeout(10)->get($baseUrl.'/search/'.urlencode($query).'/all/en');

            if (! $response->ok()) {
                return collect();
            }

            $matches = data_get($response->json(), 'data.matches', []);

            return collect($matches)
                ->take(25)
                ->map(function (array $match): array {
                    return [
                        'surah_number' => data_get($match, 'surah.number'),
                        'surah_name' => data_get($match, 'surah.englishName'),
                        'ayah_number' => data_get($match, 'numberInSurah'),
                        'text_ar' => (string) data_get($match, 'text', ''),
                        'text_en' => (string) data_get($match, 'translation', ''),
                    ];
                })
                ->filter(fn (array $row): bool => $row['surah_number'] !== null);
        } catch (\Throwable) {
            return collect();
        }
    }

    // Local DB fallback search.
    private function searchLocalData(string $query): Collection
    {
        if (! Schema::hasTable('ayahs') || ! Schema::hasTable('surahs')) {
            return collect();
        }

        return Ayah::query()
            ->select(['ayahs.ayah_number', 'ayahs.text_ar', 'ayahs.text_en', 'surahs.number as surah_number', 'surahs.name_en as surah_name'])
            ->join('surahs', 'surahs.id', '=', 'ayahs.surah_id')
            ->where(function ($db) use ($query): void {
                $db->where('surahs.name_en', 'like', '%'.$query.'%')
                    ->orWhere('ayahs.text_en', 'like', '%'.$query.'%')
                    ->orWhere('ayahs.text_ar', 'like', '%'.$query.'%');
            })
            ->limit(25)
            ->get()
            ->map(fn ($ayah): array => [
                'surah_number' => $ayah->surah_number,
                'surah_name' => $ayah->surah_name,
                'ayah_number' => $ayah->ayah_number,
                'text_ar' => $ayah->text_ar,
                'text_en' => $ayah->text_en,
            ]);
    }

    // Short featured list for homepage.
    private function featuredSurahs(): array
    {
        if (! Schema::hasTable('surahs')) {
            return $this->defaultFeaturedSurahs();
        }

        return Surah::query()
            ->select(['number', 'name_en as name', 'ayahs_count as ayahs'])
            ->orderBy('number')
            ->limit(6)
            ->get()
            ->toArray();
    }

    // Full local catalog from DB.
    private function localSurahCatalog(): array
    {
        if (! Schema::hasTable('surahs')) {
            return $this->defaultFeaturedSurahs();
        }

        return Surah::query()
            ->select(['number', 'name_en as name', 'ayahs_count as ayahs'])
            ->orderBy('number')
            ->get()
            ->toArray();
    }

    // Saves a subset of external reciters for offline fallback.
    private function cacheExternalReciters(Collection $items): void
    {
        if (! Schema::hasTable('reciters')) {
            return;
        }

        $items->take(120)->each(function (array $edition): void {
            Reciter::query()->updateOrCreate(
                ['identifier' => $edition['identifier']],
                [
                    'name' => $edition['name'],
                    'language' => $edition['language'],
                    'recitation_type' => $edition['type'],
                    'stream_url' => '',
                    'is_live' => false,
                ]
            );
        });
    }

    // Static emergency fallback when DB is not available.
    private function defaultFeaturedSurahs(): array
    {
        return [
            ['number' => 1, 'name' => 'Al-Fatihah', 'ayahs' => 7],
            ['number' => 2, 'name' => 'Al-Baqarah', 'ayahs' => 286],
            ['number' => 36, 'name' => 'Ya-Sin', 'ayahs' => 83],
            ['number' => 55, 'name' => 'Ar-Rahman', 'ayahs' => 78],
            ['number' => 67, 'name' => 'Al-Mulk', 'ayahs' => 30],
            ['number' => 112, 'name' => 'Al-Ikhlas', 'ayahs' => 4],
        ];
    }
}
