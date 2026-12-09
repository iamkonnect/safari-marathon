@extends('admin.layout')

@section('title', 'Reports')

@section('admin-content')
<header class="admin-page-heading">
    <h1>Reports</h1>
    <p><a href="{{ route('admin.settings.index') }}">Settings</a> · Summary and CSV exports.</p>
</header>

<div class="admin-stat-grid admin-stat-grid-compact">
    <article class="admin-stat-card"><span>Registrations</span><strong>{{ number_format($registrationCount) }}</strong></article>
    <article class="admin-stat-card"><span>Paid registrations</span><strong>{{ number_format($paidRegistrationCount) }}</strong></article>
    <article class="admin-stat-card"><span>Pending payments</span><strong>{{ number_format($pendingPaymentCount) }}</strong></article>
    <article class="admin-stat-card"><span>Confirmed TZS payments</span><strong>{{ number_format((float) ($confirmedPaymentTotals['TZS'] ?? 0)) }}</strong></article>
</div>

<section class="admin-table-card admin-settings-card">
    <h2>Export records</h2>
    <p>Exports include personal registration and payment details. Store downloaded files securely.</p>
    <div class="admin-export-actions">
        <a class="btn" href="{{ route('admin.settings.reports.registrations') }}">Download registrations CSV</a>
        <a class="btn" href="{{ route('admin.settings.reports.payments') }}">Download payments CSV</a>
    </div>
</section>
@endsection
