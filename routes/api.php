<?php

use App\Http\Controllers\QuranController;
use Illuminate\Support\Facades\Route;

// Quran content/search endpoints used by AJAX UI.
Route::get('/quran/search', [QuranController::class, 'search'])->name('api.quran.search');
Route::get('/quran/suggest', [QuranController::class, 'searchSuggestions'])->name('api.quran.suggest');
Route::get('/quran/surahs', [QuranController::class, 'surahs'])->name('api.quran.surahs');
Route::get('/quran/reciters', [QuranController::class, 'reciters'])->name('api.quran.reciters');
Route::get('/quran/surah-catalog', [QuranController::class, 'surahCatalog'])->name('api.quran.surah_catalog');
Route::get('/quran/surah-audio', [QuranController::class, 'surahAudio'])->name('api.quran.surah_audio');

// Prayer times endpoint powered by third-party API.
Route::get('/prayer/timings', [QuranController::class, 'prayerTimes'])->name('api.prayer.timings');
