@extends('layouts.app')
@section('title', 'School Calendar')
@section('content')
<div class="page-head d-flex justify-content-between align-items-center">
    <div><h1 class="page-title">School Calendar</h1><p class="page-sub">Academic events, exams, and important dates</p></div>
    <a href="{{ route('bulk.print-center') }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-printer"></i> Print Center</a>
</div>

{{-- Filters --}}
<div class="filter-bar mb-4">
    <div class="toolbar">
        @php $filters = ['all'=>'All', 'exam'=>'Exams', 'event'=>'Events', 'notice'=>'Notices']; @endphp
        @foreach($filters as $key => $label)
            <a href="{{ route('calendar.index', ['filter' => $key, 'year' => $year]) }}"
               class="btn btn-sm {{ $filter === $key ? 'btn-primary' : 'btn-light border' }}">{{ $label }}</a>
        @endforeach
    </div>
</div>

<div class="row g-4">
    {{-- Calendar Grid --}}
    <div class="col-lg-8">
        <div class="sf-card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h6 class="fw-bold mb-0">{{ $year }} Calendar — {{ $items->count() }} item(s)</h6>
                <select class="form-select form-select-sm" style="width:auto" onchange="window.location='{{ route('calendar.index', ['filter' => $filter]) }}?year='+this.value">
                    @for($y = now()->year - 2; $y <= now()->year + 1; $y++)
                        <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>{{ $y }}</option>
                    @endfor
                </select>
            </div>
            <div class="card-body">
                @forelse($items as $item)
                    <div class="d-flex align-items-start gap-3 py-3 {{ !$loop->last ? 'border-bottom' : '' }}">
                        <div class="stat-tile-{{ $item['color'] === 'danger' ? '5' : ($item['color'] === 'success' ? '6' : '2') }} rounded-3 p-2" style="min-width:40px;text-align:center">
                            <i class="bi {{ $item['icon'] }}"></i>
                        </div>
                        <div class="flex-grow-1">
                            <div class="d-flex justify-content-between align-items-center">
                                <h6 class="fw-bold mb-0" style="font-size:.85rem">{{ $item['title'] }}</h6>
                                <span class="badge text-bg-{{ $item['color'] }}">{{ ucfirst($item['type']) }}</span>
                            </div>
                            <div class="fs-8 text-muted mt-1">
                                <i class="bi bi-calendar3"></i> {{ school_date($item['start']) }}
                                @if($item['end'] && $item['end'] !== $item['start']) → {{ school_date($item['end']) }} @endif
                                @if($item['description']) <span class="ms-2">· {{ $item['description'] }}</span> @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="empty-state py-5">
                        <i class="bi bi-calendar-x text-muted"></i>
                        <div class="es-title">No Events Found</div>
                        <p class="fs-8 text-soft">No calendar items for the selected filter and year.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    {{-- Exam Preparation Tracker --}}
    <div class="col-lg-4">
        <div class="sf-card">
            <div class="card-header"><h6 class="fw-bold mb-0"><i class="bi bi-clipboard2-check"></i> Exam Preparation Tracker</h6></div>
            <div class="card-body">
                @forelse($examTracker as $track)
                    <div class="mb-3 pb-3 {{ !$loop->last ? 'border-bottom' : '' }}">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span class="fw-bold" style="font-size:.85rem">{{ $track['exam']->name }}</span>
                            <span class="badge text-bg-{{ $track['exam']->status === 'completed' ? 'success' : ($track['exam']->status === 'running' ? 'primary' : 'secondary') }}">{{ ucfirst($track['exam']->status) }}</span>
                        </div>
                        <div class="progress mb-2" style="height:6px">
                            <div class="progress-bar bg-{{ $track['pct'] >= 80 ? 'success' : ($track['pct'] >= 50 ? 'warning' : 'danger') }}" style="width:{{ $track['pct'] }}%"></div>
                        </div>
                        <div class="fs-8 text-muted">
                            @foreach($track['steps'] as $step)
                                <span class="me-2">{{ $step['done'] ? '✅' : '⬜' }} {{ $step['label'] }}</span>
                            @endforeach
                        </div>
                    </div>
                @empty
                    <div class="text-center py-3 text-muted fs-8">No exams to track.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
