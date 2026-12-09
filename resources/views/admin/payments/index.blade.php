@extends('admin.layout')

@section('title', 'Payments')

@section('admin-content')
<header class="admin-page-heading">
    <h1>Payments</h1>
    <p>Read-only payment records and their registered members.</p>
</header>

<section class="admin-table-card">
    <div class="admin-table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Payment reference</th>
                    <th>Member</th>
                    <th>Method</th>
                    <th>Amount</th>
                    <th>Status</th>
                    <th>Confirmed</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($payments as $payment)
                    <tr>
                        <td>{{ $payment->reference }}</td>
                        <td>
                            <a href="{{ route('admin.registrations.show', $payment->registration) }}">{{ $payment->registration->full_name }}</a>
                            <span class="admin-table-secondary">{{ $payment->registration->reference }}</span>
                        </td>
                        <td>{{ strtoupper($payment->method) }}</td>
                        <td>{{ $payment->currency }} {{ number_format($payment->amount) }}</td>
                        <td>{{ ucfirst($payment->status) }}</td>
                        <td>{{ $payment->confirmed_at?->format('M j, Y H:i') ?? '—' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="6">No payment records found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="admin-pagination">{{ $payments->links() }}</div>
</section>
@endsection
