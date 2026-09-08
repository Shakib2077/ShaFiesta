@extends('layouts.app')
@section('title', 'Add Feature')

@section('content')
<div class="page-head">
    <div><h1 class="page-title">Add "Why Choose Us" Feature</h1></div>
    <a href="{{ route('admin.why-choose-us.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left"></i> Back</a>
</div>

<form method="POST" action="{{ route('admin.why-choose-us.store') }}" class="pw-form">
    @csrf
    <div class="row g-4">
        <div class="col-lg-6">
            <div class="sf-card">
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label">Title *</label>
                        <input type="text" name="title" class="form-control" value="{{ old('title') }}" placeholder="Experienced Faculty" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control" rows="3" placeholder="Short description...">{{ old('description') }}</textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Icon (Bootstrap Icon name)</label>
                        <input type="text" name="icon" class="form-control" value="{{ old('icon', 'person-workspace') }}" placeholder="person-workspace">
                        <small class="text-muted">e.g. person-workspace, laptop, trophy, music-note, shield-check, heart-fill</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Color</label>
                        <select name="color" class="form-select">
                            <option value="green">Green</option>
                            <option value="gold">Gold</option>
                            <option value="blue">Blue</option>
                            <option value="purple">Purple</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Sort Order</label>
                        <input type="number" name="sort_order" class="form-control" value="{{ old('sort_order', 0) }}" min="0">
                    </div>
                    <div class="form-check form-switch mb-3">
                        <input type="checkbox" name="is_active" class="form-check-input" id="isActive" {{ old('is_active', true) ? 'checked' : '' }}>
                        <label class="form-check-label" for="isActive">Active</label>
                    </div>
                    <button type="submit" class="btn btn-primary btn-lg w-100"><i class="bi bi-check-lg"></i> Save Feature</button>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection
