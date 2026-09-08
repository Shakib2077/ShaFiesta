@extends('layouts.public')
@section('title', 'Admission')

@section('content')
<div class="pw-page-header">
    <div class="container">
        <h1>Admission</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('public.home') }}">Home</a></li>
                <li class="breadcrumb-item active">Admission</li>
            </ol>
        </nav>
    </div>
</div>

<section class="pw-section">
    <div class="container">
        <div class="pw-about-grid">
            <div class="pw-animate">
                <div class="pw-label">Admission Information</div>
                <h2>Begin Your Journey With Us</h2>
                <p style="color:var(--pw-text-muted);line-height:1.8;margin-bottom:24px;">
                    {{ $websiteSettings['admission_info'] ?? ($settings->school_name ?? 'SHAFIESTA') . ' welcomes students who are eager to learn and grow. Our admission process is designed to be simple and transparent. Fill out the inquiry form and our admissions team will guide you through the process.' }}
                </p>
                <div class="pw-check-list">
                    <div class="pw-check-item"><i class="bi bi-check-circle-fill"></i> Simple Online Application</div>
                    <div class="pw-check-item"><i class="bi bi-check-circle-fill"></i> Transparent Admission Process</div>
                    <div class="pw-check-item"><i class="bi bi-check-circle-fill"></i> Merit-Based Selection</div>
                    <div class="pw-check-item"><i class="bi bi-check-circle-fill"></i> Affordable Fee Structure</div>
                </div>
            </div>
            <div class="pw-animate pw-animate-delay-2">
                @if(session('success'))
                    <div class="alert alert-success" style="border-radius:8px;border:none;background:#f0fdf4;color:#166534;padding:16px 20px;">
                        <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                    </div>
                @endif
                <form method="POST" action="{{ route('public.admission.store') }}" class="pw-form">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Student Name *</label>
                            <input type="text" name="student_name" class="form-control" value="{{ old('student_name') }}" placeholder="Enter student's full name" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Parent/Guardian Name *</label>
                            <input type="text" name="parent_name" class="form-control" value="{{ old('parent_name') }}" placeholder="Enter parent's name" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Phone Number *</label>
                            <input type="text" name="phone" class="form-control" value="{{ old('phone') }}" placeholder="01XXXXXXXXX" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Email Address</label>
                            <input type="email" name="email" class="form-control" value="{{ old('email') }}" placeholder="email@example.com">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Desired Class *</label>
                            <select name="desired_class" class="form-select" required>
                                <option value="">Select Class</option>
                                @foreach($classes ?? [] as $class)
                                    <option value="{{ $class->name }}" {{ old('desired_class') == $class->name ? 'selected' : '' }}>{{ $class->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Previous School</label>
                            <input type="text" name="previous_school" class="form-control" value="{{ old('previous_school') }}" placeholder="Previous school name">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Message</label>
                            <textarea name="message" class="form-control" rows="3" placeholder="Any additional information...">{{ old('message') }}</textarea>
                        </div>
                        <div class="col-12">
                            <button type="submit" class="pw-btn pw-btn-primary pw-btn-lg" style="width:100%;justify-content:center;">
                                <i class="bi bi-send"></i> Submit Inquiry
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>
@endsection
