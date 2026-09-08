@extends('layouts.app')
@section('title', 'Edit Hero Slide')

@section('content')
<div class="page-head">
    <div>
        <h1 class="page-title">Edit Hero Slide</h1>
        <p class="page-sub">Update slide: {{ $slide->title }}</p>
    </div>
    <a href="{{ route('admin.hero-sliders.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left"></i> Back</a>
</div>

<form method="POST" action="{{ route('admin.hero-sliders.update', $slide) }}" enctype="multipart/form-data" class="pw-form">
    @csrf @method('PUT')
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="sf-card">
                <div class="card-header"><i class="bi bi-pencil-square"></i> Slide Content</div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label">Title *</label>
                        <input type="text" name="title" class="form-control" value="{{ old('title', $slide->title) }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Subtitle</label>
                        <input type="text" name="subtitle" class="form-control" value="{{ old('subtitle', $slide->subtitle) }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control" rows="3">{{ old('description', $slide->description) }}</textarea>
                    </div>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Button Text</label>
                            <input type="text" name="button_text" class="form-control" value="{{ old('button_text', $slide->button_text) }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Button URL</label>
                            <input type="text" name="button_url" class="form-control" value="{{ old('button_url', $slide->button_url) }}">
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="sf-card mb-4">
                <div class="card-header"><i class="bi bi-image"></i> Slide Image</div>
                <div class="card-body">
                    @if($slide->image_path)
                        <img src="{{ asset('storage/'.$slide->image_path) }}" alt="{{ $slide->title }}" class="mb-3" style="width:100%;border-radius:8px;">
                    @endif
                    <input type="file" name="image" class="form-control" accept="image/*">
                    <small class="text-muted">Leave empty to keep current image</small>
                </div>
            </div>
            <div class="sf-card mb-4">
                <div class="card-header"><i class="bi bi-gear"></i> Settings</div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label">Sort Order</label>
                        <input type="number" name="sort_order" class="form-control" value="{{ old('sort_order', $slide->sort_order) }}" min="0">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Overlay Color</label>
                        <input type="text" name="overlay_color" class="form-control" value="{{ old('overlay_color', $slide->overlay_color) }}">
                    </div>
                    <div class="form-check form-switch">
                        <input type="checkbox" name="is_active" class="form-check-input" id="isActive" {{ old('is_active', $slide->is_active) ? 'checked' : '' }}>
                        <label class="form-check-label" for="isActive">Active</label>
                    </div>
                </div>
            </div>
            <button type="submit" class="btn btn-primary btn-lg w-100"><i class="bi bi-check-lg"></i> Update Slide</button>
        </div>
    </div>
</form>
@endsection
