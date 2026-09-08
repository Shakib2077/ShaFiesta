@extends('layouts.app')
@section('title', 'Conflict Summary')
@section('content')
<div class="page-head">
    <h1 class="page-title">Conflict Summary</h1>
    <p class="page-sub">Detected scheduling conflicts across routines and examinations</p>
</div>

{{-- Summary Stats --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="summary-pill {{ $critical_count > 0 ? 'border-danger' : '' }}">
            <span class="sp-ic stat-tile-5"><i class="bi bi-exclamation-octagon"></i></span>
            <div><div class="sp-v">{{ $critical_count }}</div><div class="sp-l">Critical</div></div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="summary-pill {{ $warning_count > 0 ? 'border-warning' : '' }}">
            <span class="sp-ic stat-tile-4"><i class="bi bi-exclamation-triangle"></i></span>
            <div><div class="sp-v">{{ $warning_count }}</div><div class="sp-l">Warnings</div></div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="summary-pill">
            <span class="sp-ic stat-tile-6"><i class="bi bi-check-circle"></i></span>
            <div><div class="sp-v">{{ $total }}</div><div class="sp-l">Total Found</div></div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="summary-pill">
            <span class="sp-ic stat-tile-2"><i class="bi bi-shield-check"></i></span>
            <div><div class="sp-v">{{ $critical_count === 0 ? 'Clear' : 'Issues' }}</div><div class="sp-l">Status</div></div>
        </div>
    </div>
</div>

@if($total === 0)
    <div class="sf-card">
        <div class="card-body">
            <div class="empty-state py-5">
                <i class="bi bi-shield-check text-success" style="font-size:3rem"></i>
                <div class="es-title">No Conflicts Detected</div>
                <p class="fs-8 text-soft">All routines and exam schedules are conflict-free.</p>
            </div>
        </div>
    </div>
@else
    {{-- Filter Tabs --}}
    <div class="filter-bar mb-4">
        <div class="toolbar">
            <button class="btn btn-sm btn-primary conflict-filter" data-filter="all">All ({{ $total }})</button>
            <button class="btn btn-sm btn-outline-danger conflict-filter" data-filter="critical">Critical ({{ $critical_count }})</button>
            <button class="btn btn-sm btn-outline-warning conflict-filter" data-filter="warning">Warnings ({{ $warning_count }})</button>
            <button class="btn btn-sm btn-outline-secondary conflict-filter" data-filter="routine">Routine</button>
            <button class="btn btn-sm btn-outline-secondary conflict-filter" data-filter="exam">Exams</button>
        </div>
    </div>

    <div class="row g-3" id="conflict-list">
        @foreach($all as $conflict)
            <div class="col-md-6 col-lg-4 conflict-item" data-severity="{{ $conflict['severity'] }}" data-module="{{ $conflict['module'] }}">
                <div class="sf-card h-100 border-{{ $conflict['severity'] === 'critical' ? 'danger' : 'warning' }}" style="border-left:4px solid var(--bs-{{ $conflict['severity'] === 'critical' ? 'danger' : 'warning' }})">
                    <div class="card-body">
                        <div class="d-flex align-items-start gap-3">
                            <span class="stat-tile-{{ $conflict['severity'] === 'critical' ? '5' : '4' }} rounded-3 p-2" style="font-size:1.1rem">
                                <i class="bi {{ $conflict['severity'] === 'critical' ? 'bi-exclamation-octagon' : 'bi-exclamation-triangle' }}"></i>
                            </span>
                            <div class="flex-grow-1">
                                <div class="d-flex justify-content-between align-items-start mb-1">
                                    <h6 class="fw-bold mb-0" style="font-size:.85rem">{{ $conflict['title'] }}</h6>
                                    <span class="badge text-bg-{{ $conflict['severity'] === 'critical' ? 'danger' : 'warning' }} ms-2">
                                        {{ ucfirst($conflict['severity']) }}
                                    </span>
                                </div>
                                <p class="fs-8 text-soft mb-1">{{ $conflict['message'] }}</p>
                                <div class="fs-8">
                                    <span class="badge text-bg-light">{{ ucfirst($conflict['module']) }}</span>
                                    @if(!empty($conflict['details']))
                                        <span class="text-muted ms-1">{{ $conflict['details'] }}</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endif
@endsection

@push('scripts')
<script>
document.querySelectorAll('.conflict-filter').forEach(btn => {
    btn.addEventListener('click', function() {
        const filter = this.dataset.filter;
        document.querySelectorAll('.conflict-filter').forEach(b => { b.classList.remove('btn-primary'); b.classList.add('btn-outline-secondary'); b.classList.remove('btn-outline-danger'); b.classList.remove('btn-outline-warning'); });
        this.classList.add('btn-primary');
        this.classList.remove('btn-outline-secondary');
        if (filter === 'critical') this.classList.add('btn-outline-danger');
        if (filter === 'warning') this.classList.add('btn-outline-warning');

        document.querySelectorAll('.conflict-item').forEach(item => {
            if (filter === 'all') { item.style.display = ''; return; }
            if (filter === 'routine' || filter === 'exam') {
                item.style.display = item.dataset.module === filter ? '' : 'none';
            } else {
                item.style.display = item.dataset.severity === filter ? '' : 'none';
            }
        });
    });
});
</script>
@endpush
