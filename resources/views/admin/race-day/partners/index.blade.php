@extends('admin.layout')

@section('title', 'Partners')

@section('admin-content')
<header class="admin-page-heading">
    <h1>Partners</h1>
    <p><a href="{{ route('admin.race-day.index') }}">Race Day &amp; Partners</a> · Manage partner contact details.</p>
</header>

<div class="admin-table-toolbar">
    <a class="btn" href="{{ route('admin.race-day.partners.create') }}">Add partner</a>
</div>

<section class="admin-table-card">
    <div class="admin-table-wrap">
        <table>
            <thead><tr><th>Logo</th><th>Partner</th><th>Contact</th><th>Email / phone</th><th>Status</th><th></th></tr></thead>
            <tbody>
                @forelse ($partners as $partner)
                    <tr>
                        <td>
                            @if ($partner->logo_path)
                                <img class="admin-partner-logo-thumb" src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($partner->logo_path) }}" alt="{{ $partner->name }} logo">
                            @else
                                —
                            @endif
                        </td>
                        <td>{{ $partner->name }}<span class="admin-table-secondary">{{ $partner->website }}</span></td>
                        <td>{{ $partner->contact_name ?? '—' }}</td>
                        <td>{{ $partner->email ?? '—' }}<span class="admin-table-secondary">{{ $partner->phone }}</span></td>
                        <td>{{ $partner->active ? 'Active' : 'Inactive' }}</td>
                        <td class="admin-actions">
                            <a href="{{ route('admin.race-day.partners.edit', $partner) }}">Edit</a>
                            <form method="POST" action="{{ route('admin.race-day.partners.destroy', $partner) }}" onsubmit="return confirm('Delete this partner?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="admin-text-button">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6">No partners have been added.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="admin-pagination">{{ $partners->links() }}</div>
</section>
@endsection
