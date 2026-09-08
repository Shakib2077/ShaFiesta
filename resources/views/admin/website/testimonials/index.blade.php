@extends('layouts.app')
@section('title', 'Testimonials')

@section('content')
<div class="page-head">
    <div>
        <h1 class="page-title">Testimonials</h1>
        <p class="page-sub">Manage parent/student testimonials shown on the website</p>
    </div>
    <a href="{{ route('admin.testimonials.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Add Testimonial</a>
</div>

@if(session('success'))
<div class="alert alert-success alert-dismissible fade show"><i class="bi bi-check-circle me-2"></i>{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
@endif

<div class="row g-4">
    @forelse($testimonials as $t)
    <div class="col-md-4">
        <div class="sf-card h-100">
            <div class="card-body">
                <div class="d-flex align-items-center gap-3 mb-3">
                    @if($t->photo)
                        <img src="{{ asset('storage/'.$t->photo) }}" alt="{{ $t->name }}" style="width:50px;height:50px;border-radius:50%;object-fit:cover;">
                    @else
                        <div style="width:50px;height:50px;border-radius:50%;background:var(--pw-primary-light);color:var(--pw-primary);display:flex;align-items:center;justify-content:center;font-weight:700;">{{ substr($t->name, 0, 1) }}</div>
                    @endif
                    <div>
                        <strong>{{ $t->name }}</strong>
                        <div class="text-muted small">{{ $t->designation ?? 'Parent' }}</div>
                    </div>
                </div>
                <div class="mb-2">
                    @for($i = 1; $i <= 5; $i++)
                        <i class="bi bi-star{{ $i <= $t->rating ? '-fill' : '' }}" style="color:{{ $i <= $t->rating ? '#f59e0b' : '#ddd' }};"></i>
                    @endfor
                </div>
                <p class="text-muted small">"{{ Str::limit($t->content, 150) }}"</p>
                <div class="d-flex gap-2 align-items-center">
                    <span class="badge bg-{{ $t->is_published ? 'success' : 'secondary' }}">{{ $t->is_published ? 'Published' : 'Draft' }}</span>
                    <a href="{{ route('admin.testimonials.edit', $t) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                    <form method="POST" action="{{ route('admin.testimonials.destroy', $t) }}" onsubmit="return confirm('Delete?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @empty
    <div class="col-12 text-center py-5 text-muted">No testimonials yet.</div>
    @endforelse
</div>
@endsection
