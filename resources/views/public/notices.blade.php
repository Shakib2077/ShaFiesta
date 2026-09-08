@extends('layouts.public')
@section('title', 'Notices')

@section('content')
<div class="pw-page-header">
    <div class="container">
        <h1>School Notices</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('public.home') }}">Home</a></li>
                <li class="breadcrumb-item active">Notices</li>
            </ol>
        </nav>
    </div>
</div>

<section class="pw-section">
    <div class="container">
        <div class="row g-4">
            @forelse($notices as $notice)
            <div class="col-md-6">
                <div class="pw-notice-item pw-animate">
                    <div class="pw-notice-date">
                        <div class="day">{{ $notice->publish_date?->format('d') }}</div>
                        <div class="month">{{ $notice->publish_date?->format('M') }}</div>
                    </div>
                    <div>
                        <h5 style="font-family:var(--pw-font);font-size:0.95rem;font-weight:600;margin-bottom:4px;">{{ $notice->title }}</h5>
                        <small style="color:var(--pw-text-muted);">{{ Str::limit($notice->description, 150) }}</small>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12 text-center py-5">
                <i class="bi bi-megaphone fs-1" style="color:var(--pw-border);"></i>
                <p class="mt-3" style="color:var(--pw-text-muted);">No notices found.</p>
            </div>
            @endforelse
        </div>
        <div class="mt-4">{{ $notices->links() }}</div>
    </div>
</section>
@endsection
