@extends('layouts.app')

@section('title', 'Events')
@section('content')

<div class="page-head">
    <div>
        <h1 class="page-title">School Events</h1>
        <div class="page-sub">Calendar of upcoming activities — alerts show on the dashboard</div>
    </div>
    <a href="{{ route('events.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Add Event</a>
</div>

<div class="filter-bar">
    <form method="GET" class="row g-2 align-items-end">
        <div class="col-md-4 d-flex gap-2">
            <label class="form-check-label d-flex align-items-center gap-2 py-2">
                <input type="checkbox" class="form-check-input" name="upcoming" value="1" @checked(request()->boolean('upcoming')) onchange="this.form.submit()">
                Upcoming events only
            </label>
        </div>
    </form>
</div>

<div class="row g-3">
    @forelse($events as $event)
        <div class="col-md-6 col-lg-4">
            <div class="sf-card h-100">
                <div class="card-body p-0">
                    <div class="p-3 d-flex align-items-start gap-3">
                        <div class="text-center bg-primary-subtle rounded-3 px-3 py-2 flex-shrink-0" style="min-width:60px">
                            <div class="fw-bold text-primary fs-4 lh-1">{{ $event->event_date->format('d') }}</div>
                            <div class="fs-8 text-uppercase text-soft fw-bold">{{ $event->event_date->format('M') }}</div>
                        </div>
                        <div class="flex-grow-1">
                            <h6 class="fw-bold mb-1">{{ $event->title }}</h6>
                            <div class="fs-8 text-soft">
                                @if($event->start_time)<i class="bi bi-clock me-1"></i>{{ date('h:i A', strtotime($event->start_time)) }} · @endif
                                <i class="bi bi-pin-map me-1"></i>{{ $event->location ?: 'Venue TBA' }}
                            </div>
                            @if($event->description)<div class="fs-8 text-muted mt-1">{{ \Illuminate\Support\Str::limit($event->description, 90) }}</div>@endif
                        </div>
                    </div>
                    <div class="d-flex justify-content-between align-items-center px-3 py-2 border-top">
                        <span>{{ $event->event_date->diffForHumans() }}</span>
                        <div class="toolbar">
                            <a href="{{ route('events.edit', $event) }}" class="btn btn-sm btn-light border"><i class="bi bi-pencil"></i></a>
                            <form method="POST" action="{{ route('events.destroy', $event) }}" data-confirm="Delete event {{ $event->title }}?">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-soft-danger"><i class="bi bi-trash3"></i></button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12"><div class="sf-card"><div class="empty-state py-5"><i class="bi bi-calendar-x"></i><div class="es-title">No events found</div>Add school events to surface them as smart alerts.</div></div></div>
    @endforelse
</div>
<div class="mt-3">{{ $events->links() }}</div>
@endsection
