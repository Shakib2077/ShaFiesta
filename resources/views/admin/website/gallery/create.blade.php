@extends('layouts.app')
@section('title', 'Upload Photo')

@section('content')
<div class="page-head">
    <div>
        <h1 class="page-title">Upload Photo</h1>
        <p class="page-sub">Add a new image to the gallery</p>
    </div>
    <a href="{{ route('admin.gallery.index') }}" class="btn btn-light"><i class="bi bi-arrow-left"></i> Back</a>
</div>

<div class="sf-card">
    <div class="card-body">
        <form method="POST" action="{{ route('admin.gallery.store') }}" enctype="multipart/form-data" class="pw-form">
            @csrf
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label required">Title</label>
                    <input type="text" name="title" class="form-control" value="{{ old('title') }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Category</label>
                    <input type="text" name="category" class="form-control" value="{{ old('category', 'general') }}" placeholder="e.g. campus, events, sports">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Album</label>
                    <input type="text" name="album" class="form-control" value="{{ old('album') }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Image *</label>
                    <input type="file" name="image" class="form-control" accept="image/*" required>
                </div>
                <div class="col-12">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control" rows="2">{{ old('description') }}</textarea>
                </div>
                <div class="col-12">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="is_published" value="1" checked>
                        <label class="form-check-label">Publish immediately</label>
                    </div>
                </div>
                <div class="col-12">
                    <button type="submit" class="btn btn-primary"><i class="bi bi-upload"></i> Upload</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
