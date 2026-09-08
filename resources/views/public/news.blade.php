@extends('layouts.public')
@section('title', 'News')

@section('content')
<div class="pw-page-header">
    <div class="container">
        <h1>News & Announcements</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('public.home') }}">Home</a></li>
                <li class="breadcrumb-item active">News</li>
            </ol>
        </nav>
    </div>
</div>

<section class="pw-section">
    <div class="container">
        <div class="row g-4">
            @forelse($news as $article)
            <div class="col-md-4">
                <div class="pw-news-card pw-animate">
                    @if($article->featured_image)
                        <img src="{{ asset('storage/'.$article->featured_image) }}" alt="{{ $article->title }}" class="pw-news-img" loading="lazy">
                    @else
                        <div class="pw-news-img" style="display:flex;align-items:center;justify-content:center;">
                            <i class="bi bi-newspaper" style="font-size:2rem;color:var(--pw-secondary);opacity:0.15;"></i>
                        </div>
                    @endif
                    <div class="pw-news-body">
                        <span class="pw-news-cat">{{ ucfirst($article->category) }}</span>
                        <h5><a href="{{ route('public.news.show', $article) }}">{{ $article->title }}</a></h5>
                        <p class="pw-news-excerpt">{{ Str::limit($article->summary ?? strip_tags($article->content), 100) }}</p>
                        <div class="pw-news-meta">
                            <span>{{ $article->published_at?->format('M d, Y') }}</span>
                            <a href="{{ route('public.news.show', $article) }}" class="pw-read-more">Read More <i class="bi bi-arrow-right"></i></a>
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12 text-center py-5">
                <i class="bi bi-newspaper fs-1" style="color:var(--pw-border);"></i>
                <p class="mt-3" style="color:var(--pw-text-muted);">No news articles found.</p>
            </div>
            @endforelse
        </div>
        <div class="mt-4">{{ $news->links() }}</div>
    </div>
</section>
@endsection
