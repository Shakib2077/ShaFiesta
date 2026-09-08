@extends('layouts.app')
@section('title', 'Performance Intelligence')

@section('content')
<div class="page-head">
    <div><h1 class="page-title">Performance Intelligence</h1><p class="page-sub">Rule-based student performance analysis across all dimensions</p></div>
</div>

<div class="filter-bar mb-4"><form method="GET" class="d-flex align-items-end gap-2">
    <div><label class="form-label fs-8 mb-1">Class</label><select name="class_id" class="form-select form-select-sm"><option value="">All Classes</option>@foreach($classes as $c)<option value="{{ $c->id }}" {{ $c->id == $selectedClass ? 'selected' : '' }}>{{ $c->name }}</option>@endforeach</select></div>
    <button class="btn btn-sm btn-primary">Filter</button>
</form></div>

{{-- KPI Cards --}}
<div class="row g-3 mb-4">
    <div class="col-sm-3"><div class="stat-card"><div class="stat-icon stat-tile-1"><i class="bi bi-speedometer2"></i></div><div class="stat-label">Overall Score</div><div class="stat-value">{{ $overallAvg }}</div><div class="stat-foot">Academic average %</div></div></div>
    <div class="col-sm-3"><div class="stat-card"><div class="stat-icon stat-tile-6"><i class="bi bi-clipboard-check"></i></div><div class="stat-label">Attendance Avg</div><div class="stat-value">{{ $overallAtt }}%</div></div></div>
    <div class="col-sm-3"><div class="stat-card"><div class="stat-icon stat-tile-3"><i class="bi bi-trophy"></i></div><div class="stat-label">Average GPA</div><div class="stat-value">{{ $overallGpa }}</div></div></div>
    <div class="col-sm-3"><div class="stat-card"><div class="stat-icon stat-tile-5"><i class="bi bi-people"></i></div><div class="stat-label">Total Students</div><div class="stat-value">{{ $results->count() }}</div></div></div>
</div>

{{-- Category Distribution --}}
<div class="row g-3 mb-4">
    @php $cats = ['excellent' => ['Excellent', 'success', 'bi-award'], 'good' => ['Good', 'primary', 'bi-check-circle'], 'average' => ['Average', 'info', 'bi-dash-circle'], 'needs_improvement' => ['Needs Improvement', 'warning', 'bi-exclamation-circle'], 'at_risk' => ['At Risk', 'danger', 'bi-exclamation-octagon']]; @endphp
    @foreach($cats as $key => [$label, $color, $icon])
        <div class="col"><div class="summary-pill"><span class="sp-ic text-{{ $color }}"><i class="bi {{ $icon }}"></i></span><div><div class="sp-v">{{ $categoryCounts->get($key, 0) }}</div><div class="sp-l">{{ $label }}</div></div></div></div>
    @endforeach
</div>

<div class="row g-3 mb-4">
    {{-- Top Performers --}}
    <div class="col-lg-5">
        <div class="sf-card h-100"><div class="card-header"><i class="bi bi-award-fill me-2 text-warning"></i>Top Performers</div><div class="card-body p-0">
            @if($topPerformers->isEmpty())<div class="empty-state py-3"><i class="bi bi-award"></i><div class="es-title">No data yet</div></div>
            @else<div class="table-responsive"><table class="table sf-table mb-0"><thead><tr><th>#</th><th>Student</th><th>Academic</th><th>Attendance</th><th>Category</th></tr></thead><tbody>
                @foreach($topPerformers as $i => $r)<tr><td><span class="badge text-bg-warning">{{ $i+1 }}</span></td><td class="fw-semibold">{{ $r['student']->name }}</td><td>{{ $r['academic_pct'] }}%</td><td>{{ $r['attendance_pct'] }}%</td><td><span class="badge text-bg-success">Excellent</span></td></tr>@endforeach
            </tbody></table></div>@endif
        </div></div>
    </div>

    {{-- Needs Attention --}}
    <div class="col-lg-7">
        <div class="sf-card h-100"><div class="card-header"><i class="bi bi-exclamation-triangle me-2 text-danger"></i>Needs Attention / At Risk</div><div class="card-body p-0">
            @if($needsAttention->isEmpty())<div class="empty-state py-3"><i class="bi bi-check-circle text-success"></i><div class="es-title">All students performing well</div></div>
            @else<div class="table-responsive"><table class="table sf-table table-danger-subtle mb-0"><thead><tr><th>Student</th><th>Class</th><th>Academic</th><th>Attendance</th><th>Category</th><th>Risk Factors</th></tr></thead><tbody>
                @foreach($needsAttention->take(15) as $r)<tr>
                    <td class="fw-semibold">{{ $r['student']->name }}</td><td>{{ $r['student']->full_class_name }}</td>
                    <td>{{ $r['academic_pct'] }}%</td><td>{{ $r['attendance_pct'] }}%</td>
                    <td><span class="badge text-bg-{{ $r['category'] === 'at_risk' ? 'danger' : 'warning' }}">{{ ucwords(str_replace('_', ' ', $r['category'])) }}</span></td>
                    <td style="font-size:8px">{{ implode('; ', $r['risk_factors']) ?: '—' }}</td>
                </tr>@endforeach
            </tbody></table></div>@endif
        </div></div>
    </div>
</div>

{{-- Full Student Performance Table --}}
<div class="sf-card">
    <div class="card-header"><i class="bi bi-list-check me-2"></i>All Students — Performance Analysis ({{ $results->count() }})</div>
    <div class="card-body p-0"><div class="table-responsive">
        <table class="table sf-table mb-0">
            <thead><tr><th>Student</th><th>Class</th><th>Attendance</th><th>Academic</th><th>Failed</th><th>Improvement</th><th>Decline</th><th>Fee Due</th><th>Category</th></tr></thead>
            <tbody>@foreach($results as $r)<tr>
                <td class="fw-semibold">{{ $r['student']->name }}</td><td>{{ $r['student']->full_class_name }}</td>
                <td>{{ $r['attendance_pct'] }}%</td><td>{{ $r['academic_pct'] }}%</td>
                <td class="{{ $r['failed_subjects'] >= 2 ? 'text-danger fw-bold' : '' }}">{{ $r['failed_subjects'] }}</td>
                <td class="text-success">{{ $r['improvement'] > 0 ? '+' . $r['improvement'] . '%' : '—' }}</td>
                <td class="{{ $r['decline'] > 0 ? 'text-danger' : '' }}">{{ $r['decline'] > 0 ? '-' . $r['decline'] . '%' : '—' }}</td>
                <td class="{{ $r['fee_due'] > 0 ? 'text-warning fw-bold' : '' }}">{{ $r['fee_due'] > 0 ? '৳'.number_format($r['fee_due']) : '—' }}</td>
                <td><span class="badge text-bg-{{ match($r['category']){ 'excellent'=>'success', 'good'=>'primary', 'average'=>'info', 'needs_improvement'=>'warning', default=>'danger' } }}">{{ ucwords(str_replace('_', ' ', $r['category'])) }}</span></td>
            </tr>@endforeach</tbody>
        </table>
    </div></div>
</div>
@endsection
