@extends('admin.layout')

@section('title', 'Registrations and payments')

@section('admin-content')
<section class="sp on">
    <h1>Registrations &amp; payments</h1>
    <p class="sub">Read-only registration and payment records.</p>

    <form method="GET" action="{{ route('admin.registrations.index') }}" class="tool">
        <input type="search" name="search" value="{{ request('search') }}" placeholder="Search name, email or reference">
        <button class="btn s" type="submit">Search</button>
        @if (request()->filled('search'))
            <a href="{{ route('admin.registrations.index') }}">Clear</a>
        @endif
    </form>

    <div class="card tw">
        <table>
            <thead><tr><th>Reference</th><th>Runner</th><th>Race</th><th>Total</th><th>Paid</th><th>Status</th><th>Payments</th><th></th></tr></thead>
            <tbody>
                @forelse ($registrations as $registration)
                    <tr>
                        <td>{{ $registration->reference }}</td>
                        <td>{{ $registration->full_name }}<br><span class="note">{{ $registration->email }}</span></td>
                        <td>{{ $registration->race->name }}</td>
                        <td>{{ $registration->currency }} {{ number_format($registration->total_amount) }}</td>
                        <td>{{ $registration->currency }} {{ number_format($registration->paid_amount) }}</td>
                        <td>{{ $registration->payment_status->label() }}</td>
                        <td>{{ $registration->payments_count }}</td>
                        <td><a href="{{ route('admin.registrations.show', $registration) }}">View</a></td>
                    </tr>
                @empty
                    <tr><td colspan="8">No registrations found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div>{{ $registrations->links() }}</div>
</section>
@endsection
