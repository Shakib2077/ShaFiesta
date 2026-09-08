@extends('layouts.public')
@section('title', 'Events')

@section('content')
<div class="pw-page-header">
    <div class="container">
        <h1>School Events</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('public.home') }}">Home</a></li>
                <li class="breadcrumb-item active">Events</li>
            </ol>
        </nav>
    </div>
</div>

<section class="pw-section">
    <div class="container">
        <div class="row g-3">
            @forelse($events as $event)
            <div class="col-md-6">
                <div class="pw-event-card pw-animate">
                    <div class="pw-event-date">
                        <div class="pw-day">{{ $event->event_date->format('d') }}</div>
                        <div class="pw-month">{{ $event->event_date->format('M') }}</div>
                    </div>
                    <div class="pw-event-info">
                        <h5>{{ $event->title }}</h5>
                        <div class="pw-event-meta">
                            @if($event->location)<i class="bi bi-geo-alt"></i> {{ $event->location }}@endif
                            @if($event->start_time) · <i class="bi bi-clock"></i> {{ $event->start_time }}@endif
                        </div>
                        @if($event->description)
                            <p style="margin-top:8px;font-size:0.88rem;color:var(--pw-text-muted);">{{ Str::limit($event->description, 120) }}</p>
                        @endif
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12 text-center py-5">
                <i class="bi bi-calendar-event fs-1" style="color:var(--pw-border);"></i>
                <p class="mt-3" style="color:var(--pw-text-muted);">No upcoming events.</p>
            </div>
            @endforelse
        </div>
        <div class="mt-4">{{ $events->links() }}</div>
    </div>
</section>
@endsection
