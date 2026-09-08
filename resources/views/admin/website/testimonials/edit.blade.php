@extends('layouts.app')
@section('title', 'Edit Testimonial')

@section('content')
<div class="page-head">
    <div><h1 class="page-title">Edit Testimonial</h1></div>
    <a href="{{ route('admin.testimonials.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left"></i> Back</a>
</div>

<form method="POST" action="{{ route('admin.testimonials.update', $testimonial) }}" enctype="multipart/form-data" class="pw-form">
    @csrf @method('PUT')
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="sf-card">
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Name *</label>
                            <input type="text" name="name" class="form-control" value="{{ old('name', $testimonial->name) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Designation</label>
                            <input type="text" name="designation" class="form-control" value="{{ old('designation', $testimonial->designation) }}">
                        </div>
                    </div>
                    <div class="mb-3 mt-3">
                        <label class="form-label">Testimonial Content *</label>
                        <textarea name="content" class="form-control" rows="4" required>{{ old('content', $testimonial->content) }}</textarea>
                    </div>
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">Rating</label>
                            <select name="rating" class="form-select">
                                @for($i = 5; $i >= 1; $i--)
                                    <option value="{{ $i }}" {{ old('rating', $testimonial->rating) == $i ? 'selected' : '' }}>{{ $i }} Star{{ $i > 1 ? 's' : '' }}</option>
                                @endfor
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Sort Order</label>
                            <input type="number" name="sort_order" class="form-control" value="{{ old('sort_order', $testimonial->sort_order) }}" min="0">
                        </div>
                        <div class="col-md-4 d-flex align-items-end">
                            <div class="form-check form-switch">
                                <input type="checkbox" name="is_published" class="form-check-input" id="isPublished" {{ old('is_published', $testimonial->is_published) ? 'checked' : '' }}>
                                <label class="form-check-label" for="isPublished">Published</label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="sf-card mb-4">
                <div class="card-header"><i class="bi bi-image"></i> Photo</div>
                <div class="card-body">
                    @if($testimonial->photo)
                        <img src="{{ asset('storage/'.$testimonial->photo) }}" alt="{{ $testimonial->name }}" class="mb-2" style="width:80px;height:80px;border-radius:50%;object-fit:cover;">
                    @endif
                    <input type="file" name="photo" class="form-control" accept="image/*">
                    <small class="text-muted">Leave empty to keep current photo</small>
                </div>
            </div>
            <button type="submit" class="btn btn-primary btn-lg w-100"><i class="bi bi-check-lg"></i> Update</button>
        </div>
    </div>
</form>
@endsection
