@extends('layouts.app')

@section('title', 'Dashboard')
@section('content')

<div class="page-head">
    <div>
        <h1 class="page-title">Good {{ now()->hour < 12 ? 'morning' : (now()->hour < 17 ? 'afternoon' : 'evening') }}, {{ auth()->user()->name }} 👋</h1>
        <div class="page-sub">{{ school_setting('school_name') }} · Session {{ $year?->name ?: '—' }}</div>
    </div>
    <a href="{{ route('students.create') }}" class="btn btn-primary"><i class="bi bi-person-plus me-1"></i>New Admission</a>
</div>

@if($kpis['today']['total'] === 0)
    <div class="alert alert-info alert-dismissible fade show d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div><i class="bi bi-clipboard-check me-2"></i>Attendance hasn't been marked yet today. Keep the analytics live by taking it now.</div>
        <a href="{{ route('attendance.mark') }}" class="btn btn-sm btn-primary">Take Attendance <i class="bi bi-arrow-right ms-1"></i></a>
    </div>
@endif

{{-- KPI cards --}}
<div class="row g-3 mb-1">
    <div class="col-6 col-xl-2">
        <div class="stat-card">
            <span class="stat-icon stat-tile-1"><i class="bi bi-people-fill"></i></span>
            <div class="stat-label">Total Students</div>
            <div class="stat-value">{{ number_format($kpis['students']) }}</div>
            <div class="stat-foot">{{ $quickStats['students_active'] }} active · {{ $quickStats['girls'] }} girls</div>
        </div>
    </div>
    <div class="col-6 col-xl-2">
        <div class="stat-card">
            <span class="stat-icon stat-tile-2"><i class="bi bi-person-video3"></i></span>
            <div class="stat-label">Total Teachers</div>
            <div class="stat-value">{{ number_format($kpis['teachers']) }}</div>
            <div class="stat-foot">{{ $quickStats['teachers'] }} on record</div>
        </div>
    </div>
    <div class="col-6 col-xl-2">
        <div class="stat-card">
            <span class="stat-icon stat-tile-3"><i class="bi bi-easel2-fill"></i></span>
            <div class="stat-label">Total Classes</div>
            <div class="stat-value">{{ number_format($kpis['classes']) }}</div>
            <div class="stat-foot">Sections & subjects inside</div>
        </div>
    </div>
    <div class="col-6 col-xl-2">
        <div class="stat-card">
            <span class="stat-icon stat-tile-4"><i class="bi bi-calendar2-check-fill"></i></span>
            <div class="stat-label">Today's Attendance</div>
            <div class="stat-value">{{ $kpis['today']['pct'] !== null ? $kpis['today']['pct'].'%' : '—' }}</div>
            <div class="stat-foot">{{ $kpis['today']['total'] ? $kpis['today']['total'].' marked today' : 'Not marked yet' }}</div>
        </div>
    </div>
    <div class="col-6 col-xl-2">
        <div class="stat-card">
            <span class="stat-icon stat-tile-5"><i class="bi bi-hourglass-split"></i></span>
            <div class="stat-label">Pending Fees</div>
            <div class="stat-value fs-6">{{ money($kpis['pendingFees']) }}</div>
            <div class="stat-foot">Outstanding balances</div>
        </div>
    </div>
    <div class="col-6 col-xl-2">
        <div class="stat-card">
            <span class="stat-icon stat-tile-6"><i class="bi bi-cash-stack"></i></span>
            <div class="stat-label">Monthly Collection</div>
            <div class="stat-value fs-6">{{ money($kpis['monthlyCollection']) }}</div>
            <div class="stat-foot">Collected in {{ now()->format('F') }}</div>
        </div>
    </div>
</div>

{{-- Charts row 1 --}}
<div class="row g-4 mt-1">
    <div class="col-lg-8">
        <div class="sf-card h-100">
            <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
                <span>Attendance Overview <span class="text-soft fs-8 fw-normal">(last 30 days)</span></span>
                <a href="{{ route('attendance.analytics') }}" class="btn btn-sm btn-soft-primary">Full Analytics</a>
            </div>
            <div class="card-body"><div class="chart-box"><canvas id="attendanceTrend"></canvas></div></div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="sf-card h-100">
            <div class="card-header">Attendance Mix <span class="text-soft fs-8 fw-normal">(7 days)</span></div>
            <div class="card-body"><div class="chart-box-sm"><canvas id="attendanceMix"></canvas></div></div>
        </div>
    </div>
</div>

{{-- Charts row 2 --}}
<div class="row g-4 mt-1">
    <div class="col-lg-5">
        <div class="sf-card h-100">
            <div class="card-header">Student Growth <span class="text-soft fs-8 fw-normal">(admissions by year)</span></div>
            <div class="card-body"><div class="chart-box-sm"><canvas id="growthChart"></canvas></div></div>
        </div>
    </div>
    <div class="col-lg-7">
        <div class="sf-card h-100">
            <div class="card-header">Monthly Fee Collection <span class="text-soft fs-8 fw-normal">(12 months)</span></div>
            <div class="card-body"><div class="chart-box-sm"><canvas id="feeChart"></canvas></div></div>
        </div>
    </div>
