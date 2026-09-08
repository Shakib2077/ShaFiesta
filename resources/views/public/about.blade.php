@extends('layouts.public')
@section('title', 'About Us')

@section('content')
<div class="pw-page-header">
    <div class="container">
        <h1>About Our School</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('public.home') }}">Home</a></li>
                <li class="breadcrumb-item active">About</li>
            </ol>
        </nav>
    </div>
</div>

<section class="pw-section">
    <div class="container">
        <div class="pw-about-grid">
            <div class="pw-about-visual pw-animate">
                @if($settings && $settings->school_logo)
                    <img src="{{ asset('storage/'.$settings->school_logo) }}" alt="{{ $settings->school_name }}" class="pw-about-img">
                @else
                    <div class="pw-about-img-placeholder"><i class="bi bi-building"></i></div>
                @endif
                <div class="pw-about-badge">
                    <div class="num">{{ $settings->established_year ?? '2010' }}</div>
                    <div class="label">Established</div>
                </div>
            </div>
            <div class="pw-about-content pw-animate pw-animate-delay-2">
                <div class="pw-label">About {{ $settings->school_name ?? 'SHAFIESTA' }}</div>
                <h2>Our Story</h2>
                <p>{{ $websiteSettings['about_history'] ?? $websiteSettings['welcome_message'] ?? ($settings->school_name ?? 'SHAFIESTA') . ' has been dedicated to providing quality education since its establishment. Our mission is to nurture young minds and prepare them for a successful future through a blend of academic excellence and character development.' }}</p>
                <div class="pw-check-list">
                    <div class="pw-check-item"><i class="bi bi-check-circle-fill"></i> Academic Excellence</div>
                    <div class="pw-check-item"><i class="bi bi-check-circle-fill"></i> Character Development</div>
                    <div class="pw-check-item"><i class="bi bi-check-circle-fill"></i> Modern Facilities</div>
                    <div class="pw-check-item"><i class="bi bi-check-circle-fill"></i> Dedicated Faculty</div>
                </div>
            </div>
        </div>
    </div>
</section>

@if($websiteSettings['about_mission'] ?? null)
<section class="pw-section pw-section-alt">
    <div class="container">
        <div class="row g-5">
            <div class="col-md-6">
                <div class="pw-feature" style="background:var(--pw-surface);border:1px solid var(--pw-border-light);border-radius:var(--pw-radius-lg);padding:40px;">
                    <div class="pw-feature-icon" style="background:var(--pw-secondary-light);color:var(--pw-secondary);"><i class="bi bi-bullseye"></i></div>
                    <h4>Our Mission</h4>
                    <p>{{ $websiteSettings['about_mission'] }}</p>
                </div>
            </div>
            @if($websiteSettings['about_vision'] ?? null)
            <div class="col-md-6">
                <div class="pw-feature" style="background:var(--pw-surface);border:1px solid var(--pw-border-light);border-radius:var(--pw-radius-lg);padding:40px;">
                    <div class="pw-feature-icon" style="background:var(--pw-accent-light);color:var(--pw-accent);"><i class="bi bi-eye"></i></div>
                    <h4>Our Vision</h4>
                    <p>{{ $websiteSettings['about_vision'] }}</p>
                </div>
            </div>
            @endif
        </div>
    </div>
</section>
@endif

@if($teachers->count())
<section class="pw-section">
    <div class="container">
        <div class="pw-section-header text-center pw-animate">
            <div class="pw-label">Our Team</div>
            <h2>Meet Our Dedicated Teachers</h2>
            <div class="pw-accent-line"></div>
        </div>
        <div class="row g-4">
            @foreach($teachers->take(8) as $teacher)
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
            @endforeach
        </div>
    </div>
</section>
@endif
@endsection
