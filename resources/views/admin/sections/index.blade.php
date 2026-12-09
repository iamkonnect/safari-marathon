@extends('admin.layout')

@section('title', 'Site content')

@section('admin-content')
<section class="sp on">
    <h1>Site content</h1>
    <p class="sub">Edit the About, information, terms, and footer sections shown on the public website.</p>

    <div class="card tw">
        <table>
            <thead><tr><th>Section</th><th>Title</th><th>Visibility</th><th></th></tr></thead>
            <tbody>
                @forelse ($sections as $section)
                    <tr>
                        <td>{{ $section->key }}</td>
                        <td>{{ $section->title }}</td>
                        <td><span class="pill {{ $section->visible ? '' : 'x' }}">{{ $section->visible ? 'Visible' : 'Hidden' }}</span></td>
                        <td><a href="{{ route('admin.sections.edit', $section) }}">Edit</a></td>
                    </tr>
                @empty
                    <tr><td colspan="4">No site sections have been added.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div>{{ $sections->links() }}</div>
</section>
@endsection
