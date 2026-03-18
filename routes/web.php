<?php

use App\Http\Controllers\QuranController;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

// Public Quran browsing pages.
Route::get('/', [QuranController::class, 'home'])->name('home');
Route::get('/search', [QuranController::class, 'searchPage'])->name('search.page');
Route::get('/live', [QuranController::class, 'livePage'])->name('live.page');

// Login is only for guests (not already authenticated users).
Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
});

// Logout requires an authenticated session.
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');
