@extends('admin.layout')

@section('title', $credential->exists ? 'Edit gateway credentials' : 'Add gateway credentials')

@section('admin-content')
<header class="admin-page-heading">
    <h1>{{ $credential->exists ? 'Edit gateway credentials' : 'Add gateway credentials' }}</h1>
    <p><a href="{{ route('admin.settings.gateways') }}">Back to payment gateways</a></p>
</header>

<form method="POST" action="{{ $credential->exists ? route('admin.settings.gateways.update', $credential) : route('admin.settings.gateways.store') }}" class="card admin-form-card">
    @csrf
    @if ($credential->exists)
        @method('PUT')
    @endif

    <label for="provider">Payment provider</label>
    <select id="provider" name="provider" required>
        @foreach ($providers as $provider)
            <option value="{{ $provider->value }}" @selected(old('provider', $credential->provider?->value) === $provider->value)>{{ $provider->label() }}</option>
        @endforeach
    </select>

    <label for="custom_provider_name">Provider name (for Other)</label>
    <input id="custom_provider_name" name="custom_provider_name" value="{{ old('custom_provider_name', $credential->custom_provider_name) }}" maxlength="255">

    <label for="environment">Environment</label>
    <select id="environment" name="environment" required>
        <option value="sandbox" @selected(old('environment', $credential->environment) === 'sandbox')>Sandbox / Test</option>
        <option value="live" @selected(old('environment', $credential->environment) === 'live')>Live / Production</option>
    </select>

    <label for="merchant_id">Merchant / account ID</label>
    <input id="merchant_id" name="merchant_id" value="{{ old('merchant_id', $credential->merchant_id) }}" maxlength="255">

    <label for="api_base_url">API base URL (optional)</label>
    <input id="api_base_url" name="api_base_url" type="url" value="{{ old('api_base_url', $credential->api_base_url) }}" maxlength="2048" placeholder="https://api.example.com">

    <label for="api_key">API key / client ID</label>
    <input id="api_key" name="api_key" type="password" autocomplete="new-password" spellcheck="false">
    @if ($credential->exists && $credential->api_key !== null)
        <p class="admin-settings-note">An API key is saved and hidden. Leave this blank to keep it unchanged.</p>
    @endif

    <label for="api_secret">API secret / client secret</label>
    <input id="api_secret" name="api_secret" type="password" autocomplete="new-password" spellcheck="false">
    @if ($credential->exists && $credential->api_secret !== null)
        <p class="admin-settings-note">An API secret is saved and hidden. Leave this blank to keep it unchanged.</p>
    @endif

    <label for="webhook_secret">Webhook / signing secret (optional)</label>
    <input id="webhook_secret" name="webhook_secret" type="password" autocomplete="new-password" spellcheck="false">
    @if ($credential->exists && $credential->webhook_secret !== null)
        <p class="admin-settings-note">A webhook secret is saved and hidden. Leave this blank to keep it unchanged.</p>
    @endif

    <p class="admin-settings-note">Credentials are encrypted at rest. This form only stores credentials; it does not connect to the provider or enable live payments.</p>

    <p class="admin-form-actions">
        <button class="btn" type="submit">Save credentials</button>
        <a href="{{ route('admin.settings.gateways') }}">Cancel</a>
    </p>
</form>
@endsection
