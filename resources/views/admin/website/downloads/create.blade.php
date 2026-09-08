@extends('layouts.app')
@section('title', 'Upload File')

@section('content')
<div class="page-head">
    <div>
        <h1 class="page-title">Upload File</h1>
        <p class="page-sub">Upload a downloadable file for the website</p>
    </div>
    <a href="{{ route('admin.downloads.index') }}" class="btn btn-light"><i class="bi bi-arrow-left"></i> Back</a>
</div>

<div class="sf-card">
    <div class="card-body">
        <form method="POST" action="{{ route('admin.downloads.store') }}" enctype="multipart/form-data" class="pw-form">
            @csrf
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label required">Title</label>
                    <input type="text" name="title" class="form-control" value="{{ old('title') }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Category</label>
                    <input type="text" name="category" class="form-control" value="{{ old('category', 'general') }}" placeholder="e.g. forms, syllabus, circular">
                </div>
                <div class="col-md-6">
                    <label class="form-label required">File</label>
                    <input type="file" name="file" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Description</label>
                    <input type="text" name="description" class="form-control" value="{{ old('description') }}">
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
