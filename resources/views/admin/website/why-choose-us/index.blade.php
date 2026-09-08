@extends('layouts.app')
@section('title', 'Why Choose Us')

@section('content')
<div class="page-head">
    <div>
        <h1 class="page-title">Why Choose Us</h1>
        <p class="page-sub">Manage the "Why Families Choose Us" feature cards on the homepage</p>
    </div>
    <a href="{{ route('admin.why-choose-us.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Add Feature</a>
</div>

@if(session('success'))
<div class="alert alert-success alert-dismissible fade show"><i class="bi bi-check-circle me-2"></i>{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
@endif

<div class="row g-4">
    @forelse($features as $feature)
    <div class="col-md-4">
        <div class="sf-card h-100">
            <div class="card-body text-center">
                <div style="width:56px;height:56px;border-radius:14px;display:inline-flex;align-items:center;justify-content:center;margin-bottom:16px;background:var(--pw-{{ $feature->color }}-light, #e8f5ee);color:var(--pw-{{ $feature->color }}, #0d6b3d);">
                    <i class="bi bi-{{ $feature->icon ?? 'check-circle' }} fs-4"></i>
                </div>
                <h5>{{ $feature->title }}</h5>
                <p class="text-muted small">{{ Str::limit($feature->description, 120) }}</p>
                <div class="d-flex gap-2 justify-content-center mt-3">
                    <span class="badge bg-{{ $feature->is_active ? 'success' : 'secondary' }}">{{ $feature->is_active ? 'Active' : 'Inactive' }}</span>
                    <a href="{{ route('admin.why-choose-us.edit', $feature) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i> Edit</a>
                    <form method="POST" action="{{ route('admin.why-choose-us.destroy', $feature) }}" onsubmit="return confirm('Delete?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @empty
    <div class="col-12 text-center py-5 text-muted">No features yet. Click "Add Feature" to create one.</div>
    @endforelse
</div>
@endsection
