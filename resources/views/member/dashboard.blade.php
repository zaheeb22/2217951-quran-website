{{-- Member dashboard: personal preferences, favorites, bookmarks, and history. --}}
@extends('layouts.app')

@section('content')
    <section class="hero-panel mb-4 fade-up">
        <h1 class="display-6 fw-bold mb-2">My Account</h1>
        <p class="q-muted mb-0">Your private space for preferences, favorites, bookmarks, and recitation history.</p>
    </section>

    <div class="row g-4">
        <div class="col-12">
            <section class="glass-card p-4 fade-up">
                <h2 class="h4 fw-semibold mb-3">Personal Preferences</h2>
                <form method="POST" action="{{ route('me.preferences.update') }}" class="row g-3">
                    @csrf
                    <div class="col-lg-6">
                        <label for="default_reciter_identifier" class="form-label fw-semibold">Default Reciter</label>
                        <select id="default_reciter_identifier" name="default_reciter_identifier" class="form-select">
                            <option value="">No default</option>
                            @foreach ($reciters as $reciter)
                                <option value="{{ $reciter->identifier }}" @selected(optional($preference)->default_reciter_identifier === $reciter->identifier)>
                                    {{ $reciter->name }} ({{ $reciter->identifier }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4 col-lg-2">
                        <label for="prayer_method" class="form-label fw-semibold">Prayer Method</label>
                        <input id="prayer_method" name="prayer_method" type="number" class="form-control" min="1" max="25" value="{{ old('prayer_method', optional($preference)->prayer_method ?? 2) }}">
                    </div>
                    <div class="col-md-4 col-lg-2">
                        <label for="latitude" class="form-label fw-semibold">Latitude</label>
                        <input id="latitude" name="latitude" type="number" step="0.0000001" class="form-control" value="{{ old('latitude', optional($preference)->latitude) }}">
                    </div>
                    <div class="col-md-4 col-lg-2">
                        <label for="longitude" class="form-label fw-semibold">Longitude</label>
                        <input id="longitude" name="longitude" type="number" step="0.0000001" class="form-control" value="{{ old('longitude', optional($preference)->longitude) }}">
                    </div>
                    <div class="col-12">
                        <button class="btn q-btn-primary" type="submit">Save Preferences</button>
                    </div>
                </form>
            </section>
        </div>

        <div class="col-12 col-xl-6">
            <section class="glass-card p-4 h-100 fade-up">
                <h2 class="h4 fw-semibold mb-3">Favorite Surahs</h2>
                <form method="POST" action="{{ route('me.favorites.surahs.store') }}" class="row g-2 align-items-end mb-3">
                    @csrf
                    <div class="col-8">
                        <label for="fav_surah_number" class="form-label fw-semibold">Surah</label>
                        <select id="fav_surah_number" name="surah_number" class="form-select" required>
                            @foreach ($surahs as $surah)
                                <option value="{{ $surah->number }}">{{ $surah->number }}. {{ $surah->name_en }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-4 d-grid">
                        <button class="btn btn-outline-success" type="submit">Add</button>
                    </div>
                </form>

                <div class="d-grid gap-2">
                    @forelse ($favoriteSurahs as $favorite)
                        <article class="card border-success-subtle">
                            <div class="card-body d-flex justify-content-between align-items-center py-2">
                                <div>Surah {{ $favorite->surah_number }}</div>
                                <form method="POST" action="{{ route('me.favorites.surahs.delete', $favorite) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger btn-sm">Remove</button>
                                </form>
                            </div>
                        </article>
                    @empty
                        <div class="text-secondary">No favorite surahs yet.</div>
                    @endforelse
                </div>
            </section>
        </div>

        <div class="col-12 col-xl-6">
            <section class="glass-card p-4 h-100 fade-up">
                <h2 class="h4 fw-semibold mb-3">Favorite Ayahs</h2>
                <form method="POST" action="{{ route('me.favorites.ayahs.store') }}" class="row g-2 align-items-end mb-3">
                    @csrf
                    <div class="col-4">
                        <label for="fav_ayah_surah" class="form-label fw-semibold">Surah</label>
                        <input id="fav_ayah_surah" name="surah_number" type="number" class="form-control" min="1" max="114" required>
                    </div>
                    <div class="col-4">
                        <label for="fav_ayah_number" class="form-label fw-semibold">Ayah</label>
                        <input id="fav_ayah_number" name="ayah_number" type="number" class="form-control" min="1" max="286" required>
                    </div>
                    <div class="col-4 d-grid">
                        <button class="btn btn-outline-success" type="submit">Add</button>
                    </div>
                </form>

                <div class="d-grid gap-2">
                    @forelse ($favoriteAyahs as $favorite)
                        <article class="card border-success-subtle">
                            <div class="card-body d-flex justify-content-between align-items-center py-2">
                                <div>Surah {{ $favorite->surah_number }}, Ayah {{ $favorite->ayah_number }}</div>
                                <form method="POST" action="{{ route('me.favorites.ayahs.delete', $favorite) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger btn-sm">Remove</button>
                                </form>
                            </div>
                        </article>
                    @empty
                        <div class="text-secondary">No favorite ayahs yet.</div>
                    @endforelse
                </div>
            </section>
        </div>

        <div class="col-12">
            <section class="glass-card p-4 fade-up">
                <h2 class="h4 fw-semibold mb-3">Ayah Bookmarks + Notes</h2>
                <form method="POST" action="{{ route('me.bookmarks.store') }}" class="row g-2 align-items-end mb-3">
                    @csrf
                    <div class="col-md-2">
                        <label for="bookmark_surah" class="form-label fw-semibold">Surah</label>
                        <input id="bookmark_surah" name="surah_number" type="number" class="form-control" min="1" max="114" required>
                    </div>
                    <div class="col-md-2">
                        <label for="bookmark_ayah" class="form-label fw-semibold">Ayah</label>
                        <input id="bookmark_ayah" name="ayah_number" type="number" class="form-control" min="1" max="286" required>
                    </div>
                    <div class="col-md-6">
                        <label for="bookmark_note" class="form-label fw-semibold">Note</label>
                        <input id="bookmark_note" name="note" type="text" class="form-control" placeholder="Write reflection or reminder...">
                    </div>
                    <div class="col-md-2 d-grid">
                        <button class="btn q-btn-primary" type="submit">Save</button>
                    </div>
                </form>

                <div class="d-grid gap-2">
                    @forelse ($bookmarks as $bookmark)
                        <article class="card border-success-subtle">
                            <div class="card-body d-flex justify-content-between align-items-start gap-2 py-2">
                                <div>
                                    <div class="fw-semibold">Surah {{ $bookmark->surah_number }}, Ayah {{ $bookmark->ayah_number }}</div>
                                    <div class="q-muted">{{ $bookmark->note ?: 'No note.' }}</div>
                                </div>
                                <form method="POST" action="{{ route('me.bookmarks.delete', $bookmark) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger btn-sm">Delete</button>
                                </form>
                            </div>
                        </article>
                    @empty
                        <div class="text-secondary">No bookmarks yet.</div>
                    @endforelse
                </div>
            </section>
        </div>

        <div class="col-12">
            <section class="glass-card p-4 fade-up">
                <h2 class="h4 fw-semibold mb-2">Recently Played Recitations</h2>
                <p class="q-muted">Automatically updated when you load recitations on the Live Quran page.</p>
                <div class="d-grid gap-2">
                    @forelse ($history as $item)
                        <article class="card border-success-subtle">
                            <div class="card-body d-flex justify-content-between align-items-center flex-wrap gap-2 py-2">
                                <div>
                                    <div class="fw-semibold">Surah {{ $item->surah_number }} ({{ $item->ayahs_count }} ayah files)</div>
                                    <div class="q-muted">Reciter: {{ $item->edition_identifier }}</div>
                                </div>
                                <div class="q-muted">{{ optional($item->played_at)->format('Y-m-d H:i') }}</div>
                            </div>
                        </article>
                    @empty
                        <div class="text-secondary">No playback history yet.</div>
                    @endforelse
                </div>
            </section>
        </div>
    </div>

    @if ($errors->any())
        <section class="glass-card p-4 mt-4">
            <h3 class="h5 fw-semibold">Validation Errors</h3>
            <ul class="mb-0 text-danger">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </section>
    @endif
@endsection
