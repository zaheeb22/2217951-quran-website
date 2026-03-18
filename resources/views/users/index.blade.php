{{-- Admin-only user list with role management actions. --}}
@extends('layouts.app')

@section('content')
    <section class="hero-panel mb-4 fade-up">
        <h1 class="display-6 fw-bold mb-2">Users Management</h1>
        <p class="q-muted mb-0">Admin-only area for managing platform accounts and roles.</p>
    </section>

    <section class="glass-card p-4 fade-up">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <h2 class="h4 fw-semibold mb-0">All Users</h2>
            <a href="{{ route('users.create') }}" class="btn q-btn-primary">Create User</a>
        </div>

        <div class="mb-3">
            <label for="users-filter" class="form-label fw-semibold">Live Filter</label>
            <input id="users-filter" class="form-control" type="text" placeholder="Filter by name, email, or role...">
        </div>

        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Created</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody id="users-table-body">
                    @forelse ($users as $user)
                        <tr data-user-row data-search="{{ strtolower($user->name.' '.$user->email.' '.$user->role) }}">
                            <td>{{ $user->id }}</td>
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td>
                                <span class="badge {{ $user->role === 'admin' ? 'text-bg-success' : 'text-bg-secondary' }}">
                                    {{ ucfirst($user->role) }}
                                </span>
                            </td>
                            <td>{{ $user->created_at?->format('Y-m-d') }}</td>
                            <td class="d-flex flex-wrap gap-2">
                                <a href="{{ route('users.edit', $user) }}" class="btn btn-outline-success btn-sm">Edit</a>
                                <form method="POST" action="{{ route('users.destroy', $user) }}" onsubmit="return confirm('Delete this user?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger btn-sm">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-secondary">No users found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">{{ $users->links() }}</div>
    </section>

    <script>
        // Client-side quick filter for the users table.
        const usersFilterEl = document.getElementById('users-filter');
        const userRows = Array.from(document.querySelectorAll('[data-user-row]'));

        usersFilterEl?.addEventListener('input', () => {
            const q = usersFilterEl.value.trim().toLowerCase();
            userRows.forEach((row) => {
                const haystack = row.getAttribute('data-search') || '';
                row.style.display = haystack.includes(q) ? '' : 'none';
            });
        });
    </script>
@endsection
