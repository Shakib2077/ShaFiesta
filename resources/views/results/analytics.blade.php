@extends('layouts.app')
@section('title', 'Result Analytics')

@section('content')
<div class="page-head">
    <div>
        <h1 class="page-title">Result Analytics</h1>
        <p class="page-sub">Performance insights, merit rankings & academic trends</p>
    </div>
</div>

{{-- Filters --}}
<div class="filter-bar">
    <form method="GET" class="d-flex align-items-end gap-2 flex-wrap">
        <div>
            <label class="form-label fs-8 mb-1">Exam</label>
            <select name="exam_id" class="form-select form-select-sm" style="min-width:180px">
                <option value="">All exams</option>
                @foreach($exams as $e)
                    <option value="{{ $e->id }}" {{ $e->id == $selectedExam ? 'selected' : '' }}>{{ $e->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="form-label fs-8 mb-1">Class</label>
            <select name="class_id" class="form-select form-select-sm" style="min-width:120px">
                <option value="">All</option>
                @foreach($classes as $c)
                    <option value="{{ $c->id }}" {{ $c->id == $selectedClass ? 'selected' : '' }}>{{ $c->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="form-label fs-8 mb-1">Section</label>
            <select name="section_id" class="form-select form-select-sm" style="min-width:120px">
                <option value="">All</option>
                @foreach($sections as $s)
                    <option value="{{ $s->id }}" {{ $s->id == $selectedSection ? 'selected' : '' }}>{{ $s->name }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="btn btn-sm btn-primary"><i class="bi bi-funnel me-1"></i> Filter</button>
    </form>
</div>

{{-- KPI Cards --}}
<div class="row g-3 mb-4">
    <div class="col-sm-4"><div class="stat-card"><div class="stat-icon stat-tile-1"><i class="bi bi-people"></i></div><div class="stat-label">Students Assessed</div><div class="stat-value">{{ $totalStudents }}</div></div></div>
    <div class="col-sm-4"><div class="stat-card"><div class="stat-icon stat-tile-3"><i class="bi bi-trophy"></i></div><div class="stat-label">Average GPA</div><div class="stat-value">{{ $averageGpa }}</div></div></div>
    <div class="col-sm-4"><div class="stat-card"><div class="stat-icon stat-tile-6"><i class="bi bi-check-circle"></i></div><div class="stat-label">Pass Rate</div><div class="stat-value">{{ $passRate }}%</div></div></div>
</div>

<div class="row g-3 mb-4">
    {{-- Subject Performance Chart --}}
    <div class="col-lg-7">
        <div class="sf-card">
            <div class="card-header"><i class="bi bi-bar-chart me-2"></i>Subject Performance</div>
            <div class="card-body">
                @if($subjectPerf->isEmpty())
                    <div class="empty-state py-4"><i class="bi bi-bar-chart"></i><div class="es-title">No data yet</div></div>
                @else
                    <div class="chart-box"><canvas id="subjectChart"></canvas></div>
                @endif
            </div>
        </div>
    </div>

    {{-- Grade Distribution --}}
    <div class="col-lg-5">
        <div class="sf-card">
            <div class="card-header"><i class="bi bi-pie-chart me-2"></i>Grade Distribution</div>
            <div class="card-body">
                @php
                    $gradeDist = $rankings->groupBy('grade')->map(fn($r) => $r->count())->sortKeys();
                @endphp
                @if($gradeDist->isEmpty())
                    <div class="empty-state py-4"><i class="bi bi-pie-chart"></i><div class="es-title">No data yet</div></div>
                @else
                    <div class="chart-box-sm"><canvas id="gradeChart"></canvas></div>
                @endif
            </div>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    {{-- Top Performers --}}
    <div class="col-lg-6">
        <div class="sf-card">
            <div class="card-header"><i class="bi bi-trophy-fill me-2 text-warning"></i>Top Performers</div>
            <div class="card-body p-0">
                @if($topPerformers->isEmpty())
                    <div class="empty-state py-4"><i class="bi bi-trophy"></i><div class="es-title">No data yet</div></div>
                @else
                    <div class="table-responsive">
                        <table class="table sf-table mb-0">
                            <thead><tr><th>#</th><th>Student</th><th>GPA</th><th>Grade</th><th>%</th></tr></thead>
                            <tbody>
                                @foreach($topPerformers as $r)
                                    <tr>
                                        <td><span class="badge {{ $r['rank'] <= 3 ? 'text-bg-warning' : 'text-bg-light' }}">{{ $r['rank'] }}</span></td>
                                        <td><div class="person-cell"><div class="info"><div class="nm">{{ $r['student']->name }}</div><div class="sm">{{ $r['student']->student_id }}</div></div></div></td>
                                        <td class="fw-bold">{{ $r['gpa'] }}</td>
                                        <td><span class="badge text-bg-primary">{{ $r['grade'] }}</span></td>
                                        <td>{{ $r['percentage'] }}%</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- Needs Attention --}}
    <div class="col-lg-6">
        <div class="sf-card">
            <div class="card-header"><i class="bi bi-exclamation-triangle-fill me-2 text-danger"></i>Needs Academic Attention</div>
            <div class="card-body p-0">
                @if($needsAttention->isEmpty())
                    <div class="empty-state py-4"><i class="bi bi-check-circle"></i><div class="es-title">All students performing well</div></div>
                @else
                    <div class="table-responsive">
                        <table class="table sf-table mb-0 table-danger-subtle">
                            <thead><tr><th>Student</th><th>GPA</th><th>Grade</th><th>%</th><th>Action</th></tr></thead>
                            <tbody>
                                @foreach($needsAttention as $r)
                                    <tr>
                                        <td><div class="person-cell"><div class="info"><div class="nm">{{ $r['student']->name }}</div><div class="sm">{{ $r['student']->student_id }}</div></div></div></td>
                                        <td class="fw-bold">{{ $r['gpa'] }}</td>
                                        <td><span class="badge text-bg-danger">{{ $r['grade'] }}</span></td>
                                        <td>{{ $r['percentage'] }}%</td>
                                        <td><a href="{{ route('results.student', $r['student']) }}" class="btn btn-sm btn-soft-primary">View</a></td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

{{-- Full Merit List --}}
<div class="sf-card">
    <div class="card-header"><i class="bi bi-list-ol me-2"></i>Merit List</div>
    <div class="card-body p-0">
        @if($rankings->isEmpty())
            <div class="empty-state py-4"><i class="bi bi-list-ol"></i><div class="es-title">No result data available</div></div>
        @else
            <div class="table-responsive">
                <table class="table sf-table mb-0">
                    <thead><tr><th>Rank</th><th>Student</th><th>Class</th><th>Total</th><th>%</th><th>GPA</th><th>Grade</th><th>Status</th></tr></thead>
                    <tbody>
                        @foreach($rankings as $r)
                            <tr>
                                <td><span class="badge {{ $r['rank'] <= 3 ? 'text-bg-warning' : 'text-bg-light' }}">{{ $r['rank'] }}</span></td>
                                <td><div class="person-cell"><div class="info"><div class="nm">{{ $r['student']->name }}</div><div class="sm">{{ $r['student']->student_id }}</div></div></div></td>
                                <td>{{ $r['student']->full_class_name }}</td>
                                <td>{{ $r['total_obtained'] }}/{{ $r['total_full'] }}</td>
                                <td>{{ $r['percentage'] }}%</td>
                                <td class="fw-bold">{{ $r['gpa'] }}</td>
                                <td><span class="badge text-bg-primary">{{ $r['grade'] }}</span></td>
                                <td><span class="badge {{ $r['pass'] ? 'text-bg-success' : 'text-bg-danger' }}">{{ $r['pass'] ? 'Pass' : 'Fail' }}</span></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    var locale = document.body.getAttribute('data-locale') || 'en';

    // Subject Performance Chart
    var subjCtx = document.getElementById('subjectChart');
    if (subjCtx) {
        var subjData = @json($subjectPerf);
        new Chart(subjCtx, {
            type: 'bar',
            data: {
                labels: subjData.map(function(d) { return d.subject.name; }),
                datasets: [
                    { label: 'Average', data: subjData.map(function(d) { return d.avg; }), backgroundColor: 'rgba(79,70,229,.7)', borderRadius: 6 },
                    { label: 'Highest', data: subjData.map(function(d) { return d.max; }), backgroundColor: 'rgba(16,185,129,.5)', borderRadius: 6 },
                    { label: 'Lowest', data: subjData.map(function(d) { return d.min; }), backgroundColor: 'rgba(239,68,68,.4)', borderRadius: 6 }
                ]
            },
            options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'top' } }, scales: { y: { beginAtZero: true } } }
        });
    }

    // Grade Distribution Chart
    var gradeCtx = document.getElementById('gradeChart');
    if (gradeCtx) {
        var gradeData = @json($gradeDist);
        var colors = ['#4f46e5','#0891b2','#10b981','#f59e0b','#ef4444','#8b5cf6','#ec4899'];
        new Chart(gradeCtx, {
            type: 'doughnut',
            data: {
                labels: Object.keys(gradeData),
                datasets: [{ data: Object.values(gradeData), backgroundColor: colors.slice(0, Object.keys(gradeData).length), borderWidth: 0 }]
            },
            options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'bottom' } } }
        });
    }
});
</script>
@endpush