</div>

{{-- Quick actions + exam performance --}}
<div class="row g-4 mt-1">
    <div class="col-lg-5">
        <div class="sf-card h-100">
            <div class="card-header"><i class="bi bi-lightning-charge-fill me-2 text-warning"></i>Quick Actions</div>
            <div class="card-body">
                <div class="row g-2">
                    @php
                        $actions = [
                            ['r' => 'students.create', 'i' => 'bi-person-plus-fill', 't' => 'Add Student', 's' => 'New admission', 'c' => 'stat-tile-1'],
                            ['r' => 'attendance.mark', 'i' => 'bi-clipboard2-check-fill', 't' => 'Take Attendance', 's' => 'Mark today', 'c' => 'stat-tile-6'],
                            ['r' => 'finance.invoices', 'i' => 'bi-cash-coin', 't' => 'Collect Fee', 's' => 'Record payment', 'c' => 'stat-tile-4'],
                            ['r' => 'exams.entry', 'i' => 'bi-pencil-square', 't' => 'Enter Marks', 's' => 'Exam results', 'c' => 'stat-tile-3'],
                            ['r' => 'notices.create', 'i' => 'bi-megaphone-fill', 't' => 'Create Notice', 's' => 'Announcement', 'c' => 'stat-tile-2'],
                        ];
                    @endphp
                    @foreach($actions as $a)
                        <div class="col-6">
                            <a href="{{ route($a['r']) }}" class="quick-action">
                                <span class="qa-ic {{ $a['c'] }}"><i class="bi {{ $a['i'] }}"></i></span>
                                <span><span class="qa-t d-block">{{ $a['t'] }}</span><span class="qa-s">{{ $a['s'] }}</span></span>
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-7">
        <div class="sf-card h-100">
            <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
                <span><i class="bi bi-trophy me-2 text-primary"></i>Exam Performance <span class="text-soft fs-8 fw-normal">(avg % by exam)</span></span>
                @if($examPerformance->count())<a href="{{ route('exams.index') }}" class="btn btn-sm btn-soft-primary">All Exams</a>@endif
            </div>
            <div class="card-body">
                @if($examPerformance->count())
                    <div class="chart-box-sm"><canvas id="examChart"></canvas></div>
                @else
                    <div class="empty-state py-4"><i class="bi bi-trophy"></i><div class="es-title">No completed exams yet</div>Exam averages will chart here after marks are entered.</div>
                @endif
            </div>
        </div>
    </div>
</div>

