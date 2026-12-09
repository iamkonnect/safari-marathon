@extends('layouts.app')

@section('title', 'Admin sign in')

@section('content')
<div class="top">
    <div class="logo">Safari <i>International</i> Marathon · Admin</div>
    <a href="{{ route('home') }}">Public website</a>
</div>

<main class="wrap" style="max-width:560px;padding-top:48px">
    <h1>Administrator sign in</h1>
    <p class="sub">Use the administrator account created from the command line.</p>

    @if ($errors->any())
        <div class="card" role="alert">
            <p>{{ $errors->first() }}</p>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.authenticate') }}" class="card">
        @csrf
        <label for="email">Email address</label>
        <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="username" required autofocus>

        <label for="password">Password</label>
        <input id="password" name="password" type="password" autocomplete="current-password" required>

        <p><button class="btn" type="submit">Sign in</button></p>
    </form>
</main>
@endsection
