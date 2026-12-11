@extends('admin.layout')

@section('title', 'Edit site section')

@section('admin-content')
<section class="sp on">
    <h1>Edit section: {{ $section->title }}</h1>
    <p class="sub">Section key: {{ $section->key }}</p>

    <form method="POST" action="{{ route('admin.sections.update', $section) }}" class="card" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        @if ($section->key === 'hero')
            <p>Upload an image to replace the illustrated artwork behind the homepage introduction. Without an uploaded image, the existing artwork is shown.</p>

            <label for="image">Homepage hero image (JPG, PNG, or WebP; max 5 MB)</label>
            <input id="image" name="image" type="file" accept=".jpg,.jpeg,.png,.webp">

            @if ($section->image_path)
                <div class="admin-hero-image-management">
                    <img class="admin-hero-image-preview" src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($section->image_path) }}" alt="Current homepage hero image">
                    <label class="admin-checkbox-label"><input type="checkbox" name="remove_image" value="1" @checked(old('remove_image'))> Remove current image and restore the illustration</label>
                </div>
            @endif
        @else
            <label for="title">Title</label>
            <input id="title" name="title" value="{{ old('title', $section->title) }}" maxlength="255" required>

            <label for="body">Content</label>
            <textarea id="body" name="body" maxlength="20000">{{ old('body', $section->body) }}</textarea>

            <input type="hidden" name="visible" value="0">
            <label style="display:flex;gap:8px;align-items:center">
                <input type="checkbox" name="visible" value="1" style="width:auto" @checked(old('visible', $section->visible))>
                Show this section on the public website
            </label>
        @endif

        <p>
            <button class="btn" type="submit">Save changes</button>
            <a href="{{ route('admin.sections.index') }}">Cancel</a>
        </p>
    </form>
</section>
@endsection
