@extends('admin.layout')

@section('title', 'Admin overview')

@section('admin-content')
<header class="admin-page-heading">
    <h1>Overview</h1>
    <p>Organiser dashboard. Figures are live registration and payment totals.</p>
</header>

<section class="admin-dashboard" aria-label="Marathon overview">
    <div class="admin-stat-grid">
        <article class="admin-stat-card">
            <span>Registrations</span>
            <strong>{{ number_format($registrationCount) }}</strong>
        </article>
        <article class="admin-stat-card">
            <span>Revenue (TZS)</span>
            <strong>{{ number_format($revenueTzs) }}</strong>
        </article>
        <article class="admin-stat-card">
            <span>Active races</span>
            <strong>{{ number_format($activeRaceCount) }}</strong>
        </article>
        <article class="admin-stat-card">
            <span>Pending payments</span>
            <strong>{{ number_format($pendingPaymentCount) }}</strong>
            <small>awaiting confirmation</small>
        </article>
    </div>

    <section class="admin-chart-card" aria-labelledby="registration-chart-title">
        <h2 id="registration-chart-title">Registrations per week</h2>
        <div class="admin-chart" role="img" aria-label="Weekly registration counts for the last eight weeks">
            @foreach ($weeklyRegistrations as $week)
                <div class="admin-chart-column">
                    <span class="admin-sr-only">Week of {{ $week['label'] }}: {{ $week['count'] }} {{ $week['count'] === 1 ? 'registration' : 'registrations' }}</span>
                    <div class="admin-chart-bar" style="height: {{ max(4, $week['height']) }}%" title="Week of {{ $week['label'] }}: {{ $week['count'] }} {{ $week['count'] === 1 ? 'registration' : 'registrations' }}"></div>
                </div>
            @endforeach
        </div>
    </section>
</section>
@endsection
