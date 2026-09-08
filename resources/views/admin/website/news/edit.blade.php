@extends('layouts.app')
@section('title', 'Edit News')

@section('content')
<div class="page-head">
    <div>
        <h1 class="page-title">Edit News Article</h1>
        <p class="page-sub">Update "{{ $news->title }}"</p>
    </div>
    <a href="{{ route('admin.news.index') }}" class="btn btn-light"><i class="bi bi-arrow-left"></i> Back</a>
</div>

<div class="sf-card">
    <div class="card-body">
        <form method="POST" action="{{ route('admin.news.update', $news) }}" enctype="multipart/form-data" class="pw-form">
            @csrf @method('PUT')
            <div class="row g-3">
                <div class="col-md-8">
                    <label class="form-label required">Title</label>
                    <input type="text" name="title" class="form-control" value="{{ old('title', $news->title) }}" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Category</label>
                    <input type="text" name="category" class="form-control" value="{{ old('category', $news->category) }}">
                </div>
                <div class="col-12">
                    <label class="form-label">Summary</label>
                    <input type="text" name="summary" class="form-control" value="{{ old('summary', $news->summary) }}" maxlength="500">
                </div>
                <div class="col-12">
                    <label class="form-label">Content</label>
                    <textarea name="content" class="form-control" rows="10">{{ old('content', $news->content) }}</textarea>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Featured Image</label>
                    @if($news->featured_image)
                        <div class="mb-2"><img src="{{ asset('storage/'.$news->featured_image) }}" style="max-height:100px;border-radius:8px;"></div>
                    @endif
                    <input type="file" name="featured_image" class="form-control" accept="image/*">
                </div>
                <div class="col-md-3">
                    <label class="form-label">&nbsp;</label>
                    <div class="form-check mt-2">
                        <input class="form-check-input" type="checkbox" name="is_featured" value="1" {{ old('is_featured', $news->is_featured) ? 'checked' : '' }}>
                        <label class="form-check-label">Featured</label>
                    </div>
                </div>
                <div class="col-md-3">
                    <label class="form-label">&nbsp;</label>
                    <div class="form-check mt-2">
                        <input class="form-check-input" type="checkbox" name="is_published" value="1" {{ old('is_published', $news->is_published) ? 'checked' : '' }}>
                        <label class="form-check-label">Published</label>
                    </div>
                </div>
                <div class="col-12">
                    <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg"></i> Update Article</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
