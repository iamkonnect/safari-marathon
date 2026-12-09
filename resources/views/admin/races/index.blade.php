@extends('admin.layout')

@section('title', 'Race distances')

@section('admin-content')
<section class="sp on">
    <div class="tool">
        <div>
            <h1>Race distances</h1>
            <p class="sub">Update pricing or deactivate a distance without deleting its registration history.</p>
        </div>
        <a class="btn s" href="{{ route('admin.races.create') }}">Add race</a>
    </div>

    <div class="card tw">
        <table>
            <thead>
                <tr><th>Race</th><th>Distance</th><th>TZS</th><th>USD</th><th>Entry cap</th><th>Status</th><th></th></tr>
            </thead>
            <tbody>
                @forelse ($races as $race)
                    <tr>
                        <td>{{ $race->name }}</td>
                        <td>{{ rtrim(rtrim(number_format($race->distance_km, 1), '0'), '.') }} km</td>
                        <td>{{ number_format($race->price_tzs) }}</td>
                        <td>{{ number_format($race->price_usd) }}</td>
                        <td>{{ $race->entry_cap ?? '—' }}</td>
                        <td><span class="pill {{ $race->active ? '' : 'x' }}">{{ $race->active ? 'Active' : 'Inactive' }}</span></td>
                        <td><a href="{{ route('admin.races.edit', $race) }}">Edit</a></td>
                    </tr>
                @empty
                    <tr><td colspan="7">No races have been added.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div>{{ $races->links() }}</div>
</section>
@endsection
