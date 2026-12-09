@extends('admin.layout')

@section('title', 'Registration '.$registration->reference)

@section('admin-content')
<section class="sp on">
    <h1>Registration {{ $registration->reference }}</h1>
    <p class="sub"><a href="{{ route('admin.registrations.index') }}">Back to registrations</a></p>

    <div class="two">
        <div class="card">
            <h2>Runner</h2>
            <p><b>Name</b><br>{{ $registration->full_name }}</p>
            <p><b>Email</b><br>{{ $registration->email }}</p>
            <p><b>Phone</b><br>{{ $registration->phone }}</p>
        </div>
        <div class="card">
            <h2>Entry</h2>
            <p><b>Race</b><br>{{ $registration->race->name }}</p>
            <p><b>Runner type</b><br>{{ ucfirst($registration->runner_type) }}</p>
            <p><b>Registered</b><br>{{ $registration->created_at->format('M j, Y H:i') }}</p>
            <p><b>Payment status</b><br>{{ $registration->payment_status->label() }}</p>
            <p><b>Total</b><br>{{ $registration->currency }} {{ number_format($registration->total_amount) }}</p>
            <p><b>Paid</b><br>{{ $registration->currency }} {{ number_format($registration->paid_amount) }}</p>
        </div>
    </div>

    <h2>Payments</h2>
    <div class="card tw">
        <table>
            <thead><tr><th>Reference</th><th>Gateway reference</th><th>Method</th><th>Amount</th><th>Status</th><th>Confirmed</th></tr></thead>
            <tbody>
                @forelse ($registration->payments as $payment)
                    <tr>
                        <td>{{ $payment->reference }}</td>
                        <td>{{ $payment->gateway_reference ?? '—' }}</td>
                        <td>{{ $payment->method }}</td>
                        <td>{{ $payment->currency }} {{ number_format($payment->amount) }}</td>
                        <td>{{ ucfirst($payment->status) }}</td>
                        <td>{{ $payment->confirmed_at?->format('M j, Y H:i') ?? '—' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="6">No payment attempts recorded.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
@endsection
