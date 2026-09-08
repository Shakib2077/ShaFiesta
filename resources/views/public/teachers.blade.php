@extends('layouts.public')
@section('title', 'Our Teachers')

@section('content')
<div class="pw-page-header">
    <div class="container">
        <h1>Our Teachers</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('public.home') }}">Home</a></li>
                <li class="breadcrumb-item active">Teachers</li>
            </ol>
        </nav>
    </div>
</div>

<section class="pw-section">
    <div class="container">
        <div class="pw-section-header text-center pw-animate">
            <div class="pw-label">Our Team</div>
            <h2>Dedicated Educators</h2>
            <p>Meet the passionate professionals who inspire our students every day.</p>
            <div class="pw-accent-line"></div>
        </div>
        <div class="row g-4">
            @forelse($teachers as $teacher)
            <div class="col-lg-3 col-md-4 col-6">
                <a href="{{ route('public.teacher.show', $teacher) }}" class="pw-teacher-card pw-animate">
                    <div class="pw-teacher-img-wrap">
                        @if($teacher->photo)
                            <img src="{{ asset('storage/'.$teacher->photo) }}" alt="{{ $teacher->name }}" class="pw-teacher-img" loading="lazy">
                        @else
                            <div class="pw-teacher-placeholder">{{ substr($teacher->name, 0, 1) }}</div>
                        @endif
                    </div>
                    <div class="pw-teacher-info">
                        <h5>{{ $teacher->name }}</h5>
                        <div class="pw-teacher-role">{{ $teacher->designation ?? 'Teacher' }}</div>
                    </div>
                </a>
            </div>
            @empty
            <div class="col-12 text-center py-5">
                <i class="bi bi-people fs-1" style="color:var(--pw-border);"></i>
                <p class="mt-3" style="color:var(--pw-text-muted);">No teachers found.</p>
            </div>
            @endforelse
        </div>
        <div class="mt-4">{{ $teachers->links() }}</div>
    </div>
</section>
@endsection
