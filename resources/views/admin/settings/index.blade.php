@extends('admin.layout')

@section('title', 'Settings')

@section('admin-content')
<header class="admin-page-heading">
    <h1>Settings</h1>
    <p>Reports, payment gateway status, user roles, and race settings.</p>
</header>

<div class="admin-module-grid admin-module-grid-settings">
    <a class="admin-module-card" href="{{ route('admin.settings.reports') }}">
        <span class="admin-module-eyebrow">Settings</span>
        <strong>Reports</strong>
        <span>View totals and export registration or payment records.</span>
    </a>
    <a class="admin-module-card" href="{{ route('admin.settings.gateways') }}">
        <span class="admin-module-eyebrow">Settings</span>
        <strong>Payment gateways</strong>
        <span>Store encrypted provider credentials and review payment status.</span>
    </a>
    <a class="admin-module-card" href="{{ route('admin.settings.users.index') }}">
        <span class="admin-module-eyebrow">Settings</span>
        <strong>User roles &amp; users</strong>
        <span>Manage backend accounts, roles, and access status.</span>
    </a>
    <a class="admin-module-card" href="{{ route('admin.races.index') }}">
        <span class="admin-module-eyebrow">Settings</span>
        <strong>Race distances &amp; prices</strong>
        <span>Manage available race categories and registration prices.</span>
    </a>
</div>
@endsection
