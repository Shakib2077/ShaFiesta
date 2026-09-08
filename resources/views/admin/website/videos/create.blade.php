@extends('layouts.app')
@section('title', 'Add Video')

@section('content')
<div class="page-head">
    <div>
        <h1 class="page-title">Add Video</h1>
        <p class="page-sub">Add a YouTube video to the website</p>
    </div>
    <a href="{{ route('admin.videos.index') }}" class="btn btn-light"><i class="bi bi-arrow-left"></i> Back</a>
</div>

<div class="sf-card">
    <div class="card-body">
        <form method="POST" action="{{ route('admin.videos.store') }}" class="pw-form">
            @csrf
            <div class="row g-3">
                <div class="col-md-8">
                    <label class="form-label required">Title</label>
                    <input type="text" name="title" class="form-control" value="{{ old('title') }}" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Category</label>
                    <input type="text" name="category" class="form-control" value="{{ old('category', 'general') }}">
                </div>
                <div class="col-12">
                    <label class="form-label required">YouTube URL</label>
                    <input type="url" name="youtube_url" class="form-control" value="{{ old('youtube_url') }}" placeholder="https://www.youtube.com/watch?v=..." required>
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
                    <button type="submit" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Add Video</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
