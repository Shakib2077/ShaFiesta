@extends('layouts.public')
@section('title', 'Downloads')

@section('content')
<div class="pw-page-header">
    <div class="container">
        <h1>Download Center</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('public.home') }}">Home</a></li>
                <li class="breadcrumb-item active">Downloads</li>
            </ol>
        </nav>
    </div>
</div>

<section class="pw-section">
    <div class="container">
        <div class="row g-3">
            @forelse($downloads as $download)
            <div class="col-md-6">
                <div class="pw-download-item pw-animate">
                    <div class="pw-download-icon"><i class="bi bi-file-earmark-arrow-down"></i></div>
                    <div class="pw-download-info">
                        <h6>{{ $download->title }}</h6>
                        <small>{{ ucfirst($download->category) }} · {{ $download->created_at->format('M d, Y') }}</small>
                    </div>
                    <a href="{{ route('public.downloads.file', $download) }}" class="pw-btn pw-btn-sm pw-btn-primary" download>
                        <i class="bi bi-download"></i> Download
                    </a>
                </div>
            </div>
            @empty
            <div class="col-12 text-center py-5">
                <i class="bi bi-download fs-1" style="color:var(--pw-border);"></i>
                <p class="mt-3" style="color:var(--pw-text-muted);">No downloads available.</p>
            </div>
            @endforelse
        </div>
    </div>
</section>
@endsection
