@extends('admin.layout')

@section('title', 'Requirements')

@section('admin-content')
<header class="admin-page-heading">
    <h1>Requirements</h1>
    <p>Manage the runner checklist and event requirements.</p>
</header>

<div class="admin-table-toolbar">
    <a class="btn" href="{{ route('admin.requirements.create') }}">Add requirement</a>
</div>

<section class="admin-table-card">
    <div class="admin-table-wrap">
        <table>
            <thead><tr><th>Requirement</th><th>Category</th><th>Status</th><th>Order</th><th></th></tr></thead>
            <tbody>
                @forelse ($requirements as $requirement)
                    <tr>
                        <td>{{ $requirement->title }}<span class="admin-table-secondary">{{ $requirement->details }}</span></td>
                        <td>{{ $requirement->category === 'runner' ? 'Runner' : 'Event' }}</td>
                        <td>{{ $requirement->active ? 'Active' : 'Inactive' }}</td>
                        <td>{{ $requirement->sort }}</td>
                        <td class="admin-actions">
                            <a href="{{ route('admin.requirements.edit', $requirement) }}">Edit</a>
                            <form method="POST" action="{{ route('admin.requirements.destroy', $requirement) }}" onsubmit="return confirm('Delete this requirement?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="admin-text-button">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5">No requirements have been added.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="admin-pagination">{{ $requirements->links() }}</div>
</section>
@endsection
