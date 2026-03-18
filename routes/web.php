<?php

use App\Http\Controllers\QuranController;
use Illuminate\Support\Facades\Route;

// Public Quran browsing pages.
Route::get('/', [QuranController::class, 'home'])->name('home');
Route::get('/search', [QuranController::class, 'searchPage'])->name('search.page');
Route::get('/live', [QuranController::class, 'livePage'])->name('live.page');
