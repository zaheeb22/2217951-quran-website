{{-- Home page: hero, geolocation prayer times, and featured surahs. --}}
@extends('layouts.app')

@section('content')
    <section class="hero-panel mb-4 fade-up">
        <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-end gap-3">
            <div>
                <h1 class="display-6 fw-bold mb-2">Read, Search, and Listen to the Quran</h1>
                <p class="q-muted mb-0">A modern Quran experience with live recitation, smart search, and prayer-time guidance.</p>
            </div>
            <div class="d-flex gap-2 flex-wrap fade-up-delay">
                <a href="{{ route('search.page') }}" class="btn q-btn-primary">Explore Search</a>
                <a href="{{ route('live.page') }}" class="btn btn-outline-success">Open Live Quran</a>
            </div>
        </div>
    </section>

    <section class="glass-card p-4 mb-4 fade-up">
        <h2 class="h4 fw-semibold mb-2">Prayer Times Near You</h2>
        <p class="q-muted mb-3">Use location to load prayer times. Click any prayer for meaning and practical participation steps.</p>

        <div class="d-flex gap-2 flex-wrap mb-3">
            <button id="home-geo-btn" type="button" class="btn q-btn-primary pulse-soft">Load My Prayer Times</button>
            <button id="home-geo-retry" type="button" class="btn btn-outline-secondary">Retry</button>
        </div>

        <p id="home-prayer-status" class="q-muted mb-3">Prayer times not loaded yet.</p>

        <div id="home-prayer-grid" class="row g-2 mb-3"></div>

        <article id="home-prayer-detail" class="card border-success-subtle" style="display:none;">
            <div class="card-body">
                <h3 id="home-prayer-detail-title" class="h5 fw-semibold"></h3>
                <p id="home-prayer-detail-meaning" class="q-muted mb-2"></p>
                <p id="home-prayer-detail-participate" class="q-muted mb-0"></p>
            </div>
        </article>
    </section>

    <section class="glass-card p-4 fade-up">
        <h2 class="h4 fw-semibold mb-3">Featured Surahs</h2>
        <div class="row g-3">
            @foreach ($featuredSurahs as $surah)
                <div class="col-12 col-md-6 col-lg-4">
                    <article class="card h-100 border-success-subtle">
                        <div class="card-body">
                            <div class="fw-semibold">{{ $surah['number'] }}. {{ $surah['name'] }}</div>
                            <div class="text-secondary small mt-1">{{ $surah['ayahs'] }} ayahs</div>
                        </div>
                    </article>
                </div>
            @endforeach
        </div>
    </section>

    <script>
        // Frontend logic for loading prayer times and showing prayer explanations.
        const homeGeoBtn = document.getElementById('home-geo-btn');
        const homeGeoRetry = document.getElementById('home-geo-retry');
        const homePrayerStatus = document.getElementById('home-prayer-status');
        const homePrayerGrid = document.getElementById('home-prayer-grid');
        const homePrayerDetail = document.getElementById('home-prayer-detail');
        const homePrayerDetailTitle = document.getElementById('home-prayer-detail-title');
        const homePrayerDetailMeaning = document.getElementById('home-prayer-detail-meaning');
        const homePrayerDetailParticipate = document.getElementById('home-prayer-detail-participate');

        const homeStorageKeys = {
            lat: 'home_prayer_lat',
            lon: 'home_prayer_lon',
        };

        const prayerGuides = {
            Fajr: {
                meaning: 'Fajr is the dawn prayer, offered before sunrise. It begins the spiritual day with remembrance.',
                participate: 'Wake up before sunrise, perform wudu, pray 2 fard rakah (plus sunnah if possible), and make short dua after prayer.'
            },
            Sunrise: {
                meaning: 'Sunrise marks the end of Fajr time; this is not a mandatory prayer window.',
                participate: 'Use this time for dhikr, Quran recitation, or to prepare for the next obligatory prayer at Dhuhr.'
            },
            Dhuhr: {
                meaning: 'Dhuhr is the midday prayer after the sun passes its zenith.',
                participate: 'Pause your daily routine, make wudu, pray 4 fard rakah (with sunnah as you can), and renew intention for the day.'
            },
            Asr: {
                meaning: 'Asr is the late afternoon prayer and a reminder before evening.',
                participate: 'Pray 4 fard rakah on time, especially before sunset, and keep focus with brief Quran or dhikr after salah.'
            },
            Maghrib: {
                meaning: 'Maghrib starts immediately after sunset and marks transition into the evening.',
                participate: 'Pray 3 fard rakah soon after adhan, then make dua and spend a few minutes in gratitude and reflection.'
            },
            Isha: {
                meaning: 'Isha is the night prayer and closes the daily cycle of obligatory prayers.',
                participate: 'Pray 4 fard rakah (plus sunnah/witr when possible), review your day, and end with repentance and dua.'
            },
        };

        const setPrayerStatus = (text, isError = false) => {
            homePrayerStatus.textContent = text;
            homePrayerStatus.classList.toggle('text-danger', isError);
            homePrayerStatus.classList.toggle('q-muted', !isError);
        };

        const renderPrayerExplanation = (prayerName, time) => {
            const guide = prayerGuides[prayerName];
            if (!guide) {
                return;
            }

            homePrayerDetail.style.display = 'block';
            homePrayerDetailTitle.textContent = `${prayerName} (${time})`;
            homePrayerDetailMeaning.textContent = `Meaning: ${guide.meaning}`;
            homePrayerDetailParticipate.textContent = `How to participate: ${guide.participate}`;
        };

        const renderPrayerCards = (timings) => {
            const names = ['Fajr', 'Sunrise', 'Dhuhr', 'Asr', 'Maghrib', 'Isha'];

            homePrayerGrid.innerHTML = names.map((name) => {
                const time = timings[name] || '--:--';
                return `
                    <div class="col-6 col-md-4 col-lg-2">
                        <button type="button" data-prayer-name="${name}" data-prayer-time="${time}" class="btn btn-outline-success w-100 text-start h-100">
                            <div class="fw-semibold">${name}</div>
                            <div class="small">${time}</div>
                        </button>
                    </div>
                `;
            }).join('');

            homePrayerGrid.querySelectorAll('[data-prayer-name]').forEach((btn) => {
                btn.addEventListener('click', () => {
                    const prayerName = btn.getAttribute('data-prayer-name') || '';
                    const prayerTime = btn.getAttribute('data-prayer-time') || '--:--';
                    renderPrayerExplanation(prayerName, prayerTime);
                });
            });
        };

        const loadPrayerTimes = async (latitude, longitude) => {
            setPrayerStatus('Loading prayer times...');
            homePrayerGrid.innerHTML = '';

            try {
                const response = await fetch(`/api/prayer/timings?latitude=${encodeURIComponent(latitude)}&longitude=${encodeURIComponent(longitude)}`);
                const payload = await response.json();

                if (!response.ok || !payload.timings) {
                    setPrayerStatus(payload.message || 'Unable to load prayer times.', true);
                    return;
                }

                localStorage.setItem(homeStorageKeys.lat, String(latitude));
                localStorage.setItem(homeStorageKeys.lon, String(longitude));

                renderPrayerCards(payload.timings);
                setPrayerStatus(`Prayer times loaded for ${payload.date} (Hijri ${payload.hijri}).`);
                renderPrayerExplanation('Fajr', payload.timings.Fajr || '--:--');
            } catch (_) {
                setPrayerStatus('Network error while loading prayer times.', true);
            }
        };

        const loadWithBrowserLocation = () => {
            if (!navigator.geolocation) {
                setPrayerStatus('Geolocation is not supported in your browser.', true);
                return;
            }

            setPrayerStatus('Getting your location...');
            navigator.geolocation.getCurrentPosition(
                (position) => {
                    loadPrayerTimes(position.coords.latitude, position.coords.longitude);
                },
                (error) => {
                    setPrayerStatus(`Location error: ${error.message}`, true);
                },
                { enableHighAccuracy: true, timeout: 10000 }
            );
        };

        homeGeoBtn.addEventListener('click', loadWithBrowserLocation);
        homeGeoRetry.addEventListener('click', () => {
            const lat = localStorage.getItem(homeStorageKeys.lat);
            const lon = localStorage.getItem(homeStorageKeys.lon);

            if (lat && lon) {
                loadPrayerTimes(lat, lon);
                return;
            }

            loadWithBrowserLocation();
        });

        (() => {
            const lat = localStorage.getItem(homeStorageKeys.lat);
            const lon = localStorage.getItem(homeStorageKeys.lon);
            if (lat && lon) {
                loadPrayerTimes(lat, lon);
            }
        })();
    </script>
@endsection
