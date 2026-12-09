@extends('admin.layout')

@section('title', $user->exists ? 'Edit user' : 'Add user')

@section('admin-content')
<header class="admin-page-heading">
    <h1>{{ $user->exists ? 'Edit user' : 'Add user' }}</h1>
    <p><a href="{{ route('admin.settings.users.index') }}">Back to users</a></p>
</header>

<form method="POST" action="{{ $user->exists ? route('admin.settings.users.update', $user) : route('admin.settings.users.store') }}" class="card admin-form-card">
    @csrf
    @if ($user->exists)
        @method('PUT')
    @endif

    <label for="name">Name</label>
    <input id="name" name="name" value="{{ old('name', $user->name) }}" maxlength="255" required>

    <label for="email">Email</label>
    <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" maxlength="255" required>

    <label for="role">Role</label>
    <select id="role" name="role" required>
        @foreach ($roles as $role)
            <option value="{{ $role->value }}" @selected(old('role', $user->role?->value) === $role->value)>{{ $role->label() }}</option>
        @endforeach
    </select>

    @unless ($user->exists)
        <label for="password">Initial password (at least 12 characters)</label>
        <input id="password" name="password" type="password" autocomplete="new-password" minlength="12" required>
        <label for="password_confirmation">Confirm password</label>
        <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" required>
    @endunless

    <input type="hidden" name="active" value="0">
    <label class="admin-checkbox-label"><input type="checkbox" name="active" value="1" @checked(old('active', $user->active ?? true))> Active</label>

    <p class="admin-form-actions">
        <button class="btn" type="submit">Save user</button>
        <a href="{{ route('admin.settings.users.index') }}">Cancel</a>
    </p>
</form>
@endsection
