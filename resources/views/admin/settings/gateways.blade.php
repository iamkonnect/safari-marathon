@extends('admin.layout')

@section('title', 'Payment gateways')

@section('admin-content')
<header class="admin-page-heading">
    <h1>Payment gateways</h1>
    <p><a href="{{ route('admin.settings.index') }}">Settings</a> · Store provider API credentials securely.</p>
</header>

<section class="admin-table-card admin-settings-card">
    <h2>Payment processing status</h2>
    <dl class="admin-settings-list">
        <div><dt>Current checkout driver</dt><dd>{{ $gatewayDriver ?: 'Not configured' }}</dd></div>
        <div><dt>Webhook secret</dt><dd>{{ $webhookSecretConfigured ? 'Configured (value hidden)' : 'Not configured' }}</dd></div>
        <div><dt>Implemented drivers</dt><dd>{{ implode(', ', array_keys($supportedDrivers)) }}</dd></div>
    </dl>
    <p class="admin-settings-note">
        Saved API credentials are encrypted in the database and never displayed. Saving credentials does not activate a provider:
        checkout still uses the configured driver, and live payment processing requires a provider integration.
    </p>
</section>

<div class="admin-table-toolbar">
    <a class="btn" href="{{ route('admin.settings.gateways.create') }}">Add provider credentials</a>
</div>

<section class="admin-table-card">
    <div class="admin-table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Provider</th>
                    <th>Environment</th>
                    <th>Merchant / account</th>
                    <th>API key</th>
                    <th>API secret</th>
                    <th>Webhook secret</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($credentials as $credential)
                    <tr>
                        <td>{{ $credential->displayProviderName() }}</td>
                        <td>{{ ucfirst($credential->environment) }}</td>
                        <td>{{ $credential->merchant_id ?: '—' }}</td>
                        <td>{{ $credential->api_key !== null ? 'Saved (hidden)' : 'Not set' }}</td>
                        <td>{{ $credential->api_secret !== null ? 'Saved (hidden)' : 'Not set' }}</td>
                        <td>{{ $credential->webhook_secret !== null ? 'Saved (hidden)' : 'Not set' }}</td>
                        <td class="admin-actions">
                            <a href="{{ route('admin.settings.gateways.edit', $credential) }}">Edit</a>
                            <form method="POST" action="{{ route('admin.settings.gateways.destroy', $credential) }}" onsubmit="return confirm('Delete these gateway credentials?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="admin-text-button">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7">No provider credentials have been saved.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="admin-pagination">{{ $credentials->links() }}</div>
</section>
@endsection
