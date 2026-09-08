@extends('layouts.public')
@section('title', 'Facilities')

@section('content')
<div class="pw-page-header">
    <div class="container">
        <h1>Our Facilities</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('public.home') }}">Home</a></li>
                <li class="breadcrumb-item active">Facilities</li>
            </ol>
        </nav>
    </div>
</div>

<section class="pw-section">
    <div class="container">
        <div class="pw-section-header text-center pw-animate">
            <div class="pw-label">Our Campus</div>
            <h2>World-Class Facilities</h2>
            <p>Modern infrastructure designed for comprehensive learning and development.</p>
            <div class="pw-accent-line"></div>
        </div>
        <div class="row g-4">
            @forelse($facilities as $facility)
            <div class="col-md-6">
                <div class="pw-facility-card pw-animate">
                    @if($facility->image_path)
                        <img src="{{ asset('storage/'.$facility->image_path) }}" alt="{{ $facility->title }}" loading="lazy">
                    @else
                        <div class="pw-facility-placeholder">
                            <i class="bi bi-{{ $facility->icon ?? 'building' }}"></i>
                        </div>
                    @endif
                    <div class="pw-facility-overlay">
                        <h5>{{ $facility->title }}</h5>
                        <p>{{ Str::limit($facility->description, 100) }}</p>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12 text-center py-5">
                <i class="bi bi-building fs-1" style="color:var(--pw-border);"></i>
                <p class="mt-3" style="color:var(--pw-text-muted);">No facilities listed.</p>
            </div>
            @endforelse
        </div>
    </div>
</section>
@endsection
