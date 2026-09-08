@extends('layouts.public')
@section('title', 'Gallery')

@section('content')
<div class="pw-page-header">
    <div class="container">
        <h1>Photo Gallery</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('public.home') }}">Home</a></li>
                <li class="breadcrumb-item active">Gallery</li>
            </ol>
        </nav>
    </div>
</div>

<section class="pw-section">
    <div class="container">
        @if($categories->count() > 1)
        <div class="text-center mb-4">
            <a href="{{ route('public.gallery') }}" class="pw-btn pw-btn-sm {{ !request('category') ? 'pw-btn-primary' : 'pw-btn-outline' }}">All</a>
            @foreach($categories as $cat)
                <a href="{{ route('public.gallery', ['category' => $cat]) }}" class="pw-btn pw-btn-sm {{ request('category') == $cat ? 'pw-btn-primary' : 'pw-btn-outline' }}">{{ ucfirst($cat) }}</a>
            @endforeach
        </div>
        @endif

        <div class="pw-gallery-grid">
            @forelse($galleries as $image)
            <div class="pw-gallery-item pw-animate">
                <img src="{{ asset('storage/'.$image->image_path) }}" alt="{{ $image->title }}" loading="lazy">
                <div class="pw-gallery-overlay">
                    <div class="pw-gallery-overlay-text">{{ $image->title }}</div>
                </div>
            </div>
            @empty
            <div class="col-12 text-center py-5">
                <i class="bi bi-images fs-1" style="color:var(--pw-border);"></i>
                <p class="mt-3" style="color:var(--pw-text-muted);">No gallery images found.</p>
            </div>
            @endforelse
        </div>
        <div class="mt-4">{{ $galleries->links() }}</div>
    </div>
</section>
@endsection
