@extends('admin.layout')

@section('title', 'Edit site section')

@section('admin-content')
<section class="sp on">
    <h1>Edit section: {{ $section->title }}</h1>
    <p class="sub">Section key: {{ $section->key }}</p>

    <form method="POST" action="{{ route('admin.sections.update', $section) }}" class="card">
        @csrf
        @method('PUT')

        <label for="title">Title</label>
        <input id="title" name="title" value="{{ old('title', $section->title) }}" maxlength="255" required>

        <label for="body">Content</label>
        <textarea id="body" name="body" maxlength="20000">{{ old('body', $section->body) }}</textarea>

        <input type="hidden" name="visible" value="0">
        <label style="display:flex;gap:8px;align-items:center">
            <input type="checkbox" name="visible" value="1" style="width:auto" @checked(old('visible', $section->visible))>
            Show this section on the public website
        </label>

        <p>
            <button class="btn" type="submit">Save section</button>
            <a href="{{ route('admin.sections.index') }}">Cancel</a>
        </p>
    </form>
</section>
@endsection
