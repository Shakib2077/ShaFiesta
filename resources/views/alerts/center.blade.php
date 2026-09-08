@extends('layouts.app')
@section('title', 'Smart Alert Center')

@section('content')
<div class="page-head">
    <div>
        <h1 class="page-title">Smart Alert Center</h1>
        <p class="page-sub">Automated system alerts and notifications across all modules</p>
    </div>
</div>

{{-- Priority Stats --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="summary-pill {{ $stats['critical'] > 0 ? 'border-danger' : '' }}">
            <span class="sp-ic stat-tile-5"><i class="bi bi-exclamation-octagon"></i></span>
            <div><div class="sp-v">{{ $stats['critical'] }}</div><div class="sp-l">Critical</div></div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="summary-pill {{ $stats['warning'] > 0 ? 'border-warning' : '' }}">
            <span class="sp-ic stat-tile-4"><i class="bi bi-exclamation-triangle"></i></span>
            <div><div class="sp-v">{{ $stats['warning'] }}</div><div class="sp-l">Warning</div></div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="summary-pill">
            <span class="sp-ic stat-tile-2"><i class="bi bi-info-circle"></i></span>
            <div><div class="sp-v">{{ $stats['info'] }}</div><div class="sp-l">Information</div></div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="summary-pill">
            <span class="sp-ic stat-tile-6"><i class="bi bi-check-circle"></i></span>
            <div><div class="sp-v">{{ $stats['success'] }}</div><div class="sp-l">Success</div></div>
        </div>
    </div>
</div>

{{-- Module Filter --}}
<div class="filter-bar mb-4">
    <div class="toolbar">
        @foreach($modules as $key => $label)
            <a href="{{ $key === 'all' ? route('alerts.center') : route('alerts.center', ['module' => $key]) }}"
               class="btn btn-sm {{ ($selectedModule ?? 'all') === $key ? 'btn-primary' : 'btn-light border' }}">
                {{ $label }}
            </a>
        @endforeach
    </div>
</div>

{{-- Alerts List --}}
@if(empty($alerts))
    <div class="sf-card">
        <div class="card-body">
            <div class="empty-state py-5">
                <i class="bi bi-shield-check text-success"></i>
                <div class="es-title">All Clear</div>
                <p class="fs-8 text-soft">No alerts detected. The system is running smoothly.</p>
            </div>
        </div>
    </div>
@else
    <div class="row g-3">
        @foreach($alerts as $alert)
            <div class="col-md-6 col-lg-4">
                <a href="{{ $alert['url'] }}" class="text-decoration-none">
                    <div class="sf-card h-100 alert-tile-card border-{{ $alert['color'] }}" style="border-left:4px solid var(--bs-{{ $alert['color'] }})">
                        <div class="card-body">
                            <div class="d-flex align-items-start gap-3">                                    @php $tileClass = match($alert['priority']) { 'critical' => '5', 'warning' => '4', 'info' => '2', default => '6' }; @endphp
                                    <span class="stat-tile-{{ $tileClass }} rounded-3 p-2" style="font-size:1.2rem">
                                    <i class="bi {{ $alert['icon'] }}"></i>
                                </span>
                                <div class="flex-grow-1">
                                    <div class="d-flex justify-content-between align-items-start mb-1">
                                        <h6 class="fw-bold mb-0" style="font-size:.9rem;color:#1e293b">{{ $alert['title'] }}</h6>
                                        <span class="badge text-bg-{{ $alert['color'] }} ms-2">{{ $alert['count'] }}</span>
                                    </div>
                                    <p class="fs-8 text-soft mb-0">{{ $alert['body'] }}</p>
                                    <div class="fs-8 mt-2">
                                        <span class="badge text-bg-light">{{ ucfirst($alert['module']) }}</span>
                                        @php $priorityColor = match($alert['priority']) { 'critical' => 'danger', 'warning' => 'warning', 'info' => 'info', default => 'success' }; @endphp
                                        <span class="badge text-bg-{{ $priorityColor }}">{{ ucfirst($alert['priority']) }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
        @endforeach
    </div>
@endif
@endsection
