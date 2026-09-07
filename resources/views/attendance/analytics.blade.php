@extends('layouts.app')

@section('title', 'Attendance Analytics')
@section('content')

<div class="page-head">
    <div>
        <h1 class="page-title">Attendance Analytics</h1>
        <div class="page-sub">Insights across {{ $from->format('d M Y') }} – {{ $to->format('d M Y') }} · threshold {{ $threshold }}%</div>
    </div>
    <a href="{{ route('settings.index') }}" class="btn btn-light border btn-sm"><i class="bi bi-gear me-1"></i>Threshold in Settings</a>
</div>

<div class="sf-card mb-4">
    <div class="card-body">
        <form method="GET" class="row g-3 align-items-end">
            <div class="col-md-4 col-lg-3"><label class="form-label">From</label><input type="date" name="from" value="{{ $from->format('Y-m-d') }}" class="form-control"></div>
            <div class="col-md-4 col-lg-3"><label class="form-label">To</label><input type="date" name="to" value="{{ $to->format('Y-m-d') }}" class="form-control"></div>
            <div class="col-md-4 col-lg-3">
                <label class="form-label">Class</label>
                <select name="class_id" class="form-select">
                    <option value="">All classes</option>
                    @foreach($classStats as $cs)<option value="{{ $cs['class']->id }}" @selected($classId === $cs['class']->id)>{{ $cs['class']->name }}</option>@endforeach
                </select>
            </div>
            <div class="col-md-4 col-lg-3 d-flex gap-2">
                <button class="btn btn-soft-primary px-4"><i class="bi bi-funnel me-1"></i>Apply</button>
                <a href="{{ route('attendance.analytics') }}" class="btn btn-light px-3">Reset</a>
            </div>
        </form>
    </div>
</div>

{{-- KPI summary --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3"><div class="stat-card"><span class="stat-icon stat-tile-6"><i class="bi bi-calendar-check"></i></span><div class="stat-label">Present</div><div class="stat-value">{{ $summary['present'] }}</div><div class="stat-foot">In the selected period</div></div></div>
    <div class="col-6 col-md-3"><div class="stat-card"><span class="stat-icon stat-tile-5"><i class="bi bi-calendar-x"></i></span><div class="stat-label">Absent</div><div class="stat-value">{{ $summary['absent'] }}</div><div class="stat-foot">{{ $summary['records'] ? round($summary['absent'] / $summary['records'] * 100, 1) : 0 }}% of marks</div></div></div>
    <div class="col-6 col-md-3"><div class="stat-card"><span class="stat-icon stat-tile-4"><i class="bi bi-clock-history"></i></span><div class="stat-label">Late arrivals</div><div class="stat-value">{{ $summary['late'] }}</div><div class="stat-foot">Leave: {{ $summary['leave'] }}</div></div></div>
    <div class="col-6 col-md-3"><div class="stat-card"><span class="stat-icon stat-tile-1"><i class="bi bi-percent"></i></span><div class="stat-label">Attendance %</div><div class="stat-value">{{ $summary['pct'] }}%</div><div class="stat-foot">{{ $enrolment }} active student(s)</div></div></div>
</div>

<div class="row g-4 mb-4">
    <div class="col-lg-8">
        <div class="sf-card h-100">
            <div class="card-header">Daily Attendance Trend</div>
            <div class="card-body"><div class="chart-box"><canvas id="dailyChart"></canvas></div></div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="sf-card h-100">
            <div class="card-header">Weekly Overview</div>
            <div class="card-body"><div class="chart-box-sm"><canvas id="weeklyChart"></canvas></div></div>
        </div>
        <div class="sf-card mt-4">
            <div class="card-header">Status Mix ({{ $from->format('d M') }}–{{ $to->format('d M') }})</div>
            <div class="card-body"><div class="chart-box-xs"><canvas id="mixChart"></canvas></div></div>
        </div>
    </div>
</div>

{{-- Class-wise --}}
<div class="sf-card mb-4">
    <div class="card-header">Class-wise Attendance</div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table sf-table">
                <thead><tr><th>Class</th><th>Students</th><th>Records</th><th style="width:40%">Rate</th><th class="text-end">%</th></tr></thead>
                <tbody>
                    @foreach($classStats as $cs)
                        <tr>
                            <td class="fw-semibold text-dark">{{ $cs['class']->name }}</td>
                            <td>{{ $cs['total'] }}</td>
                            <td>{{ $cs['records'] }}</td>
                            <td>
                                <div class="progress" style="height:8px">
                                    <div class="progress-bar {{ $cs['pct'] !== null && $cs['pct'] < $threshold ? 'bg-danger' : 'bg-success' }}" style="width:{{ $cs['pct'] ?: 0 }}%"></div>
                                </div>
                            </td>
                            <td class="text-end"><b>{{ $cs['pct'] ?? '—' }}{{ $cs['pct'] !== null ? '%' : '' }}</b></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Student lists --}}
