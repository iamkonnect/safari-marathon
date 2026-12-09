@extends('admin.layout')

@section('title', $event->exists ? 'Edit schedule item' : 'Add schedule item')

@section('admin-content')
<header class="admin-page-heading">
    <h1>{{ $event->exists ? 'Edit schedule item' : 'Add schedule item' }}</h1>
    <p><a href="{{ route('admin.race-day.events.index') }}">Back to schedule</a></p>
</header>

<form method="POST" action="{{ $event->exists ? route('admin.race-day.events.update', $event) : route('admin.race-day.events.store') }}" class="card admin-form-card">
    @csrf
    @if ($event->exists)
        @method('PUT')
    @endif

    <label for="title">Event or activity name</label>
    <input id="title" name="title" value="{{ old('title', $event->title) }}" maxlength="255" required>

    <div class="two">
        <div>
            <label for="starts_at">Date and time</label>
            <input id="starts_at" name="starts_at" type="datetime-local" value="{{ old('starts_at', $event->starts_at?->format('Y-m-d\TH:i')) }}">
        </div>
        <div>
            <label for="location">Location</label>
            <input id="location" name="location" value="{{ old('location', $event->location) }}" maxlength="255">
        </div>
    </div>

    <label for="description">Notes</label>
    <textarea id="description" name="description" maxlength="10000">{{ old('description', $event->description) }}</textarea>

    <label for="sort">Display order</label>
    <input id="sort" name="sort" type="number" min="0" max="65535" value="{{ old('sort', $event->sort ?? 0) }}" required>

    <input type="hidden" name="visible" value="0">
    <label class="admin-checkbox-label"><input type="checkbox" name="visible" value="1" @checked(old('visible', $event->visible))> Visible</label>

    <p class="admin-form-actions">
        <button class="btn" type="submit">Save schedule item</button>
        <a href="{{ route('admin.race-day.events.index') }}">Cancel</a>
    </p>
</form>
@endsection
