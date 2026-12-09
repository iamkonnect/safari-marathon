@extends('admin.layout')

@section('title', 'Race-day schedule')

@section('admin-content')
<header class="admin-page-heading">
    <h1>Race-day schedule</h1>
    <p><a href="{{ route('admin.race-day.index') }}">Race Day &amp; Partners</a> · Manage event times and locations.</p>
</header>

<div class="admin-table-toolbar">
    <a class="btn" href="{{ route('admin.race-day.events.create') }}">Add schedule item</a>
</div>

<section class="admin-table-card">
    <div class="admin-table-wrap">
        <table>
            <thead><tr><th>Item</th><th>Date &amp; time</th><th>Location</th><th>Visibility</th><th></th></tr></thead>
            <tbody>
                @forelse ($events as $event)
                    <tr>
                        <td>{{ $event->title }}<span class="admin-table-secondary">{{ $event->description }}</span></td>
                        <td>{{ $event->starts_at?->format('M j, Y H:i') ?? 'Not set' }}</td>
                        <td>{{ $event->location ?? '—' }}</td>
                        <td>{{ $event->visible ? 'Visible' : 'Hidden' }}</td>
                        <td class="admin-actions">
                            <a href="{{ route('admin.race-day.events.edit', $event) }}">Edit</a>
                            <form method="POST" action="{{ route('admin.race-day.events.destroy', $event) }}" onsubmit="return confirm('Delete this schedule item?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="admin-text-button">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5">No schedule items have been added.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="admin-pagination">{{ $events->links() }}</div>
</section>
@endsection
