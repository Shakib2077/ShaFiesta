@extends('layouts.public')
@section('title', 'Videos')

@section('content')
<div class="pw-page-header">
    <div class="container">
        <h1>Life at {{ $settings->school_name ?? 'SHAFIESTA' }}</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('public.home') }}">Home</a></li>
                <li class="breadcrumb-item active">Videos</li>
            </ol>
        </nav>
    </div>
</div>

<section class="pw-section">
    <div class="container">
        <div class="row g-4">
            @forelse($videos as $video)
            <div class="col-md-6">
                <div class="pw-notice-item pw-animate" style="flex-direction:column;gap:0;padding:0;overflow:hidden;">
                    <div style="position:relative;padding-top:56.25%;background:#000;">
                        <iframe src="{{ $video->youtube_url }}" style="position:absolute;top:0;left:0;width:100%;height:100%;border:0;" allowfullscreen loading="lazy" title="{{ $video->title }}"></iframe>
                    </div>
                    <div style="padding:20px;">
                        <h5 style="font-family:var(--pw-font);font-size:1rem;font-weight:600;margin-bottom:4px;">{{ $video->title }}</h5>
                        @if($video->description)
                            <p style="font-size:0.88rem;color:var(--pw-text-muted);margin:0;">{{ Str::limit($video->description, 120) }}</p>
                        @endif
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12 text-center py-5">
                <i class="bi bi-play-circle fs-1" style="color:var(--pw-border);"></i>
                <p class="mt-3" style="color:var(--pw-text-muted);">No videos available.</p>
            </div>
            @endforelse
        </div>
    </div>
</section>
@endsection
