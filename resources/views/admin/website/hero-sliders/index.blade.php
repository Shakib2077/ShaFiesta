@extends('layouts.app')
@section('title', 'Hero Sliders')

@section('content')
<div class="page-head">
    <div>
        <h1 class="page-title">Hero Sliders</h1>
        <p class="page-sub">Manage the homepage hero carousel slides</p>
    </div>
    <a href="{{ route('admin.hero-sliders.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Add Slide</a>
</div>

@if(session('success'))
<div class="alert alert-success alert-dismissible fade show"><i class="bi bi-check-circle me-2"></i>{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
@endif

<div class="sf-card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table sf-table mb-0">
                <thead>
                    <tr>
                        <th style="width:50px">Order</th>
                        <th>Image</th>
                        <th>Title</th>
                        <th>Subtitle</th>
                        <th>Button</th>
                        <th>Status</th>
                        <th style="width:120px">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($slides as $slide)
                    <tr>
                        <td>{{ $slide->sort_order }}</td>
                        <td>
                            @if($slide->image_path)
                                <img src="{{ asset('storage/'.$slide->image_path) }}" alt="{{ $slide->title }}" style="width:80px;height:50px;object-fit:cover;border-radius:8px;">
                            @else
                                <div style="width:80px;height:50px;background:#e8f5ee;border-radius:8px;display:flex;align-items:center;justify-content:center;"><i class="bi bi-image"></i></div>
                            @endif
                        </td>
                        <td><strong>{{ $slide->title }}</strong></td>
                        <td>{{ Str::limit($slide->subtitle, 50) }}</td>
                        <td>{{ $slide->button_text ?? 'N/A' }}</td>
                        <td><span class="badge bg-{{ $slide->is_active ? 'success' : 'secondary' }}">{{ $slide->is_active ? 'Active' : 'Inactive' }}</span></td>
                        <td>
                            <div class="d-flex gap-1">
                                <a href="{{ route('admin.hero-sliders.edit', $slide) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                                <form method="POST" action="{{ route('admin.hero-sliders.destroy', $slide) }}" onsubmit="return confirm('Delete this slide?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="text-center py-4 text-muted">No hero slides yet. Click "Add Slide" to create one.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
