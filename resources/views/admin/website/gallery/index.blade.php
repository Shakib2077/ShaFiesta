@extends('layouts.app')
@section('title', 'Gallery Management')

@section('content')
<div class="page-head">
    <div>
        <h1 class="page-title">Gallery Management</h1>
        <p class="page-sub">Manage photos for the public website gallery</p>
    </div>
    <div class="toolbar">
        <a href="{{ route('admin.gallery.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Upload Photo</a>
    </div>
</div>

<div class="sf-card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span>All Gallery Images</span>
        <form method="GET" class="d-flex gap-2">
            <select name="category" class="form-select form-select-sm" style="width:150px;">
                <option value="">All Categories</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat }}" {{ request('category') === $cat ? 'selected' : '' }}>{{ ucfirst($cat) }}</option>
                @endforeach
            </select>
            <button class="btn btn-sm btn-light"><i class="bi bi-search"></i></button>
        </form>
    </div>
    <div class="card-body">
        <div class="row g-3">
            @forelse($images as $image)
            <div class="col-6 col-md-3">
                <div class="position-relative" style="border-radius:12px;overflow:hidden;">
                    <img src="{{ asset('storage/'.$image->image_path) }}" alt="{{ $image->title }}"
                         style="width:100%;height:180px;object-fit:cover;">
                    <div class="position-absolute bottom-0 start-0 end-0 p-2" style="background:linear-gradient(transparent,rgba(0,0,0,0.7));">
                        <small class="text-white fw-bold">{{ $image->title }}</small>
                        <div class="mt-1">
                            <span class="badge {{ $image->is_published ? 'text-bg-success' : 'text-bg-secondary' }}">{{ $image->is_published ? 'Published' : 'Draft' }}</span>
                        </div>
                    </div>
                    <form method="POST" action="{{ route('admin.gallery.destroy', $image) }}" class="position-absolute top-0 end-0 m-1" onsubmit="return confirm('Delete?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-danger"><i class="bi bi-trash"></i></button>
                    </form>
                </div>
            </div>
            @empty
            <div class="col-12 empty-state">No images uploaded yet.</div>
            @endforelse
        </div>
    </div>
    <div class="card-footer">{{ $images->links() }}</div>
</div>
@endsection
