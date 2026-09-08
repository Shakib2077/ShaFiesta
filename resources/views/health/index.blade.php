@extends('layouts.app')
@section('title', 'Class Health Dashboard')
@section('content')
<div class="page-head">
    <h1 class="page-title">Class Health Dashboard</h1>
    <p class="page-sub">Overall health scores based on attendance, academic performance, fee collection, and student status</p>
</div>

{{-- Year Filter --}}
<div class="filter-bar mb-4">
    <div class="toolbar">
        @foreach($academicYears as $year)
            <a href="{{ route('health.index', ['academic_year_id' => $year->id]) }}"
               class="btn btn-sm {{ $academicYearId == $year->id ? 'btn-primary' : 'btn-light border' }}">{{ $year->name }}</a>
        @endforeach
    </div>
</div>

{{-- Summary Stats --}}
@php
    $healthy = $classHealth->where('category', 'healthy')->count();
    $needsAtt = $classHealth->where('category', 'needs_attention')->count();
    $critical = $classHealth->where('category', 'critical')->count();
    $totalStudents = $classHealth->sum('student_count');
    $avgHealth = $classHealth->where('student_count', '>', 0)->count() > 0 ? round($classHealth->where('student_count', '>', 0)->avg('overall')) : 0;
@endphp
<div class="row g-3 mb-4">
    <div class="col-6 col-md-2">
        <div class="summary-pill"><span class="sp-ic stat-tile-2"><i class="bi bi-bar-chart"></i></span><div><div class="sp-v">{{ $classHealth->count() }}</div><div class="sp-l">Classes</div></div></div>
    </div>
    <div class="col-6 col-md-2">
        <div class="summary-pill"><span class="sp-ic stat-tile-1"><i class="bi bi-people"></i></span><div><div class="sp-v">{{ $totalStudents }}</div><div class="sp-l">Students</div></div></div>
    </div>
    <div class="col-6 col-md-2">
        <div class="summary-pill"><span class="sp-ic stat-tile-6"><i class="bi bi-heart-pulse"></i></span><div><div class="sp-v">{{ $avgHealth }}%</div><div class="sp-l">Avg Health</div></div></div>
    </div>
    <div class="col-6 col-md-2">
        <div class="summary-pill"><span class="sp-ic stat-tile-6"><i class="bi bi-check-circle"></i></span><div><div class="sp-v text-success">{{ $healthy }}</div><div class="sp-l">Healthy</div></div></div>
    </div>
    <div class="col-6 col-md-2">
        <div class="summary-pill"><span class="sp-ic stat-tile-4"><i class="bi bi-exclamation-triangle"></i></span><div><div class="sp-v text-warning">{{ $needsAtt }}</div><div class="sp-l">Needs Attention</div></div></div>
    </div>
    <div class="col-6 col-md-2">
        <div class="summary-pill"><span class="sp-ic stat-tile-5"><i class="bi bi-x-circle"></i></span><div><div class="sp-v text-danger">{{ $critical }}</div><div class="sp-l">Critical</div></div></div>
    </div>
</div>

{{-- Class Cards --}}
<div class="row g-3">
    @forelse($classHealth as $ch)
        <div class="col-md-6 col-lg-4">
            <a href="{{ route('health.show', ['class' => $ch['class']->id, 'academic_year_id' => $academicYearId]) }}" class="text-decoration-none">
                <div class="sf-card h-100 {{ $ch['category'] === 'healthy' ? 'border-success' : ($ch['category'] === 'needs_attention' ? 'border-warning' : 'border-danger') }}" style="border-left:4px solid var(--bs-{{ $ch['category'] === 'healthy' ? 'success' : ($ch['category'] === 'needs_attention' ? 'warning' : 'danger') }})">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div>
                                <h6 class="fw-bold mb-0">{{ $ch['class']->name }}</h6>
                                <small class="text-muted">{{ $ch['student_count'] }} students</small>
                            </div>
                            <span class="badge text-bg-{{ $ch['category'] === 'healthy' ? 'success' : ($ch['category'] === 'needs_attention' ? 'warning' : 'danger') }}">
                                {{ $ch['overall'] }}%
                            </span>
                        </div>
                        <div class="mb-2">
                            <div class="d-flex justify-content-between fs-8 mb-1"><span>Attendance</span><span>{{ $ch['attendance_score'] }}%</span></div>
                            <div class="progress" style="height:5px"><div class="progress-bar bg-{{ $ch['attendance_score'] >= 75 ? 'success' : ($ch['attendance_score'] >= 50 ? 'warning' : 'danger') }}" style="width:{{ $ch['attendance_score'] }}%"></div></div>
                        </div>
                        <div class="mb-2">
                            <div class="d-flex justify-content-between fs-8 mb-1"><span>Academic</span><span>{{ $ch['academic_score'] }}%</span></div>
                            <div class="progress" style="height:5px"><div class="progress-bar bg-{{ $ch['academic_score'] >= 75 ? 'success' : ($ch['academic_score'] >= 50 ? 'warning' : 'danger') }}" style="width:{{ $ch['academic_score'] }}%"></div></div>
                        </div>
                        <div class="mb-2">
                            <div class="d-flex justify-content-between fs-8 mb-1"><span>Fee Collection</span><span>{{ $ch['fee_score'] }}%</span></div>
                            <div class="progress" style="height:5px"><div class="progress-bar bg-{{ $ch['fee_score'] >= 75 ? 'success' : ($ch['fee_score'] >= 50 ? 'warning' : 'danger') }}" style="width:{{ $ch['fee_score'] }}%"></div></div>
                        </div>
                        <div>
                            <div class="d-flex justify-content-between fs-8 mb-1"><span>Status</span><span>{{ $ch['status_score'] }}%</span></div>
                            <div class="progress" style="height:5px"><div class="progress-bar bg-{{ $ch['status_score'] >= 75 ? 'success' : ($ch['status_score'] >= 50 ? 'warning' : 'danger') }}" style="width:{{ $ch['status_score'] }}%"></div></div>
                        </div>
                    </div>
                </div>
            </a>
        </div>
    @empty
        <div class="col-12">
            <div class="sf-card"><div class="card-body">
                <div class="empty-state py-5">
                    <i class="bi bi-heart-pulse text-muted" style="font-size:3rem"></i>
                    <div class="es-title">No Classes Found</div>
                    <p class="fs-8 text-soft">No classes with active students for this academic year.</p>
                </div>
            </div></div>
        </div>
    @endforelse
</div>
@endsection
