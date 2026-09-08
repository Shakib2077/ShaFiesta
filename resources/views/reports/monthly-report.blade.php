@extends('layouts.app')
@section('title', "Monthly Report — {$monthName}")
@section('content')
<div class="page-head d-flex justify-content-between align-items-center">
    <div>
        <h1 class="page-title">Monthly School Report</h1>
        <p class="page-sub">{{ $monthName }} · {{ school_setting('school_name', 'SHAFIESTA') }}</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('reports.monthly.pdf', ['month' => $month, 'year' => $year, 'academic_year_id' => $academicYearId]) }}" class="btn btn-primary btn-sm"><i class="bi bi-filetype-pdf"></i> Download PDF</a>
        <button onclick="window.print()" class="btn btn-outline-secondary btn-sm"><i class="bi bi-printer"></i> Print</button>
        <a href="{{ route('reports.monthly') }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left"></i> Back</a>
    </div>
</div>

<div class="row g-4">

    {{-- Student Summary --}}
    <div class="col-md-6 col-lg-4">
        <div class="sf-card h-100">
            <div class="card-header"><h6 class="fw-bold mb-0"><i class="bi bi-people-fill text-primary"></i> Student Summary</h6></div>
            <div class="card-body">
                <div class="row g-2 text-center">
                    <div class="col-4"><div class="stat-tile-2 rounded-3 p-2"><div class="sp-v">{{ $totalStudents }}</div><div class="sp-l">Total</div></div></div>
                    <div class="col-4"><div class="stat-tile-6 rounded-3 p-2"><div class="sp-v text-success">+{{ $newAdmissions }}</div><div class="sp-l">New</div></div></div>
                    <div class="col-4"><div class="stat-tile-1 rounded-3 p-2"><div class="sp-v">{{ $activeStudents }}</div><div class="sp-l">Active</div></div></div>
                    <div class="col-6"><div class="sp-l text-muted">Transferred: <strong>{{ $transferred }}</strong></div></div>
                    <div class="col-6"><div class="sp-l text-muted">Graduated: <strong>{{ $graduated }}</strong></div></div>
                </div>
            </div>
        </div>
    </div>

    {{-- Attendance --}}
    <div class="col-md-6 col-lg-4">
        <div class="sf-card h-100">
            <div class="card-header"><h6 class="fw-bold mb-0"><i class="bi bi-clipboard2-check text-success"></i> Attendance</h6></div>
            <div class="card-body">
                <div class="text-center mb-3">
                    <div style="font-size:2rem;font-weight:700;color:{{ $attendancePct >= 75 ? 'var(--bs-success)' : ($attendancePct >= 50 ? 'var(--bs-warning)' : 'var(--bs-danger)') }}">{{ $attendancePct }}%</div>
                    <div class="fs-8 text-muted">Overall Attendance</div>
                </div>
                <div class="d-flex justify-content-around fs-8">
                    <div class="text-center"><strong class="text-success">{{ $presentCount }}</strong><br>Present</div>
                    <div class="text-center"><strong class="text-danger">{{ $absentCount }}</strong><br>Absent</div>
                    <div class="text-center"><strong class="text-warning">{{ $lateCount }}</strong><br>Late</div>
                    <div class="text-center"><strong class="text-info">{{ $leaveCount }}</strong><br>Leave</div>
                </div>
            </div>
        </div>
    </div>

    {{-- Academic --}}
    <div class="col-md-6 col-lg-4">
        <div class="sf-card h-100">
            <div class="card-header"><h6 class="fw-bold mb-0"><i class="bi bi-trophy text-warning"></i> Academic</h6></div>
            <div class="card-body">
                <div class="text-center mb-3">
                    <div style="font-size:2rem;font-weight:700">{{ $avgGpa }}%</div>
                    <div class="fs-8 text-muted">Average Performance</div>
                </div>
                <div class="d-flex justify-content-around fs-8">
                    <div class="text-center"><strong class="text-success">{{ $passRate }}%</strong><br>Pass</div>
                    <div class="text-center"><strong class="text-danger">{{ $failRate }}%</strong><br>Fail</div>
                </div>
                @if($topClass)
                    <div class="mt-2 fs-8 text-center text-muted">Top Class: <strong>{{ $topClass->name }}</strong> ({{ $topClass->avg_pct }}%)</div>
                @endif
            </div>
        </div>
    </div>

    {{-- Finance --}}
    <div class="col-md-6 col-lg-4">
        <div class="sf-card h-100">
            <div class="card-header"><h6 class="fw-bold mb-0"><i class="bi bi-cash-coin text-info"></i> Finance</h6></div>
            <div class="card-body">
                <div class="row g-2 fs-8">
                    <div class="col-6 d-flex justify-content-between"><span>Fee Collection</span><strong class="text-success">{{ money($feeCollection) }}</strong></div>
                    <div class="col-6 d-flex justify-content-between"><span>Pending Fees</span><strong class="text-danger">{{ money($pendingFees) }}</strong></div>
                    <div class="col-6 d-flex justify-content-between"><span>Expenses</span><strong class="text-warning">{{ money($totalExpenses) }}</strong></div>
                    <div class="col-6 d-flex justify-content-between"><span>Salary</span><strong>{{ money($salaryExpense) }}</strong></div>
                    <div class="col-12 d-flex justify-content-between border-top pt-2"><span>Net Balance</span><strong class="text-{{ $netBalance >= 0 ? 'success' : 'danger' }}">{{ money($netBalance) }}</strong></div>
                </div>
            </div>
        </div>
    </div>

    {{-- Library --}}
    <div class="col-md-6 col-lg-4">
        <div class="sf-card h-100">
            <div class="card-header"><h6 class="fw-bold mb-0"><i class="bi bi-journal-richtext text-secondary"></i> Library</h6></div>
            <div class="card-body">
                <div class="row g-2 text-center fs-8">
                    <div class="col-4"><strong>{{ $totalBooks }}</strong><br>Total Books</div>
                    <div class="col-4"><strong class="text-primary">{{ $booksIssued }}</strong><br>Issued</div>
                    <div class="col-4"><strong class="text-danger">{{ $overdueBooks }}</strong><br>Overdue</div>
                </div>
            </div>
        </div>
    </div>

    {{-- Transport --}}
    <div class="col-md-6 col-lg-4">
        <div class="sf-card h-100">
            <div class="card-header"><h6 class="fw-bold mb-0"><i class="bi bi-bus-front text-primary"></i> Transport</h6></div>
            <div class="card-body">
                <div class="row g-2 text-center fs-8">
                    <div class="col-6"><strong>{{ $activeBuses }}</strong><br>Active Buses</div>
                    <div class="col-6"><strong>{{ $transportStudents }}</strong><br>Students Using</div>
                </div>
            </div>
        </div>
    </div>

    {{-- Events --}}
    <div class="col-md-6 col-lg-4">
        <div class="sf-card h-100">
            <div class="card-header"><h6 class="fw-bold mb-0"><i class="bi bi-calendar-event text-success"></i> Events</h6></div>
            <div class="card-body">
                <div class="text-center mb-2 fs-8"><strong>{{ $eventsConducted }}</strong> events conducted this month</div>
                @if($upcomingEvents->count())
                    <div class="fs-8">
                        @foreach($upcomingEvents as $event)
                            <div class="d-flex justify-content-between {{ !$loop->last ? 'border-bottom py-1' : 'pt-1' }}">
                                <span>{{ $event->title }}</span>
                                <span class="text-muted">{{ school_date($event->event_date) }}</span>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center text-muted fs-8">No upcoming events</div>
                @endif
            </div>
        </div>
    </div>

    {{-- Smart Alerts --}}
    <div class="col-md-6 col-lg-4">
        <div class="sf-card h-100">
            <div class="card-header"><h6 class="fw-bold mb-0"><i class="bi bi-lightning-charge text-warning"></i> Smart Alerts</h6></div>
            <div class="card-body">
                <div class="d-flex justify-content-around text-center fs-8 mb-2">
                    <div><strong class="text-danger">{{ $criticalAlerts->count() }}</strong><br>Critical</div>
                    <div><strong class="text-warning">{{ $warningAlerts->count() }}</strong><br>Warnings</div>
                    <div><strong class="text-info">{{ count($allAlerts) - $criticalAlerts->count() - $warningAlerts->count() }}</strong><br>Info</div>
                </div>
                @if($criticalAlerts->count() > 0)
                    <div class="fs-8">
                        @foreach($criticalAlerts->take(3) as $alert)
                            <div class="text-danger mb-1">⚠ {{ $alert['title'] ?? 'Critical issue detected' }}</div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- Low Attendance Students --}}
    @if($lowAttStudents->count())
    <div class="col-12">
        <div class="sf-card">
            <div class="card-header"><h6 class="fw-bold mb-0"><i class="bi bi-exclamation-triangle text-danger"></i> Low Attendance Students (below {{ $threshold }}%)</h6></div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table sf-table mb-0">
                        <thead><tr><th>#</th><th>Student</th><th>Class</th><th>Attendance</th></tr></thead>
                        <tbody>
                        @foreach($lowAttStudents as $s)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $s->name }} <small class="text-muted">({{ $s->student_id }})</small></td>
                                <td>{{ $s->schoolClass?->name ?? '-' }} {{ $s->section ? '- '.$s->section->name : '' }}</td>
                                <td><span class="text-danger fw-bold">{{ round($s->present_att / $s->total_att * 100, 1) }}%</span></td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    @endif

    {{-- Top Students --}}
    @if($topStudents->count())
    <div class="col-12">
        <div class="sf-card">
            <div class="card-header"><h6 class="fw-bold mb-0"><i class="bi bi-award text-warning"></i> Top Performing Students</h6></div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table sf-table mb-0">
                        <thead><tr><th>Rank</th><th>Student</th><th>Class</th><th>Average</th></tr></thead>
                        <tbody>
                        @foreach($topStudents as $idx => $ts)
                            <tr>
                                <td><span class="badge text-bg-{{ $idx === 0 ? 'warning' : ($idx < 3 ? 'secondary' : 'light') }}">{{ $idx + 1 }}</span></td>
                                <td>{{ $ts['student']->name }} <small class="text-muted">({{ $ts['student']->student_id }})</small></td>
                                <td>{{ $ts['student']->schoolClass?->name ?? '-' }}</td>
                                <td><strong class="text-success">{{ $ts['avg'] }}%</strong></td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    @endif

</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Attendance donut
    const attCtx = document.getElementById('attendanceChart');
    if (attCtx) {
        new Chart(attCtx, { type: 'doughnut', data: {
            labels: ['Present', 'Absent', 'Late', 'Leave'],
            datasets: [{ data: [{{ $presentCount }}, {{ $absentCount }}, {{ $lateCount }}, {{ $leaveCount }}],
                backgroundColor: ['#198754', '#dc3545', '#ffc107', '#0dcaf0'] }]
        }, options: { responsive: true, plugins: { legend: { position: 'bottom' } } } });
    }
});
</script>
@endpush
