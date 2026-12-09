@extends('admin.layout')

@section('title', $requirement->exists ? 'Edit requirement' : 'Add requirement')

@section('admin-content')
<header class="admin-page-heading">
    <h1>{{ $requirement->exists ? 'Edit requirement' : 'Add requirement' }}</h1>
    <p><a href="{{ route('admin.requirements.index') }}">Back to requirements</a></p>
</header>

<form method="POST" action="{{ $requirement->exists ? route('admin.requirements.update', $requirement) : route('admin.requirements.store') }}" class="card admin-form-card">
    @csrf
    @if ($requirement->exists)
        @method('PUT')
    @endif

    <label for="title">Requirement title</label>
    <input id="title" name="title" value="{{ old('title', $requirement->title) }}" maxlength="255" required>

    <label for="details">Details</label>
    <textarea id="details" name="details" maxlength="5000" required>{{ old('details', $requirement->details) }}</textarea>

    <label for="category">Category</label>
    <select id="category" name="category" required>
        <option value="runner" @selected(old('category', $requirement->category) === 'runner')>Runner</option>
        <option value="event" @selected(old('category', $requirement->category) === 'event')>Event</option>
    </select>

    <label for="sort">Display order</label>
    <input id="sort" name="sort" type="number" min="0" max="65535" value="{{ old('sort', $requirement->sort ?? 0) }}" required>

    <input type="hidden" name="active" value="0">
    <label class="admin-checkbox-label"><input type="checkbox" name="active" value="1" @checked(old('active', $requirement->active))> Active</label>

    <p class="admin-form-actions">
        <button class="btn" type="submit">Save requirement</button>
        <a href="{{ route('admin.requirements.index') }}">Cancel</a>
    </p>
</form>
@endsection
