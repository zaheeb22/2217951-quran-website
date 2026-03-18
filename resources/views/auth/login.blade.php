{{-- Login page for authentication before accessing protected areas. --}}
@extends('layouts.app')

@section('content')
    <div class="row justify-content-center fade-up">
        <div class="col-12 col-md-8 col-lg-5">
            <section class="glass-card p-4 p-lg-5">
                <h1 class="h2 fw-bold mb-2">Sign In</h1>
                <p class="q-muted mb-4">Access your account dashboard and personal Quran tools.</p>

                <form method="POST" action="{{ route('login.attempt') }}" class="d-grid gap-3">
                    @csrf

                    <div>
                        <label for="email" class="form-label fw-semibold">Email</label>
                        <input id="email" name="email" type="email" class="form-control" value="{{ old('email') }}" required>
                    </div>

                    <div>
                        <label for="password" class="form-label fw-semibold">Password</label>
                        <input id="password" name="password" type="password" class="form-control" required>
                    </div>

                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="remember" value="1" id="remember">
                        <label class="form-check-label q-muted" for="remember">Remember me</label>
                    </div>

                    <button type="submit" class="btn q-btn-primary">Sign In</button>
                </form>

                @if ($errors->any())
                    <div class="alert alert-danger mt-4 mb-0">
                        <ul class="mb-0 ps-3">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </section>
        </div>
    </div>
@endsection