<div class="row g-4">
    <div class="col-lg-4">
        <div class="sf-card h-100" id="low-attendance">
            <div class="card-header text-danger"><i class="bi bi-exclamation-triangle me-2"></i>Needs Attention (below {{ $threshold }}%)</div>
            <div class="card-body p-2">
                @forelse($lowAttendance as $s)
                    <a class="alert-tile" href="{{ route('students.show', $s['student']->id) }}">
                        <span class="at-ic text-bg-danger"><i class="bi bi-arrow-down-circle"></i></span>
                        <span>
                            <span class="at-t d-block">{{ $s['student']->name }}</span>
                            <span class="at-b">{{ $s['class'] ?? '—' }} {{ $s['section'] ?? '' }} · {{ $s['pct'] }}%</span>
                        </span>
                        <span class="at-tag badge text-bg-danger">{{ $s['pct'] }}%</span>
                    </a>
                @empty
                    <div class="empty-state py-4"><i class="bi bi-check2-circle"></i><div class="es-title">All good</div>No students below the threshold.</div>
                @endforelse
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="sf-card h-100">
            <div class="card-header text-warning"><i class="bi bi-emoji-frown me-2"></i>Most Absent Students</div>
            <div class="card-body p-2">
                @forelse($mostAbsent as $s)
                    <a class="alert-tile" href="{{ route('students.show', $s['student']->id) }}">
                        <span class="at-ic text-bg-warning"><i class="bi bi-calendar-x"></i></span>
                        <span><span class="at-t d-block">{{ $s['student']->name }}</span><span class="at-b">{{ $s['absent'] }} absences · {{ $s['pct'] }}%</span></span>
                        <span class="at-tag badge text-bg-warning">{{ $s['absent'] }}</span>
                    </a>
                @empty
                    <div class="empty-state py-4"><i class="bi bi-emoji-smile"></i><div class="es-title">No absences</div>Perfect record in this range.</div>
                @endforelse
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="sf-card h-100">
            <div class="card-header text-success"><i class="bi bi-trophy me-2"></i>Most Punctual Students</div>
            <div class="card-body p-2">
                @forelse($mostPunctual as $s)
                    <a class="alert-tile" href="{{ route('students.show', $s['student']->id) }}">
                        <span class="at-ic text-bg-success"><i class="bi bi-award"></i></span>
                        <span><span class="at-t d-block">{{ $s['student']->name }}</span><span class="at-b">{{ $s['class'] ?? '—' }} {{ $s['section'] ?? '' }} · {{ $s['total'] }} days</span></span>
                        <span class="at-tag badge text-bg-success">{{ $s['pct'] }}%</span>
                    </a>
                @empty
                    <div class="empty-state py-4"><i class="bi bi-clipboard-check"></i><div class="es-title">No data yet</div>Mark attendance to see leaders.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(function () {
    const colors = { green: '#10b981', red: '#ef4444', indigo: '#4f46e5', amber: '#f59e0b', sky: '#0ea5e9', slate: '#94a3b8' };
    const gridColor = 'rgba(148,163,184,.15)';

    new Chart(document.getElementById('dailyChart'), {
        type: 'line',
        data: {
            labels: {!! json_encode($daily->keys()) !!},
            datasets: [{
                label: 'Daily %',
                data: {!! json_encode($daily->values()) !!},
                borderColor: colors.indigo,
                backgroundColor: 'rgba(79,70,229,.12)',
                fill: true,
                tension: .35,
                pointRadius: 2,
                pointHoverRadius: 5,
                borderWidth: 2
            }]
        },
        options: {
            responsive: true, maintainAspectRatio: false,
            plugins: { legend: { display: false }, tooltip: { callbacks: { label: ctx => ctx.parsed.y + '%' } } },
            scales: {
                y: { beginAtZero: true, max: 100, grid: { color: gridColor }, ticks: { callback: v => v + '%' } },
                x: { grid: { display: false } }
            }
        }
    });

    new Chart(document.getElementById('weeklyChart'), {
        type: 'bar',
        data: {
            labels: {!! json_encode($weekly->keys()) !!},
            datasets: [{
                label: 'Week %',
                data: {!! json_encode($weekly->values()) !!},
                backgroundColor: 'rgba(16,185,129,.75)',
                borderRadius: 6,
                maxBarThickness: 26
            }]
        },
        options: {
            responsive: true, maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: { y: { beginAtZero: true, max: 100, grid: { color: gridColor }, ticks: { callback: v => v + '%' } }, x: { grid: { display: false } } }
        }
    });

    new Chart(document.getElementById('mixChart'), {
        type: 'doughnut',
        data: {
            labels: ['Present', 'Absent', 'Late', 'Leave'],
            datasets: [{
                data: [{{ $summary['present'] }}, {{ $summary['absent'] }}, {{ $summary['late'] }}, {{ $summary['leave'] }}],
                backgroundColor: [colors.green, colors.red, colors.amber, colors.sky],
                borderWidth: 2, borderColor: '#fff'
            }]
        },
        options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'bottom' } } }
    });
});
</script>
@endpush