{{-- Alerts + activity + notices --}}
<div class="row g-4 mt-1 mb-2">
    <div class="col-lg-4">
        <div class="sf-card h-100">
            <div class="card-header"><i class="bi bi-bell-fill me-2 text-danger"></i>Smart Alerts</div>
            <div class="card-body p-2">
                @forelse($alerts as $alert)
                    <a class="alert-tile" href="{{ $alert['url'] }}">
                        <span class="at-ic text-bg-{{ $alert['type'] }}"><i class="bi {{ $alert['icon'] }}"></i></span>
                        <span><span class="at-t d-block">{{ $alert['title'] }}</span><span class="at-b">{{ $alert['body'] }}</span></span>
                        <i class="bi bi-chevron-right at-tag text-soft align-self-center"></i>
                    </a>
                @empty
                    <div class="empty-state py-4"><i class="bi bi-check2-circle text-success"></i><div class="es-title">Everything looks good</div>No urgent items need attention.</div>
                @endforelse
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="sf-card h-100">
            <div class="card-header"><i class="bi bi-activity me-2 text-primary"></i>Recent Activity</div>
            <div class="card-body" style="max-height:340px;overflow-y:auto">
                @forelse($recentActivities as $a)
                    <a class="alert-tile" href="{{ route('students.show', $a->student_id) }}">
                        <x-person-avatar :model="$a->student" size="" />
                        <span>
                            <span class="at-t d-block">{{ $a->title }}</span>
                            <span class="at-b">
                                @if($a->student)<b>{{ $a->student->name }}</b> · @endif{{ $a->created_at->diffForHumans() }}
                            </span>
                        </span>
                    </a>
                @empty
                    <div class="empty-state py-4"><i class="bi bi-activity"></i><div class="es-title">No recent activity</div></div>
                @endforelse
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="sf-card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-megaphone me-2 text-warning"></i>Latest Notices</span>
                <a href="{{ route('notices.create') }}" class="btn btn-sm btn-soft-primary">New</a>
            </div>
            <div class="card-body" style="max-height:340px;overflow-y:auto">
                @forelse($recentNotices as $n)
                    <div class="alert-tile">
                        <span class="at-ic text-bg-warning"><i class="bi bi-megaphone"></i></span>
                        <span>
                            <span class="at-t d-block">{{ \Illuminate\Support\Str::limit($n->title, 44) }}</span>
                            <span class="at-b">{{ $n->created_at->format('d M Y') }} · {{ $n->audience_label }}</span>
                        </span>
                    </div>
                @empty
                    <div class="empty-state py-4"><i class="bi bi-megaphone"></i><div class="es-title">No notices yet</div><a href="{{ route('notices.create') }}" class="fs-8">Create the first announcement</a></div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(function () {
    Chart.defaults.font.family = "'Inter', sans-serif";
    Chart.defaults.color = '#64748b';
    const grid = 'rgba(148,163,184,.14)';
    const indigo = '#4f46e5', sky = '#0ea5e9', green = '#10b981', amber = '#f59e0b',
          red = '#ef4444', violet = '#8b5cf6', slate = '#94a3b8';

    // Attendance trend line
    new Chart(document.getElementById('attendanceTrend'), {
        type: 'line',
        data: {
            labels: {!! json_encode(array_keys($attendanceTrend)) !!},
            datasets: [{
                label: 'Attendance %',
                data: {!! json_encode(array_values($attendanceTrend)) !!},
                borderColor: indigo, backgroundColor: 'rgba(79,70,229,.10)',
                fill: true, tension: .35, borderWidth: 2.5,
                pointRadius: 0, pointHoverRadius: 5
            }]
        },
        options: {
            responsive: true, maintainAspectRatio: false,
            plugins: { legend: { display: false }, tooltip: { callbacks: { label: c => (c.parsed.y ?? 0) + '%' } } },
            scales: {
                y: { min: 0, max: 100, grid: { color: grid }, ticks: { callback: v => v + '%' } },
                x: { grid: { display: false } }
            },
            spanGaps: true
        }
    });

    // Attendance mix doughnut
    new Chart(document.getElementById('attendanceMix'), {
        type: 'doughnut',
        data: {
            labels: ['Present', 'Absent', 'Late', 'Leave'],
            datasets: [{ data: [
                {{ $attendanceMix['present'] ?? 0 }},
                {{ $attendanceMix['absent'] ?? 0 }},
                {{ $attendanceMix['late'] ?? 0 }},
                {{ $attendanceMix['leave'] ?? 0 }}
            ], backgroundColor: [green, red, amber, sky], borderWidth: 2, borderColor: '#fff' }]
        },
        options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'bottom' } } }
    });

    // Student growth bars
    new Chart(document.getElementById('growthChart'), {
        type: 'bar',
        data: {
            labels: {!! json_encode(array_keys($studentGrowth)) !!},
            datasets: [{
                label: 'Admissions',
                data: {!! json_encode(array_values($studentGrowth)) !!},
                backgroundColor: ['#c7d2fe', '#a5b4fc', '#818cf8', '#6366f1', '#4f46e5'],
                borderRadius: 7, maxBarThickness: 46
            }]
        },
        options: {
            responsive: true, maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: { y: { beginAtZero: true, grid: { color: grid }, ticks: { precision: 0 } }, x: { grid: { display: false } } }
        }
    });

    // Fee collection area
    new Chart(document.getElementById('feeChart'), {
        type: 'line',
        data: {
            labels: {!! json_encode(array_keys($feeByMonth)) !!},
            datasets: [{
                label: 'Collected',
                data: {!! json_encode(array_values($feeByMonth)) !!},
                borderColor: green, backgroundColor: 'rgba(16,185,129,.12)',
                fill: true, tension: .35, borderWidth: 2.5, pointBackgroundColor: green
            }]
        },
        options: {
            responsive: true, maintainAspectRatio: false,
            plugins: { legend: { display: false }, tooltip: { callbacks: { label: c => moneyFmt(c.parsed.y) } } },
            scales: { y: { beginAtZero: true, grid: { color: grid }, ticks: { callback: v => compact(v) } }, x: { grid: { display: false } } }
        }
    });

    // Exam performance
    const examData = @json($examPerformance);
    if (examData.length) {
        new Chart(document.getElementById('examChart'), {
            type: 'bar',
            data: {
                labels: examData.map(e => e.name.length > 18 ? e.name.slice(0, 18) + '…' : e.name),
                datasets: [{
                    label: 'Average %',
                    data: examData.map(e => e.avg),
                    backgroundColor: examData.map((e, i) => ['#818cf8', '#6366f1', '#4f46e5', '#8b5cf6', '#a855f7', '#7c3aed'][i % 6]),
                    borderRadius: 8, maxBarThickness: 48
                }]
            },
            options: {
                responsive: true, maintainAspectRatio: false,
                plugins: { legend: { display: false }, tooltip: { callbacks: { label: c => c.parsed.y + '%' } } },
                scales: { y: { min: 0, max: 100, grid: { color: grid }, ticks: { callback: v => v + '%' } }, x: { grid: { display: false } } }
            }
        });
    }

    function moneyFmt(v) {
        return '{{ school_currency() }}' + Number(v).toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    }
    function compact(v) {
        return v >= 1000 ? (v / 1000).toFixed(1) + 'k' : v;
    }
});
</script>
@endpush
