<?php

namespace App\Http\Controllers;

use App\Models\Reciter;
use App\Models\Surah;
use App\Models\UserAyahBookmark;
use App\Models\UserFavoriteAyah;
use App\Models\UserFavoriteSurah;
use App\Models\UserPreference;
use App\Models\UserRecitationHistory;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class MemberController extends Controller
{
    // Displays the logged-in user's private dashboard.
    public function dashboard(): View
    {
        $user = Auth::user();

        return view('member.dashboard', [
            'preference' => $user->preference,
            'favoriteSurahs' => $user->favoriteSurahs()->orderBy('surah_number')->get(),
            'favoriteAyahs' => $user->favoriteAyahs()->orderBy('surah_number')->orderBy('ayah_number')->get(),
            'bookmarks' => $user->ayahBookmarks()->latest()->get(),
            'history' => $user->recitationHistories()->latest('played_at')->limit(20)->get(),
            'reciters' => Reciter::query()->whereNotNull('identifier')->orderBy('name')->limit(150)->get(),
            'surahs' => Surah::query()->orderBy('number')->get(['number', 'name_en']),
        ]);
    }

    // Saves personal defaults like reciter, prayer method, and location.
    public function updatePreferences(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'default_reciter_identifier' => ['nullable', 'string', 'max:100'],
            'prayer_method' => ['required', 'integer', 'min:1', 'max:25'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
        ]);

        UserPreference::query()->updateOrCreate(
            ['user_id' => Auth::id()],
            $data
        );

        return back()->with('status', 'Preferences updated.');
    }

    // Adds one surah to the user's favorites.
    public function addFavoriteSurah(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'surah_number' => ['required', 'integer', 'min:1', 'max:114'],
        ]);

        UserFavoriteSurah::query()->firstOrCreate([
            'user_id' => Auth::id(),
            'surah_number' => $data['surah_number'],
        ]);

        return back()->with('status', 'Favorite surah added.');
    }

    // Removes a favorite surah owned by the current user.
    public function removeFavoriteSurah(UserFavoriteSurah $favorite): RedirectResponse
    {
        if ($favorite->user_id !== Auth::id()) {
            abort(403);
        }

        $favorite->delete();

        return back()->with('status', 'Favorite surah removed.');
    }

    // Adds one ayah to the user's favorites.
    public function addFavoriteAyah(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'surah_number' => ['required', 'integer', 'min:1', 'max:114'],
            'ayah_number' => ['required', 'integer', 'min:1', 'max:286'],
        ]);

        UserFavoriteAyah::query()->firstOrCreate([
            'user_id' => Auth::id(),
            'surah_number' => $data['surah_number'],
            'ayah_number' => $data['ayah_number'],
        ]);

        return back()->with('status', 'Favorite ayah added.');
    }

    // Removes a favorite ayah owned by the current user.
    public function removeFavoriteAyah(UserFavoriteAyah $favorite): RedirectResponse
    {
        if ($favorite->user_id !== Auth::id()) {
            abort(403);
        }

        $favorite->delete();

        return back()->with('status', 'Favorite ayah removed.');
    }

    // Creates or updates a bookmark note for a specific ayah.
    public function upsertBookmark(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'surah_number' => ['required', 'integer', 'min:1', 'max:114'],
            'ayah_number' => ['required', 'integer', 'min:1', 'max:286'],
            'note' => ['nullable', 'string', 'max:2000'],
        ]);

        UserAyahBookmark::query()->updateOrCreate(
            [
                'user_id' => Auth::id(),
                'surah_number' => $data['surah_number'],
                'ayah_number' => $data['ayah_number'],
            ],
            [
                'note' => $data['note'] ?? null,
            ]
        );

        return back()->with('status', 'Bookmark saved.');
    }

    // Deletes a bookmark owned by the current user.
    public function removeBookmark(UserAyahBookmark $bookmark): RedirectResponse
    {
        if ($bookmark->user_id !== Auth::id()) {
            abort(403);
        }

        $bookmark->delete();

        return back()->with('status', 'Bookmark removed.');
    }

    // Stores lightweight playback history from the live page.
    public function storeHistory(Request $request): JsonResponse
    {
        $data = $request->validate([
            'edition_identifier' => ['required', 'string', 'max:100'],
            'surah_number' => ['required', 'integer', 'min:1', 'max:114'],
            'ayahs_count' => ['nullable', 'integer', 'min:0', 'max:400'],
        ]);

        UserRecitationHistory::query()->create([
            'user_id' => Auth::id(),
            'edition_identifier' => $data['edition_identifier'],
            'surah_number' => $data['surah_number'],
            'ayahs_count' => (int) ($data['ayahs_count'] ?? 0),
            'played_at' => now(),
        ]);

        return response()->json(['ok' => true]);
    }
}
