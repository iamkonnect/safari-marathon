@extends('admin.layout')

@section('title', $race->exists ? 'Edit race' : 'Add race')

@section('admin-content')
<section class="sp on">
    <h1>{{ $race->exists ? 'Edit race' : 'Add race' }}</h1>
    <p class="sub">Races with existing registrations should be deactivated rather than deleted.</p>

    <form method="POST" action="{{ $race->exists ? route('admin.races.update', $race) : route('admin.races.store') }}" class="card">
        @csrf
        @if ($race->exists)
            @method('PUT')
        @endif

        <label for="name">Race name</label>
        <input id="name" name="name" value="{{ old('name', $race->name) }}" maxlength="255" required>

        <div class="two">
            <div>
                <label for="distance_km">Distance (km)</label>
                <input id="distance_km" name="distance_km" type="number" step="0.1" min="0.1" value="{{ old('distance_km', $race->distance_km) }}" required>
            </div>
            <div>
                <label for="entry_cap">Entry cap (optional)</label>
                <input id="entry_cap" name="entry_cap" type="number" min="1" value="{{ old('entry_cap', $race->entry_cap) }}">
            </div>
            <div>
                <label for="price_tzs">Resident price (TZS)</label>
                <input id="price_tzs" name="price_tzs" type="number" min="0" value="{{ old('price_tzs', $race->price_tzs) }}" required>
            </div>
            <div>
                <label for="price_usd">International price (USD)</label>
                <input id="price_usd" name="price_usd" type="number" min="0" value="{{ old('price_usd', $race->price_usd) }}" required>
            </div>
            <div>
                <label for="sort">Display order</label>
                <input id="sort" name="sort" type="number" min="0" max="65535" value="{{ old('sort', $race->sort ?? 0) }}" required>
            </div>
        </div>

        <input type="hidden" name="active" value="0">
        <label style="display:flex;gap:8px;align-items:center">
            <input type="checkbox" name="active" value="1" style="width:auto" @checked(old('active', $race->active))>
            Available for registration
        </label>

        <p>
            <button class="btn" type="submit">Save race</button>
            <a href="{{ route('admin.races.index') }}">Cancel</a>
        </p>
    </form>
</section>
@endsection
