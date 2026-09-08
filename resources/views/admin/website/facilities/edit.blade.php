@extends('layouts.app')
@section('title', 'Edit Facility')

@section('content')
<div class="page-head">
    <div>
        <h1 class="page-title">Edit Facility</h1>
        <p class="page-sub">Update "{{ $facility->title }}"</p>
    </div>
    <a href="{{ route('admin.facilities.index') }}" class="btn btn-light"><i class="bi bi-arrow-left"></i> Back</a>
</div>

<div class="sf-card">
    <div class="card-body">
        <form method="POST" action="{{ route('admin.facilities.update', $facility) }}" enctype="multipart/form-data" class="pw-form">
            @csrf @method('PUT')
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label required">Title</label>
                    <input type="text" name="title" class="form-control" value="{{ old('title', $facility->title) }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Icon</label>
                    <input type="text" name="icon" class="form-control" value="{{ old('icon', $facility->icon) }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Image</label>
                    @if($facility->image_path)
                        <div class="mb-2"><img src="{{ asset('storage/'.$facility->image_path) }}" style="max-height:80px;border-radius:8px;"></div>
                    @endif
                    <input type="file" name="image" class="form-control" accept="image/*">
                </div>
                <div class="col-12">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control" rows="3">{{ old('description', $facility->description) }}</textarea>
                </div>
                <div class="col-12">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="is_published" value="1" {{ old('is_published', $facility->is_published) ? 'checked' : '' }}>
                        <label class="form-check-label">Published</label>
                    </div>
                </div>
                <div class="col-12">
                    <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg"></i> Update</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
