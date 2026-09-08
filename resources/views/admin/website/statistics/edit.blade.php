@extends('layouts.app')
@section('title', 'Edit Statistic')

@section('content')
<div class="page-head">
    <div><h1 class="page-title">Edit Statistic</h1></div>
    <a href="{{ route('admin.statistics.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left"></i> Back</a>
</div>

<form method="POST" action="{{ route('admin.statistics.update', $statistic) }}" class="pw-form">
    @csrf @method('PUT')
    <div class="row g-4">
        <div class="col-lg-6">
            <div class="sf-card">
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label">Label *</label>
                        <input type="text" name="label" class="form-control" value="{{ old('label', $statistic->label) }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Value *</label>
                        <input type="number" name="value" class="form-control" value="{{ old('value', $statistic->value) }}" min="0" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Icon</label>
                        <input type="text" name="icon" class="form-control" value="{{ old('icon', $statistic->icon) }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Color</label>
                        <select name="color" class="form-select">
                            @foreach(['green','gold','blue','purple'] as $c)
                                <option value="{{ $c }}" {{ old('color', $statistic->color) == $c ? 'selected' : '' }}>{{ ucfirst($c) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Sort Order</label>
                        <input type="number" name="sort_order" class="form-control" value="{{ old('sort_order', $statistic->sort_order) }}" min="0">
                    </div>
                    <div class="form-check form-switch mb-3">
                        <input type="checkbox" name="is_active" class="form-check-input" id="isActive" {{ old('is_active', $statistic->is_active) ? 'checked' : '' }}>
                        <label class="form-check-label" for="isActive">Active</label>
                    </div>
                    <button type="submit" class="btn btn-primary btn-lg w-100"><i class="bi bi-check-lg"></i> Update</button>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection
