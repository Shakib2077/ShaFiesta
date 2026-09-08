@extends('layouts.public')
@section('title', 'Achievements')

@section('content')
<div class="pw-page-header">
    <div class="container">
        <h1>Achievements</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('public.home') }}">Home</a></li>
                <li class="breadcrumb-item active">Achievements</li>
            </ol>
        </nav>
    </div>
</div>

<section class="pw-section">
    <div class="container">
        <div class="pw-section-header text-center pw-animate">
            <div class="pw-label">Our Achievements</div>
            <h2>Celebrating Excellence</h2>
            <p>Our students consistently achieve outstanding results in academics, sports and cultural activities.</p>
            <div class="pw-accent-line"></div>
        </div>
        <div class="row g-4">
            @forelse($achievements as $ach)
            <div class="col-md-4 col-6">
                <div class="pw-feature pw-animate text-center">
                    <div class="pw-feature-icon" style="background:var(--pw-accent-light);color:var(--pw-accent);margin:0 auto 16px;"><i class="bi bi-trophy-fill"></i></div>
                    <h4 style="font-family:var(--pw-font);font-size:0.95rem;">{{ $ach->title }}</h4>
                    <p style="font-size:0.82rem;">{{ $ach->type ?? 'Achievement' }}</p>
                    @if($ach->student)
                        <small style="color:var(--pw-secondary);font-weight:600;">{{ $ach->student->name }}</small>
                    @endif
                </div>
            </div>
            @empty
            <div class="col-12 text-center py-5">
                <i class="bi bi-trophy fs-1" style="color:var(--pw-border);"></i>
                <p class="mt-3" style="color:var(--pw-text-muted);">No achievements listed yet.</p>
            </div>
            @endforelse
        </div>
    </div>
</section>
@endsection
