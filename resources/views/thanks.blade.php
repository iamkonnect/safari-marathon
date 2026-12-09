@extends('layouts.app')

@section('title', 'Thank you')

@section('content')
<div class="wrap" style="padding-top:60px">
    <div class="card" style="max-width:640px">
        <div class="eyebrow">Registration {{ $registration->reference }}</div>
        <h2 style="margin-top:8px">Thank you, {{ $registration->full_name }}</h2>
        <div class="row"><span>Race</span><b>{{ $registration->race->name }}</b></div>
        @if ($registration->safariAddon)
            <div class="row"><span>Safari add-on</span><b>{{ $registration->safariAddon->name }}</b></div>
        @endif
        <div class="row"><span>Total</span><b>{{ $registration->currency }} {{ number_format($registration->total_amount) }}</b></div>
        <div class="row"><span>Paid so far</span><b>{{ $registration->currency }} {{ number_format($registration->paid_amount) }}</b></div>
        <div class="row"><span>Payment status</span><b>{{ $registration->payment_status->label() }}</b></div>
        <p class="note">Status updates when the payment gateway confirms your payment. A confirmation will be sent to {{ $registration->email }}.</p>
        <p><a class="btn" href="{{ route('home') }}">Back to the site</a></p>
    </div>
</div>
@endsection
