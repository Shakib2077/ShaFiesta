@extends('layouts.app')
@section('title', 'Class Health — ' . $class->name)
@section('content')
<div class="page-head d-flex justify-content-between align-items-center">
    <div>
        <h1 class="page-title">{{ $class->name }} — Health Report</h1>
        <p class="page-sub">{{ $detail['total'] }} students · {{ $detail['healthy'] }} healthy · {{ $detail['needs_attention'] }} need attention · {{ $detail['critical'] }} critical</p>
    </div>
    <a href="{{ route('health.index', ['academic_year_id' => $academicYearId]) }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left"></i> Back</a>
</div>

{{-- Category Summary --}}
<div class="row g-3 mb-4">
    <div class="col-4">
        <div class="summary-pill"><span class="sp-ic stat-tile-6"><i class="bi bi-check-circle"></i></span><div><div class="sp-v text-success">{{ $detail['healthy'] }}</div><div class="sp-l">Healthy</div></div></div>
    </div>
    <div class="col-4">
        <div class="summary-pill"><span class="sp-ic stat-tile-4"><i class="bi bi-exclamation-triangle"></i></span><div><div class="sp-v text-warning">{{ $detail['needs_attention'] }}</div><div class="sp-l">Needs Attention</div></div></div>
    </div>
    <div class="col-4">
        <div class="summary-pill"><span class="sp-ic stat-tile-5"><i class="bi bi-x-circle"></i></span><div><div class="sp-v text-danger">{{ $detail['critical'] }}</div><div class="sp-l">Critical</div></div></div>
    </div>
</div>

{{-- Section Breakdown --}}
@if($detail['sections']->count() > 1)
<div class="sf-card mb-4">
    <div class="card-header"><h6 class="fw-bold mb-0"><i class="bi bi-bar-chart"></i> Section Comparison</h6></div>
    <div class="card-body">
        <div class="row g-3">
            @foreach($detail['sections'] as $sh)
                <div class="col-md-3">
                    <div class="text-center p-3 rounded-3" style="background:#f8fafc">
                        <div class="fw-bold">{{ $sh['section']?->name ?? 'N/A' }}</div>
                        <div class="fs-8 text-muted">{{ $sh['count'] }} students</div>
                        <div class="mt-2 fw-bold text-{{ $sh['avg_health'] >= 75 ? 'success' : ($sh['avg_health'] >= 50 ? 'warning' : 'danger') }}">{{ $sh['avg_health'] }}%</div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endif

{{-- Student Health Table --}}
<div class="sf-card">
    <div class="card-header"><h6 class="fw-bold mb-0"><i class="bi bi-people"></i> Student Health Details</h6></div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table sf-table mb-0">
                <thead><tr>
                    <th>#</th><th>Student</th><th>Section</th><th>Roll</th><th>Attendance</th><th>GPA</th><th>Fee Due</th><th>Health</th><th>Status</th>
                </tr></thead>
                <tbody>
                @forelse($detail['students'] as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>
                            <a href="{{ route('students.show', $item['student']) }}" class="fw-semibold">{{ $item['student']->name }}</a>
                            <br><small class="text-muted">{{ $item['student']->student_id }}</small>
                        </td>
                        <td>{{ $item['student']->section?->name ?? '-' }}</td>
                        <td>{{ $item['student']->roll ?? '-' }}</td>
                        <td>
                            @if($item['attendance_pct'] !== null)
                                <span class="text-{{ $item['attendance_pct'] >= 75 ? 'success' : ($item['attendance_pct'] >= 50 ? 'warning' : 'danger') }}">{{ $item['attendance_pct'] }}%</span>
                            @else
                                <span class="text-muted">N/A</span>
                            @endif
                        </td>
                        <td>
                            @if($item['gpa'] !== null)
                                <span class="text-{{ $item['gpa'] >= 60 ? 'success' : ($item['gpa'] >= 40 ? 'warning' : 'danger') }}">{{ $item['gpa'] }}%</span>
                            @else
                                <span class="text-muted">N/A</span>
                            @endif
                        </td>
                        <td>
                            @if($item['fee_due'] > 0)
                                <span class="text-danger fw-semibold">{{ money($item['fee_due']) }}</span>
                            @else
                                <span class="text-success">Clear</span>
                            @endif
                        </td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div class="progress flex-grow-1" style="height:6px;width:60px">
                                    <div class="progress-bar bg-{{ $item['health'] >= 75 ? 'success' : ($item['health'] >= 50 ? 'warning' : 'danger') }}" style="width:{{ $item['health'] }}%"></div>
                                </div>
                                <small class="fw-bold">{{ $item['health'] }}%</small>
                            </div>
                        </td>
                        <td>
                            <span class="badge text-bg-{{ $item['category'] === 'healthy' ? 'success' : ($item['category'] === 'needs_attention' ? 'warning' : 'danger') }}">
                                {{ $item['category'] === 'healthy' ? 'Healthy' : ($item['category'] === 'needs_attention' ? 'Attention' : 'Critical') }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="9" class="text-center py-4 text-muted">No students in this class.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
