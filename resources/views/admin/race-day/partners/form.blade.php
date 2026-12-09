@extends('admin.layout')

@section('title', $partner->exists ? 'Edit partner' : 'Add partner')

@section('admin-content')
<header class="admin-page-heading">
    <h1>{{ $partner->exists ? 'Edit partner' : 'Add partner' }}</h1>
    <p><a href="{{ route('admin.race-day.partners.index') }}">Back to partners</a></p>
</header>

<form method="POST" action="{{ $partner->exists ? route('admin.race-day.partners.update', $partner) : route('admin.race-day.partners.store') }}" class="card admin-form-card" enctype="multipart/form-data">
    @csrf
    @if ($partner->exists)
        @method('PUT')
    @endif

    <label for="name">Partner name</label>
    <input id="name" name="name" value="{{ old('name', $partner->name) }}" maxlength="255" required>

    <div class="two">
        <div>
            <label for="contact_name">Contact name</label>
            <input id="contact_name" name="contact_name" value="{{ old('contact_name', $partner->contact_name) }}" maxlength="255">
        </div>
        <div>
            <label for="email">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email', $partner->email) }}" maxlength="255">
        </div>
        <div>
            <label for="phone">Phone</label>
            <input id="phone" name="phone" value="{{ old('phone', $partner->phone) }}" maxlength="40">
        </div>
        <div>
            <label for="website">Website</label>
            <input id="website" name="website" type="url" value="{{ old('website', $partner->website) }}" maxlength="2048">
        </div>
    </div>

    <label for="logo">Partner logo (JPG, PNG, or WebP; max 2 MB)</label>
    <input id="logo" name="logo" type="file" accept=".jpg,.jpeg,.png,.webp">
    @if ($partner->logo_path)
        <div class="admin-partner-logo-management">
            <img class="admin-partner-logo-preview" src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($partner->logo_path) }}" alt="{{ $partner->name }} logo">
            <label class="admin-checkbox-label"><input type="checkbox" name="remove_logo" value="1" @checked(old('remove_logo'))> Remove current logo</label>
        </div>
    @endif

    <label for="description">Notes</label>
    <textarea id="description" name="description" maxlength="10000">{{ old('description', $partner->description) }}</textarea>

    <label for="sort">Display order</label>
    <input id="sort" name="sort" type="number" min="0" max="65535" value="{{ old('sort', $partner->sort ?? 0) }}" required>

    <input type="hidden" name="active" value="0">
    <label class="admin-checkbox-label"><input type="checkbox" name="active" value="1" @checked(old('active', $partner->active))> Active partner</label>

    <p class="admin-form-actions">
        <button class="btn" type="submit">Save partner</button>
        <a href="{{ route('admin.race-day.partners.index') }}">Cancel</a>
    </p>
</form>
@endsection
