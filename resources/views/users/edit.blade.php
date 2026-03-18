{{-- Admin form to update an existing user account. --}}
@extends('layouts.app')

@section('content')
    <div class="row justify-content-center fade-up">
        <div class="col-12 col-lg-8">
            <section class="glass-card p-4">
                <h1 class="h3 fw-bold mb-2">Edit User #{{ $user->id }}</h1>
                <p class="q-muted mb-4">Update account information, role, and optional password.</p>

                <form method="POST" action="{{ route('users.update', $user) }}" class="row g-3">
                    @csrf
                    @method('PUT')

                    <div class="col-md-6">
                        <label for="name" class="form-label fw-semibold">Name</label>
                        <input id="name" name="name" type="text" class="form-control" value="{{ old('name', $user->name) }}" required>
                    </div>

                    <div class="col-md-6">
                        <label for="email" class="form-label fw-semibold">Email</label>
                        <input id="email" name="email" type="email" class="form-control" value="{{ old('email', $user->email) }}" required>
                    </div>

                    <div class="col-md-6">
                        <label for="password" class="form-label fw-semibold">New Password (optional)</label>
                        <input id="password" name="password" type="password" class="form-control">
                    </div>

                    <div class="col-md-6">
                        <label for="role" class="form-label fw-semibold">Role</label>
                        <select id="role" name="role" class="form-select" required>
                            <option value="member" @selected(old('role', $user->role) === 'member')>Member</option>
                            <option value="admin" @selected(old('role', $user->role) === 'admin')>Admin</option>
                        </select>
                    </div>

                    <div class="col-12 d-flex gap-2 flex-wrap">
                        <button type="submit" class="btn q-btn-primary">Update User</button>
                        <a href="{{ route('users.index') }}" class="btn btn-outline-secondary">Cancel</a>
                    </div>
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
