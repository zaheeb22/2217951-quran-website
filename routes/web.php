<?php

use App\Http\Controllers\QuranController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\MemberController;
use Illuminate\Support\Facades\Route;

// Public pages anyone can access.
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

// "My Account" area: each logged-in user manages only personal data.
Route::middleware('auth')->prefix('me')->name('me.')->group(function (): void {
    Route::get('/', [MemberController::class, 'dashboard'])->name('dashboard');
    Route::post('/preferences', [MemberController::class, 'updatePreferences'])->name('preferences.update');
    Route::post('/favorites/surahs', [MemberController::class, 'addFavoriteSurah'])->name('favorites.surahs.store');
    Route::delete('/favorites/surahs/{favorite}', [MemberController::class, 'removeFavoriteSurah'])->name('favorites.surahs.delete');
    Route::post('/favorites/ayahs', [MemberController::class, 'addFavoriteAyah'])->name('favorites.ayahs.store');
    Route::delete('/favorites/ayahs/{favorite}', [MemberController::class, 'removeFavoriteAyah'])->name('favorites.ayahs.delete');
    Route::post('/bookmarks', [MemberController::class, 'upsertBookmark'])->name('bookmarks.store');
    Route::delete('/bookmarks/{bookmark}', [MemberController::class, 'removeBookmark'])->name('bookmarks.delete');
    Route::post('/history', [MemberController::class, 'storeHistory'])->name('history.store');
});

// Full user management is restricted to admins.
Route::resource('users', UserController::class)->except('show')->middleware(['auth', 'admin']);
