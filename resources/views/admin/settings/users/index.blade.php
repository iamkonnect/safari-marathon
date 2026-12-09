@extends('admin.layout')

@section('title', 'User roles & users')

@section('admin-content')
<header class="admin-page-heading">
    <h1>User roles &amp; users</h1>
    <p><a href="{{ route('admin.settings.index') }}">Settings</a> · Only active super administrators can access this backend.</p>
</header>

<div class="admin-table-toolbar">
    <a class="btn" href="{{ route('admin.settings.users.create') }}">Add user</a>
</div>

<section class="admin-table-card">
    <div class="admin-table-wrap">
        <table>
            <thead><tr><th>Name</th><th>Email</th><th>Role</th><th>Status</th><th>Added</th><th></th></tr></thead>
            <tbody>
                @forelse ($users as $user)
                    <tr>
                        <td>{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>
                        <td>{{ $user->role->label() }}</td>
                        <td>{{ $user->active ? 'Active' : 'Inactive' }}</td>
                        <td>{{ $user->created_at?->format('M j, Y') ?? '—' }}</td>
                        <td><a href="{{ route('admin.settings.users.edit', $user) }}">Edit</a></td>
                    </tr>
                @empty
                    <tr><td colspan="6">No users found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="admin-pagination">{{ $users->links() }}</div>
</section>

<section class="admin-role-list">
    <h2>Available roles</h2>
    <ul>
        @foreach ($roles as $role)
            <li><strong>{{ $role->label() }}</strong></li>
        @endforeach
    </ul>
</section>
@endsection
