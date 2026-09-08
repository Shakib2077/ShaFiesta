@extends('layouts.public')
@section('title', $teacher->name)

@section('content')
<div class="pw-page-header">
    <div class="container">
        <h1>{{ $teacher->name }}</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('public.home') }}">Home</a></li>
                <li class="breadcrumb-item"><a href="{{ route('public.teachers') }}">Teachers</a></li>
                <li class="breadcrumb-item active">{{ $teacher->name }}</li>
            </ol>
        </nav>
    </div>
</div>

<section class="pw-section">
    <div class="container">
        <div class="pw-about-grid">
            <div class="pw-about-visual pw-animate text-center">
                @if($teacher->photo)
                    <img src="{{ asset('storage/'.$teacher->photo) }}" alt="{{ $teacher->name }}" style="width:100%;max-width:360px;border-radius:var(--pw-radius-xl);object-fit:cover;box-shadow:var(--pw-shadow-md);">
                @else
                    <div style="width:100%;max-width:360px;height:400px;border-radius:var(--pw-radius-xl);background:linear-gradient(135deg,var(--pw-secondary-light),#d4e8e8);display:inline-flex;align-items:center;justify-content:center;box-shadow:var(--pw-shadow-md);">
                        <i class="bi bi-person" style="font-size:5rem;color:var(--pw-secondary);opacity:0.15;"></i>
                    </div>
                @endif
            </div>
            <div class="pw-about-content pw-animate pw-animate-delay-2">
                <div class="pw-label">{{ $teacher->designation ?? 'Teacher' }}</div>
                <h2>{{ $teacher->name }}</h2>
                <div class="row g-3 mt-3">
                    @if($teacher->email)
                    <div class="col-sm-6"><strong style="color:var(--pw-primary);">Email:</strong> {{ $teacher->email }}</div>
                    @endif
                    @if($teacher->phone)
                    <div class="col-sm-6"><strong style="color:var(--pw-primary);">Phone:</strong> {{ $teacher->phone }}</div>
                    @endif
                    @if($teacher->gender)
                    <div class="col-sm-6"><strong style="color:var(--pw-primary);">Gender:</strong> {{ ucfirst($teacher->gender) }}</div>
                    @endif
                    @if($teacher->qualification)
                    <div class="col-sm-6"><strong style="color:var(--pw-primary);">Qualification:</strong> {{ $teacher->qualification }}</div>
                    @endif
                    @if($teacher->joining_date)
                    <div class="col-sm-6"><strong style="color:var(--pw-primary);">Joined:</strong> {{ $teacher->joining_date->format('M d, Y') }}</div>
                    @endif
                    <div class="col-sm-6"><strong style="color:var(--pw-primary);">Status:</strong> <span style="color:var(--pw-secondary);font-weight:600;">{{ ucfirst($teacher->status) }}</span></div>
                    @if($teacher->address)
                    <div class="col-12"><strong style="color:var(--pw-primary);">Address:</strong> {{ $teacher->address }}</div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
