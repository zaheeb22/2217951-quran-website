{{-- Search page: AJAX search with suggestions, retry, and result cards. --}}
@extends('layouts.app')

@section('content')
    <section class="hero-panel mb-4 fade-up">
        <h1 class="display-6 fw-bold mb-2">Quran Search</h1>
        <p class="q-muted mb-0">Fast AJAX search with smart suggestions and instant result cards.</p>
    </section>

    <section class="glass-card p-4 fade-up">
        <label for="quran-search" class="form-label fw-semibold">Search Query</label>
        <div class="input-group input-group-lg">
            <span class="input-group-text">Q</span>
            <input id="quran-search" type="text" class="form-control" placeholder="Example: mercy, peace, الرحمن" autocomplete="off">
        </div>

        <div id="suggestions" class="d-flex flex-wrap gap-2 mt-3"></div>
        <div class="d-flex flex-wrap align-items-center gap-2 mt-3">
            <p id="search-meta" class="q-muted mb-0">Type at least 2 characters.</p>
            <button id="retry-btn" class="btn btn-outline-secondary btn-sm" type="button" style="display:none;">Retry</button>
        </div>
    </section>

    <section id="results" class="mt-4 d-grid gap-3"></section>

    <script>
        // Frontend search behavior: debounce, suggestions, and cancellable requests.
        const input = document.getElementById('quran-search');
        const resultsEl = document.getElementById('results');
        const metaEl = document.getElementById('search-meta');
        const suggestionsEl = document.getElementById('suggestions');
        const retryBtn = document.getElementById('retry-btn');

        let searchTimer = null;
        let suggestTimer = null;
        let lastQuery = '';
        let controller = null;

        const escapeHtml = (unsafe) => {
            const div = document.createElement('div');
            div.textContent = unsafe ?? '';
            return div.innerHTML;
        };

        const setMeta = (text, isError = false) => {
            metaEl.textContent = text;
            metaEl.classList.toggle('text-danger', isError);
            metaEl.classList.toggle('q-muted', !isError);
        };

        const renderResults = (payload) => {
            if (!payload.results || payload.results.length === 0) {
                resultsEl.innerHTML = '';
                setMeta(payload.message || `No results found for "${payload.query}".`);
                return;
            }

            setMeta(`${payload.count} result(s) from ${String(payload.source || 'unknown').replace('_', ' ')}`);

            resultsEl.innerHTML = payload.results.map((item) => `
                <article class="glass-card p-3">
                    <div class="fw-semibold mb-1">
                        Surah ${escapeHtml(String(item.surah_number))}: ${escapeHtml(item.surah_name)} - Ayah ${escapeHtml(String(item.ayah_number))}
                    </div>
                    <div class="fs-5 mb-2" dir="rtl" style="text-align:right;">${escapeHtml(item.text_ar ?? '')}</div>
                    <div class="q-muted">${escapeHtml(item.text_en ?? '')}</div>
                </article>
            `).join('');
        };

        const renderSuggestions = (items) => {
            if (!items.length) {
                suggestionsEl.innerHTML = '';
                return;
            }

            suggestionsEl.innerHTML = items.map((item) => `
                <button type="button" class="btn btn-outline-success btn-sm" data-suggestion="${escapeHtml(item)}">
                    ${escapeHtml(item)}
                </button>
            `).join('');

            suggestionsEl.querySelectorAll('[data-suggestion]').forEach((btn) => {
                btn.addEventListener('click', () => {
                    input.value = btn.getAttribute('data-suggestion') || '';
                    runSearch();
                });
            });
        };

        const loadSuggestions = async () => {
            const q = input.value.trim();
            if (q.length < 1) {
                suggestionsEl.innerHTML = '';
                return;
            }

            try {
                const response = await fetch(`/api/quran/suggest?q=${encodeURIComponent(q)}`);
                const payload = await response.json();
                renderSuggestions(payload.suggestions || []);
            } catch (_) {
                suggestionsEl.innerHTML = '';
            }
        };

        const runSearch = async () => {
            const q = input.value.trim();
            lastQuery = q;
            retryBtn.style.display = 'none';

            if (q.length < 2) {
                resultsEl.innerHTML = '';
                setMeta('Type at least 2 characters.');
                return;
            }

            if (controller) {
                controller.abort();
            }
            controller = new AbortController();

            setMeta('Searching...');

            try {
                const response = await fetch(`/api/quran/search?q=${encodeURIComponent(q)}`, {
                    signal: controller.signal,
                });
                const payload = await response.json();
                renderResults(payload);
            } catch (error) {
                if (error.name === 'AbortError') {
                    return;
                }
                setMeta('Search failed. Please retry.', true);
                retryBtn.style.display = 'inline-block';
                resultsEl.innerHTML = '';
            }
        };

        retryBtn.addEventListener('click', () => {
            if (!lastQuery) {
                return;
            }
            input.value = lastQuery;
            runSearch();
        });

        input.addEventListener('input', () => {
            clearTimeout(searchTimer);
            clearTimeout(suggestTimer);
            searchTimer = setTimeout(runSearch, 260);
            suggestTimer = setTimeout(loadSuggestions, 160);
        });
    </script>
@endsection
