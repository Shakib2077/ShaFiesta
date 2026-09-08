@extends('layouts.app')
@section('title', 'Add Hero Slide')

@section('content')
<div class="page-head">
    <div>
        <h1 class="page-title">Add Hero Slide</h1>
        <p class="page-sub">Create a new slide for the homepage hero carousel</p>
    </div>
    <a href="{{ route('admin.hero-sliders.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left"></i> Back</a>
</div>

<form method="POST" action="{{ route('admin.hero-sliders.store') }}" enctype="multipart/form-data" class="pw-form">
    @csrf
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="sf-card">
                <div class="card-header"><i class="bi bi-pencil-square"></i> Slide Content</div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label">Title *</label>
                        <input type="text" name="title" class="form-control" value="{{ old('title') }}" placeholder="Building Bright Minds for a Better Future" required>
                        @error('title')<small class="text-danger">{{ $message }}</small>@enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Subtitle</label>
                        <input type="text" name="subtitle" class="form-control" value="{{ old('subtitle') }}" placeholder="Welcome to our school">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control" rows="3" placeholder="Short description...">{{ old('description') }}</textarea>
                    </div>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Button Text</label>
                            <input type="text" name="button_text" class="form-control" value="{{ old('button_text') }}" placeholder="Explore Our School">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Button URL</label>
                            <input type="text" name="button_url" class="form-control" value="{{ old('button_url') }}" placeholder="/about">
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="sf-card mb-4">
                <div class="card-header"><i class="bi bi-image"></i> Slide Image</div>
                <div class="card-body">
                    <input type="file" name="image" class="form-control" accept="image/*">
                    <small class="text-muted">Recommended: 1920x1080px, JPG/WebP</small>
                </div>
            </div>
            <div class="sf-card mb-4">
                <div class="card-header"><i class="bi bi-gear"></i> Settings</div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label">Sort Order</label>
                        <input type="number" name="sort_order" class="form-control" value="{{ old('sort_order', 0) }}" min="0">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Overlay Color</label>
                        <input type="text" name="overlay_color" class="form-control" value="{{ old('overlay_color', 'rgba(0,0,0,0.4)') }}">
                    </div>
                    <div class="form-check form-switch">
                        <input type="checkbox" name="is_active" class="form-check-input" id="isActive" {{ old('is_active', true) ? 'checked' : '' }}>
                        <label class="form-check-label" for="isActive">Active</label>
                    </div>
                </div>
            </div>
            <button type="submit" class="btn btn-primary btn-lg w-100"><i class="bi bi-check-lg"></i> Save Slide</button>
        </div>
    </div>
</form>
@endsection
