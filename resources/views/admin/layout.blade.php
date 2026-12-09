@extends('layouts.app')

@section('content')
<div class="admin-shell">
    <aside class="admin-sidebar">
        <nav class="admin-nav" aria-label="Admin navigation">
            <a @class(['active' => request()->routeIs('admin.dashboard')]) href="{{ route('admin.dashboard') }}">Overview</a>
            <a @class(['active' => request()->routeIs('admin.registrations.*')]) href="{{ route('admin.registrations.index') }}">Registered Members</a>
            <a @class(['active' => request()->routeIs('admin.payments.*')]) href="{{ route('admin.payments.index') }}">Payments</a>
            <a @class(['active' => request()->routeIs('admin.sections.*')]) href="{{ route('admin.sections.index') }}">Content Editor</a>
            <a @class(['active' => request()->routeIs('admin.race-day.*')]) href="{{ route('admin.race-day.index') }}">Race Day &amp; Partners</a>
            <a @class(['active' => request()->routeIs('admin.settings.*') || request()->routeIs('admin.races.*')]) href="{{ route('admin.settings.index') }}">Settings</a>
            <a @class(['active' => request()->routeIs('admin.requirements.*')]) href="{{ route('admin.requirements.index') }}">Requirements</a>
        </nav>
    </aside>

    <main class="admin-main">
        @if (session('status'))
            <p class="admin-flash">{{ session('status') }}</p>
        @endif
        @if ($errors->any())
            <div class="admin-flash" role="alert">
                <p>{{ $errors->first() }}</p>
            </div>
        @endif

        @yield('admin-content')
    </main>

    <footer class="admin-footer">
        <span>Backend preview · Safari International Marathon</span>
        <form method="POST" action="{{ route('admin.logout') }}">
            @csrf
            <button type="submit" class="admin-signout">Sign out</button>
        </form>
    </footer>
</div>
@endsection
