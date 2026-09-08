@extends('layouts.app')
@section('title', 'Add Statistic')

@section('content')
<div class="page-head">
    <div><h1 class="page-title">Add School Statistic</h1></div>
    <a href="{{ route('admin.statistics.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left"></i> Back</a>
</div>

<form method="POST" action="{{ route('admin.statistics.store') }}" class="pw-form">
    @csrf
    <div class="row g-4">
        <div class="col-lg-6">
            <div class="sf-card">
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label">Label *</label>
                        <input type="text" name="label" class="form-control" value="{{ old('label') }}" placeholder="Students" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Value *</label>
                        <input type="number" name="value" class="form-control" value="{{ old('value', 0) }}" min="0" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Icon (Bootstrap Icon name)</label>
                        <input type="text" name="icon" class="form-control" value="{{ old('icon', 'people-fill') }}" placeholder="people-fill">
                        <small class="text-muted">e.g. people-fill, person-video3, easel2-fill, trophy-fill</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Color</label>
                        <select name="color" class="form-select">
                            <option value="green" {{ old('color') == 'green' ? 'selected' : '' }}>Green</option>
                            <option value="gold" {{ old('color') == 'gold' ? 'selected' : '' }}>Gold</option>
                            <option value="blue" {{ old('color') == 'blue' ? 'selected' : '' }}>Blue</option>
                            <option value="purple" {{ old('color') == 'purple' ? 'selected' : '' }}>Purple</option>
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
                    <button type="submit" class="btn btn-primary btn-lg w-100"><i class="bi bi-check-lg"></i> Save Statistic</button>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection
