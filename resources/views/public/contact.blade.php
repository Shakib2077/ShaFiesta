@extends('layouts.public')
@section('title', 'Contact Us')

@section('content')
<div class="pw-page-header">
    <div class="container">
        <h1>Contact Us</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('public.home') }}">Home</a></li>
                <li class="breadcrumb-item active">Contact</li>
            </ol>
        </nav>
    </div>
</div>

<section class="pw-section">
    <div class="container">
        <div class="pw-about-grid">
            <div class="pw-animate">
                <div class="pw-label">Get In Touch</div>
                <h2>We'd Love to Hear From You</h2>
                <p style="color:var(--pw-text-muted);line-height:1.8;margin-bottom:32px;">
                    Whether you have a question about admissions, programs, or anything else, our team is ready to answer all your questions.
                </p>

                <div class="pw-check-list">
                    @if($settings->address ?? null)
                    <div class="pw-check-item"><i class="bi bi-geo-alt-fill" style="color:var(--pw-secondary);"></i> {{ $settings->address }}</div>
                    @endif
                    @if($settings->phone ?? null)
                    <div class="pw-check-item"><i class="bi bi-telephone-fill" style="color:var(--pw-secondary);"></i> {{ $settings->phone }}</div>
                    @endif
                    @if($settings->email ?? null)
                    <div class="pw-check-item"><i class="bi bi-envelope-fill" style="color:var(--pw-secondary);"></i> {{ $settings->email }}</div>
                    @endif
                    <div class="pw-check-item"><i class="bi bi-clock-fill" style="color:var(--pw-secondary);"></i> {{ $websiteSettings['office_hours'] ?? 'Sunday – Thursday: 8:00 AM – 4:00 PM' }}</div>
                </div>
            </div>
            <div class="pw-animate pw-animate-delay-2">
                @if(session('success'))
                    <div class="alert alert-success" style="border-radius:8px;border:none;background:#f0fdf4;color:#166534;padding:16px 20px;">
                        <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                    </div>
                @endif
                <form method="POST" action="{{ route('public.contact.store') }}" class="pw-form">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Name *</label>
                            <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Email *</label>
                            <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Phone</label>
                            <input type="text" name="phone" class="form-control" value="{{ old('phone') }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Subject</label>
                            <input type="text" name="subject" class="form-control" value="{{ old('subject') }}">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Message *</label>
                            <textarea name="message" class="form-control" rows="5" required>{{ old('message') }}</textarea>
                        </div>
                        <div class="col-12">
                            <button type="submit" class="pw-btn pw-btn-primary pw-btn-lg" style="width:100%;justify-content:center;">
                                <i class="bi bi-send"></i> Send Message
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>
@endsection
