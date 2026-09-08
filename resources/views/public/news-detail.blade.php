@extends('layouts.public')
@section('title', $news->title)

@section('content')
<div class="pw-page-hero">
    <div class="container">
        <h1>{{ $news->title }}</h1>
        <div class="pw-breadcrumb">
            <a href="{{ route('public.home') }}">Home</a><span>/</span>
            <a href="{{ route('public.news') }}">News</a><span>/</span>
            <span>{{ Str::limit($news->title, 30) }}</span>
        </div>
    </div>
</div>

<section class="pw-section">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-8">
                @if($news->featured_image)
                    <img src="{{ asset('storage/'.$news->featured_image) }}" alt="{{ $news->title }}" style="width:100%;border-radius:var(--pw-radius-xl);margin-bottom:32px;" loading="lazy">
                @endif
                <div style="display:flex;gap:12px;align-items:center;margin-bottom:24px;">
                    <span class="pw-news-cat">{{ ucfirst($news->category) }}</span>
                    <span style="color:var(--pw-text-muted);font-size:0.88rem;">{{ $news->published_at?->format('F d, Y') }}</span>
                </div>
                <div style="font-size:1.05rem;line-height:1.85;color:var(--pw-text);">
                    {!! $news->content !!}
                </div>
            </div>
            <div class="col-lg-4">
                <div style="background:var(--pw-surface);border:1px solid var(--pw-border-light);border-radius:var(--pw-radius-lg);padding:28px;">
                    <h5 style="margin-bottom:20px;">Related News</h5>
                    @forelse($related as $item)
                        <div style="padding:12px 0;border-bottom:1px solid var(--pw-border-light);">
                            <h6 style="font-family:var(--pw-font);font-size:0.95rem;margin-bottom:4px;"><a href="{{ route('public.news.show', $item) }}" style="color:var(--pw-secondary);">{{ $item->title }}</a></h6>
                            <small style="color:var(--pw-text-muted);">{{ $item->published_at?->format('M d, Y') }}</small>
                        </div>
                    @empty
                        <p style="color:var(--pw-text-muted);font-size:0.9rem;">No related news.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
