{{-- Live page: reciter/surah playback, prayer times, and history logging. --}}
@extends('layouts.app')

@section('content')
    <section class="hero-panel mb-4 fade-up">
        <h1 class="display-6 fw-bold mb-2">Live Quran Audio</h1>
        <p class="q-muted mb-0">Choose any reciter and stream an entire surah with smooth auto-advance playback.</p>
    </section>

    <section class="glass-card p-4 mb-4 fade-up">
        <h2 class="h4 fw-semibold mb-3">Recitation Player</h2>

        <div class="row g-3 mb-3">
            <div class="col-md-6">
                <label for="reciter" class="form-label fw-semibold">Reciter</label>
                <select id="reciter" class="form-select"></select>
            </div>
            <div class="col-md-6">
                <label for="surah" class="form-label fw-semibold">Surah</label>
                <select id="surah" class="form-select"></select>
            </div>
        </div>

        <div class="d-flex flex-wrap gap-2 mb-3">
            <button id="load-btn" class="btn q-btn-primary" type="button">Load Recitation</button>
            <button id="play-btn" class="btn btn-outline-secondary" type="button">Play / Resume</button>
        </div>

        <audio id="player" controls class="w-100"></audio>
        <p id="status" class="q-muted mt-2 mb-0">Loading reciters...</p>
    </section>

    <section class="glass-card p-4 fade-up">
        <h2 class="h4 fw-semibold mb-2">Prayer Times Near You</h2>
        <p class="q-muted mb-3">Uses <code>navigator.geolocation</code> and fetches timings from prayer API.</p>
        <div class="d-flex flex-wrap gap-2 mb-3">
            <button id="geo-btn" class="btn q-btn-primary" type="button">Use My Location</button>
            <button id="geo-retry-btn" class="btn btn-outline-secondary" type="button">Retry</button>
        </div>
        <p id="geo-status" class="q-muted">Location not loaded yet.</p>
        <div id="prayer-times" class="row g-2"></div>
    </section>

    <script>
        // Frontend live-player logic: loads reciters/surahs, streams audio queue, saves history.
        const userDefaults = @json($userDefaults ?? null);
        const isAuthenticated = @json(auth()->check());
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

        const reciterEl = document.getElementById('reciter');
        const surahEl = document.getElementById('surah');
        const loadBtn = document.getElementById('load-btn');
        const playBtn = document.getElementById('play-btn');
        const player = document.getElementById('player');
        const statusEl = document.getElementById('status');
        const geoBtn = document.getElementById('geo-btn');
        const geoRetryBtn = document.getElementById('geo-retry-btn');
        const geoStatusEl = document.getElementById('geo-status');
        const prayerTimesEl = document.getElementById('prayer-times');

        const storageKeys = {
            reciter: 'quran_live_reciter',
            surah: 'quran_live_surah',
            lat: 'quran_geo_lat',
            lon: 'quran_geo_lon',
        };

        let queue = [];
        let currentIndex = 0;

        const setStatus = (text) => { statusEl.textContent = text; };
        const setGeoStatus = (text) => { geoStatusEl.textContent = text; };

        const safeText = (text) => {
            const span = document.createElement('span');
            span.textContent = text ?? '';
            return span.innerHTML;
        };

        const fillSelect = (element, items, valueKey, labelBuilder, selectedValue = null) => {
            element.innerHTML = items.map(item => {
                const value = safeText(String(item[valueKey]));
                const label = safeText(labelBuilder(item));
                const selected = selectedValue && String(item[valueKey]) === String(selectedValue) ? 'selected' : '';
                return `<option value="${value}" ${selected}>${label}</option>`;
            }).join('');
        };

        const renderPrayerTimes = (payload) => {
            const timings = payload.timings || {};
            const names = ['Fajr', 'Sunrise', 'Dhuhr', 'Asr', 'Maghrib', 'Isha'];

            prayerTimesEl.innerHTML = names.map((name) => `
                <div class="col-6 col-md-4 col-lg-2">
                    <article class="card h-100 border-success-subtle">
                        <div class="card-body py-2 px-3">
                            <div class="fw-semibold">${safeText(name)}</div>
                            <div class="q-muted">${safeText(String(timings[name] || '--:--'))}</div>
                        </div>
                    </article>
                </div>
            `).join('');

            setGeoStatus(`Prayer times loaded for ${payload.date} (Hijri ${payload.hijri}).`);
        };

        const loadPrayerTimes = async (latitude, longitude) => {
            setGeoStatus('Loading prayer times...');
            prayerTimesEl.innerHTML = '';

            try {
                const url = `/api/prayer/timings?latitude=${encodeURIComponent(latitude)}&longitude=${encodeURIComponent(longitude)}`;
                const res = await fetch(url);
                const data = await res.json();

                if (!res.ok) {
                    setGeoStatus(data.message || 'Failed to load prayer times.');
                    return;
                }

                localStorage.setItem(storageKeys.lat, String(latitude));
                localStorage.setItem(storageKeys.lon, String(longitude));
                renderPrayerTimes(data);
            } catch (error) {
                setGeoStatus('Network error while loading prayer times.');
            }
        };

        const recordHistory = async (editionIdentifier, surahNumber, ayahsCount) => {
            if (!isAuthenticated) {
                return;
            }

            try {
                await fetch('/me/history', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({
                        edition_identifier: editionIdentifier,
                        surah_number: Number(surahNumber),
                        ayahs_count: Number(ayahsCount || 0),
                    }),
                });
            } catch (_) {
                // Silent failure.
            }
        };

        const loadPrayerTimesFromBrowser = () => {
            if (!navigator.geolocation) {
                setGeoStatus('Geolocation is not supported in this browser.');
                return;
            }

            setGeoStatus('Getting your location...');
            navigator.geolocation.getCurrentPosition(
                (position) => loadPrayerTimes(position.coords.latitude, position.coords.longitude),
                (error) => setGeoStatus(`Location error: ${error.message}`),
                { enableHighAccuracy: true, timeout: 10000 }
            );
        };

        const loadReciters = async () => {
            const res = await fetch('/api/quran/reciters');
            const data = await res.json();
            const reciters = data.reciters || [];
            const savedReciter = localStorage.getItem(storageKeys.reciter) || userDefaults?.default_reciter_identifier || null;
            fillSelect(reciterEl, reciters, 'identifier', (item) => `${item.name} (${item.identifier})`, savedReciter);
            return reciters;
        };

        const loadSurahs = async () => {
            const res = await fetch('/api/quran/surah-catalog');
            const data = await res.json();
            const surahs = data.surahs || [];
            const savedSurah = localStorage.getItem(storageKeys.surah);
            fillSelect(surahEl, surahs, 'number', (item) => `${item.number}. ${item.name} (${item.ayahs} ayahs)`, savedSurah);
            return surahs;
        };

        const playAt = (index) => {
            if (!queue.length || index < 0 || index >= queue.length) {
                setStatus('Recitation completed.');
                return;
            }

            currentIndex = index;
            player.src = queue[currentIndex];
            player.play().catch(() => setStatus('Audio loaded. Click Play / Resume.'));
            setStatus(`Playing ayah ${currentIndex + 1} of ${queue.length}.`);
        };

        player.addEventListener('ended', () => {
            const next = currentIndex + 1;
            if (next < queue.length) {
                playAt(next);
            } else {
                setStatus('Surah completed.');
            }
        });

        reciterEl.addEventListener('change', () => localStorage.setItem(storageKeys.reciter, reciterEl.value));
        surahEl.addEventListener('change', () => localStorage.setItem(storageKeys.surah, surahEl.value));

        const loadRecitation = async () => {
            const edition = reciterEl.value;
            const surah = surahEl.value;

            if (!edition || !surah) {
                setStatus('Please choose both reciter and surah.');
                return;
            }

            setStatus('Loading surah audio...');

            try {
                const url = `/api/quran/surah-audio?edition=${encodeURIComponent(edition)}&surah=${encodeURIComponent(surah)}`;
                const res = await fetch(url);
                const data = await res.json();

                if (!res.ok || !data.audios || !data.audios.length) {
                    setStatus(data.message || 'No audio returned for this selection.');
                    return;
                }

                queue = data.audios;
                currentIndex = 0;
                setStatus(`Loaded ${data.count} ayah audio file(s) for ${data.surah.name}.`);
                recordHistory(edition, surah, data.count);
                playAt(0);
            } catch (error) {
                setStatus('Failed to load recitation. Try another reciter/surah.');
            }
        };

        loadBtn.addEventListener('click', loadRecitation);
        playBtn.addEventListener('click', () => {
            if (!queue.length) {
                setStatus('Load a recitation first.');
                return;
            }
            player.play().catch(() => setStatus('Browser blocked autoplay. Use the player controls.'));
        });

        geoBtn.addEventListener('click', loadPrayerTimesFromBrowser);
        geoRetryBtn.addEventListener('click', () => {
            const lat = localStorage.getItem(storageKeys.lat);
            const lon = localStorage.getItem(storageKeys.lon);
            if (lat && lon) {
                loadPrayerTimes(lat, lon);
                return;
            }
            loadPrayerTimesFromBrowser();
        });

        (async () => {
            try {
                await Promise.all([loadReciters(), loadSurahs()]);
                setStatus('Choose a reciter and surah, then click Load Recitation.');

                const savedLat = localStorage.getItem(storageKeys.lat);
                const savedLon = localStorage.getItem(storageKeys.lon);
                if (savedLat && savedLon) {
                    loadPrayerTimes(savedLat, savedLon);
                } else if (userDefaults?.latitude && userDefaults?.longitude) {
                    loadPrayerTimes(userDefaults.latitude, userDefaults.longitude);
                }
            } catch (error) {
                setStatus('Failed to load API data.');
            }
        })();
    </script>
@endsection
