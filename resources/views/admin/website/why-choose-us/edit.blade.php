@extends('layouts.app')
@section('title', 'Edit Feature')

@section('content')
<div class="page-head">
    <div><h1 class="page-title">Edit Feature</h1></div>
    <a href="{{ route('admin.why-choose-us.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left"></i> Back</a>
</div>

<form method="POST" action="{{ route('admin.why-choose-us.update', $feature) }}" class="pw-form">
    @csrf @method('PUT')
    <div class="row g-4">
        <div class="col-lg-6">
            <div class="sf-card">
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label">Title *</label>
                        <input type="text" name="title" class="form-control" value="{{ old('title', $feature->title) }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control" rows="3">{{ old('description', $feature->description) }}</textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Icon</label>
                        <input type="text" name="icon" class="form-control" value="{{ old('icon', $feature->icon) }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Color</label>
                        <select name="color" class="form-select">
                            @foreach(['green','gold','blue','purple'] as $c)
                                <option value="{{ $c }}" {{ old('color', $feature->color) == $c ? 'selected' : '' }}>{{ ucfirst($c) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Sort Order</label>
                        <input type="number" name="sort_order" class="form-control" value="{{ old('sort_order', $feature->sort_order) }}" min="0">
                    </div>
                    <div class="form-check form-switch mb-3">
                        <input type="checkbox" name="is_active" class="form-check-input" id="isActive" {{ old('is_active', $feature->is_active) ? 'checked' : '' }}>
                        <label class="form-check-label" for="isActive">Active</label>
                    </div>
                    <button type="submit" class="btn btn-primary btn-lg w-100"><i class="bi bi-check-lg"></i> Update</button>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection
