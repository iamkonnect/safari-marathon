@extends('admin.layout')

@section('title', 'Race Day & Partners')

@section('admin-content')
<header class="admin-page-heading">
    <h1>Race Day &amp; Partners</h1>
    <p>Manage race-day schedule information and partner contacts.</p>
</header>

<div class="admin-stat-grid admin-stat-grid-compact">
    <article class="admin-stat-card"><span>Schedule items</span><strong>{{ number_format($eventCount) }}</strong></article>
    <article class="admin-stat-card"><span>Active partners</span><strong>{{ number_format($activePartnerCount) }}</strong></article>
</div>

<div class="admin-module-grid">
    <a class="admin-module-card" href="{{ route('admin.race-day.events.index') }}">
        <span class="admin-module-eyebrow">Race Day</span>
        <strong>Event schedule</strong>
        <span>Manage event times, locations, and organizer notes.</span>
    </a>
    <a class="admin-module-card" href="{{ route('admin.race-day.partners.index') }}">
        <span class="admin-module-eyebrow">Partners</span>
        <strong>Partner directory</strong>
        <span>Manage partner names and contact information.</span>
    </a>
</div>
@endsection
