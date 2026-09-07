@extends('layouts.app')

@section('title', 'Student Attendance Report')
@section('content')

<div class="page-head">
    <div>
        <h1 class="page-title">Student Attendance Report</h1>
        <div class="page-sub">{{ $student?->name ?: 'Pick a student below' }}</div>
    </div>
    @if($student)<button onclick="window.print()" class="btn btn-primary"><i class="bi bi-printer me-1"></i>Print</button>@endif
</div>

<div class="filter-bar no-print">
    <form method="GET" class="row g-2 align-items-end">
        <div class="col-md-7">
            <label class="form-label">Student</label>
            <select name="student_id" class="form-select" required>
                <option value="">Select student…</option>
                @foreach($students as $s)
                    <option value="{{ $s->id }}" @selected($studentId === $s->id)>{{ $s->name }} ({{ $s->student_id }})</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3"><button class="btn btn-soft-primary px-4"><i class="bi bi-search me-1"></i>Load</button></div>
    </form>
</div>

@if($student)
<div class="d-none d-print-block mb-3">
    <h4 class="fw-bold mb-0">{{ school_setting('school_name') }}</h4>
    <div class="text-soft">Student Attendance Report — {{ $student->name }} ({{ $student->student_id }})</div>
</div>

<div class="row g-4">
    <div class="col-lg-4">
        <div class="sf-card">
            <div class="card-body text-center">
                <x-person-avatar :model="$student" size="xl" />
                <h5 class="fw-bold mt-2 mb-0">{{ $student->name }}</h5>
                <div class="text-soft fs-7">{{ $student->student_id }} · {{ $student->full_class_name }}</div>
                <hr>
                <div class="info-list text-start fs-7">
                    <div><span class="k">Last 30 days</span><span class="v">—</span></div>
                    <div><span class="k">Contact</span><span class="v">{{ $student->phone ?: '—' }}</span></div>
                    <div><span class="k">Admitted</span><span class="v">{{ school_date($student->admission_date) }}</span></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="sf-card mb-4">
            <div class="card-header">Monthly Summary (last 6 months)</div>
            <div class="table-responsive">
                <table class="table sf-table">
                    <thead><tr><th>Month</th><th class="text-center">P</th><th class="text-center">A</th><th class="text-center">L</th><th class="text-center">V</th><th class="text-center">Total</th><th style="width:25%">Rate</th><th class="text-end">%</th></tr></thead>
                    <tbody>
                        @forelse($monthly as $label => $m)
                            <tr>
                                <td class="fw-semibold text-dark">{{ $label }}</td>
                                <td class="text-center text-success fw-semibold">{{ $m['present'] }}</td>
                                <td class="text-center text-danger fw-semibold">{{ $m['absent'] }}</td>
                                <td class="text-center text-warning fw-semibold">{{ $m['late'] }}</td>
                                <td class="text-center text-info fw-semibold">{{ $m['leave'] }}</td>
                                <td class="text-center">{{ $m['total'] }}</td>
                                <td><div class="progress" style="height:8px"><div class="progress-bar {{ $m['pct'] < 75 ? 'bg-danger' : 'bg-success' }}" style="width:{{ $m['pct'] }}%"></div></div></td>
                                <td class="text-end"><b>{{ $m['pct'] }}%</b></td>
                            </tr>
                        @empty
                            <tr><td colspan="8"><div class="empty-state py-3"><i class="bi bi-inbox"></i><div class="es-title">No attendance data yet</div></div></td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="sf-card">
            <div class="card-header">Recent Records</div>
            <div class="table-responsive">
                <table class="table sf-table">
                    <thead><tr><th>Date</th><th>Status</th><th>Remarks</th></tr></thead>
                    <tbody>
                        @forelse($recent as $r)
                            <tr>
                                <td>{{ school_date($r->date) }}</td>
                                <td><span class="badge text-bg-{{ status_dot($r->status) }} px-3">{{ ucfirst($r->status) }}</span></td>
                                <td class="fs-8 text-soft">{{ $r->remarks ?: '—' }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="3"><div class="empty-state py-3"><i class="bi bi-inbox"></i><div class="es-title">No records yet</div></div></td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endif
@endsection
