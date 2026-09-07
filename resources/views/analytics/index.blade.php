@extends('layouts.app')
@section('title', 'Smart Analytics')
@section('content')
<div class="page-head"><div><h1 class="page-title">Smart Analytics</h1><p class="page-sub">School performance scores & at-risk student identification</p></div></div>
<div class="filter-bar"><form method="GET" class="d-flex align-items-end gap-2">
    <div><label class="form-label fs-8 mb-1">Class</label><select name="class_id" class="form-select form-select-sm"><option value="">All Classes</option>@foreach($classes as $c)<option value="{{ $c->id }}" {{ $c->id == $selectedClass ? 'selected' : '' }}>{{ $c->name }}</option>@endforeach</select></div>
    <button class="btn btn-sm btn-primary">Filter</button>
</form></div>

{{-- School Performance Scores --}}
<div class="row g-3 mb-4">
    <div class="col-sm-3"><div class="stat-card"><div class="stat-icon stat-tile-1"><i class="bi bi-speedometer2"></i></div><div class="stat-label">Overall Score</div><div class="stat-value">{{ $overallScore }}</div><div class="stat-foot">out of 100</div></div></div>
    <div class="col-sm-3"><div class="stat-card"><div class="stat-icon stat-tile-6"><i class="bi bi-clipboard-check"></i></div><div class="stat-label">Attendance Score</div><div class="stat-value">{{ $avgAttendance }}</div></div></div>
    <div class="col-sm-3"><div class="stat-card"><div class="stat-icon stat-tile-3"><i class="bi bi-journal-check"></i></div><div class="stat-label">Academic Score</div><div class="stat-value">{{ $avgAcademic }}</div></div></div>
    <div class="col-sm-3"><div class="stat-card"><div class="stat-icon stat-tile-4"><i class="bi bi-cash-coin"></i></div><div class="stat-label">Fee Score</div><div class="stat-value">{{ $avgFee }}</div></div></div>
</div>

{{-- At-Risk Students --}}
<div class="row g-3 mb-4">
    <div class="col-lg-6">
        <div class="sf-card"><div class="card-header"><i class="bi bi-exclamation-triangle-fill me-2 text-danger"></i>High Risk Students ({{ $atRisk->count() }})</div><div class="card-body p-0">
            @if($atRisk->isEmpty())<div class="empty-state py-3"><i class="bi bi-check-circle text-success"></i><div class="es-title">No high-risk students</div></div>
            @else<div class="table-responsive"><table class="table sf-table table-danger-subtle mb-0"><thead><tr><th>Student</th><th>Class</th><th>Attendance</th><th>Academic</th><th>Risk Factors</th></tr></thead><tbody>
                @foreach($atRisk as $r)<tr><td class="fw-semibold">{{ $r['student']->name }}</td><td>{{ $r['student']->full_class_name }}</td><td>{{ $r['attendance_pct'] }}%</td><td>{{ $r['academic_score'] }}%</td><td><ul class="mb-0 ps-3" style="font-size:8px">@foreach($r['risk_factors'] as $f)<li>{{ $f }}</li>@endforeach</ul></td></tr>@endforeach
            </tbody></table></div>@endif
        </div></div>
    </div>
    <div class="col-lg-6">
        <div class="sf-card"><div class="card-header"><i class="bi bi-exclamation-circle-fill me-2 text-warning"></i>Medium Risk Students ({{ $mediumRisk->count() }})</div><div class="card-body p-0">
            @if($mediumRisk->isEmpty())<div class="empty-state py-3"><i class="bi bi-check-circle text-success"></i><div class="es-title">No medium-risk students</div></div>
            @else<div class="table-responsive"><table class="table sf-table mb-0"><thead><tr><th>Student</th><th>Class</th><th>Attendance</th><th>Academic</th><th>Risk Factors</th></tr></thead><tbody>
                @foreach($mediumRisk->take(15) as $r)<tr><td class="fw-semibold">{{ $r['student']->name }}</td><td>{{ $r['student']->full_class_name }}</td><td>{{ $r['attendance_pct'] }}%</td><td>{{ $r['academic_score'] }}%</td><td><ul class="mb-0 ps-3" style="font-size:8px">@foreach($r['risk_factors'] as $f)<li>{{ $f }}</li>@endforeach</ul></td></tr>@endforeach
            </tbody></table></div>@endif
        </div></div>
    </div>
</div>

{{-- Full Student Risk List --}}
<div class="sf-card"><div class="card-header"><i class="bi bi-list-check me-2"></i>All Students ({{ $totalStudents }}) — Risk Assessment</div><div class="card-body p-0"><div class="table-responsive"><table class="table sf-table mb-0">
    <thead><tr><th>Student</th><th>Class</th><th>Attendance</th><th>Academic</th><th>Fee</th><th>Risk Level</th><th>Factors</th></tr></thead>
    <tbody>@foreach($results as $r)<tr>
        <td class="fw-semibold">{{ $r['student']->name }}</td><td>{{ $r['student']->full_class_name }}</td>
        <td>{{ $r['attendance_score'] }}</td><td>{{ $r['academic_score'] }}</td><td>{{ $r['fee_score'] }}</td>
        <td><span class="badge text-bg-{{ match($r['risk_level']){ 'high'=>'danger', 'medium'=>'warning', default=>'success' } }}">{{ ucfirst($r['risk_level']) }} Risk</span></td>
        <td style="font-size:8px">{{ $r['risk_factors'] ? implode('; ', $r['risk_factors']) : '—' }}</td>
    </tr>@endforeach</tbody></table></div></div></div>
@endsection
