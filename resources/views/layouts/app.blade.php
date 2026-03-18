<!DOCTYPE html>
{{-- Shared layout: Bootstrap theme, navbar, flash messages, and common footer. --}}
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Quran') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <style>
        :root {
            --q-primary: #0f766e;
            --q-primary-strong: #0a5b56;
            --q-ink: #1a2a2a;
            --q-muted: #5b7171;
            --q-surface: rgba(255, 255, 255, 0.78);
            --q-line: rgba(12, 83, 76, 0.18);
        }

        body {
            min-height: 100vh;
            font-family: "Segoe UI", "Inter", Tahoma, sans-serif;
            color: var(--q-ink);
            background:
                radial-gradient(circle at 10% 0%, rgba(16, 185, 129, 0.22), transparent 35%),
                radial-gradient(circle at 100% 12%, rgba(20, 184, 166, 0.18), transparent 32%),
                linear-gradient(135deg, #f4faf7 0%, #e9f5f2 45%, #f6fbfa 100%);
            background-attachment: fixed;
        }

        .navbar-glass {
            background: rgba(255, 255, 255, 0.74);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid var(--q-line);
        }

        .brand-mark {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-weight: 700;
            background: linear-gradient(135deg, #14b8a6, #0f766e);
            box-shadow: 0 10px 24px rgba(15, 118, 110, 0.32);
        }

        .app-shell {
            padding-top: 92px;
            padding-bottom: 48px;
        }

        .glass-card {
            border: 1px solid var(--q-line);
            background: var(--q-surface);
            box-shadow: 0 18px 42px rgba(14, 88, 83, 0.12);
            backdrop-filter: blur(6px);
            border-radius: 1rem;
        }

        .hero-panel {
            border: 1px solid var(--q-line);
            border-radius: 1rem;
            background:
                linear-gradient(130deg, rgba(15, 118, 110, 0.06), rgba(20, 184, 166, 0.03));
            padding: clamp(1.1rem, 2vw, 1.8rem);
        }

        .q-btn-primary {
            --bs-btn-bg: var(--q-primary);
            --bs-btn-border-color: var(--q-primary);
            --bs-btn-hover-bg: var(--q-primary-strong);
            --bs-btn-hover-border-color: var(--q-primary-strong);
            --bs-btn-active-bg: var(--q-primary-strong);
            --bs-btn-active-border-color: var(--q-primary-strong);
            --bs-btn-color: #fff;
        }

        .q-muted { color: var(--q-muted) !important; }

        .fade-up {
            animation: fadeUp .6s ease forwards;
        }

        .fade-up-delay {
            opacity: 0;
            animation: fadeUp .7s ease .14s forwards;
        }

        .pulse-soft {
            animation: pulseSoft 2.5s ease-in-out infinite;
        }

        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(12px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes pulseSoft {
            0%, 100% { box-shadow: 0 0 0 0 rgba(20, 184, 166, 0.28); }
            50% { box-shadow: 0 0 0 14px rgba(20, 184, 166, 0); }
        }

        .app-footer {
            margin-top: 2rem;
            border-top: 1px solid var(--q-line);
            color: var(--q-muted);
        }
    </style>
</head>
<body>
    {{-- Main site navigation --}}
    <nav class="navbar navbar-expand-lg navbar-glass fixed-top">
        <div class="container py-1">
            <a class="navbar-brand d-flex align-items-center gap-2" href="{{ route('home') }}">
                <span class="brand-mark">Q</span>
                <span class="fw-semibold">Quran Web</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-1">
                    <li class="nav-item"><a class="nav-link" href="{{ route('home') }}">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('search.page') }}">Search</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('live.page') }}">Live Quran</a></li>
                    @auth
                        <li class="nav-item"><a class="nav-link" href="{{ route('me.dashboard') }}">My Account</a></li>
                        @if (auth()->user()->isAdmin())
                            <li class="nav-item"><a class="nav-link" href="{{ route('users.index') }}">Users</a></li>
                        @endif
                        <li class="nav-item">
                            <form method="POST" action="{{ route('logout') }}" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-sm q-btn-primary ms-lg-2">Logout</button>
                            </form>
                        </li>
                    @else
                        <li class="nav-item"><a class="btn btn-sm q-btn-primary ms-lg-2" href="{{ route('login') }}">Login</a></li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    {{-- Page content placeholder --}}
    <main class="app-shell">
        <div class="container">
            @if (session('status'))
                <div class="alert alert-success border-0 glass-card mb-4 fade-up">{{ session('status') }}</div>
            @endif
            @yield('content')
        </div>
    </main>

    <footer class="app-footer py-3">
        <div class="container"></div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>
