@extends('layouts.app')

@section('title', 'Daily Attendance Report')
@section('content')

<div class="page-head">
    <div>
        <h1 class="page-title">Daily Attendance Report</h1>
        <div class="page-sub">{{ school_date($date) }}</div>
    </div>
    <button onclick="window.print()" class="btn btn-primary"><i class="bi bi-printer me-1"></i>Print / Save PDF</button>
</div>

<div class="filter-bar no-print">
    <form method="GET" class="row g-2 align-items-end">
        <div class="col-md-3"><label class="form-label">Date</label><input type="date" name="date" value="{{ $date->format('Y-m-d') }}" class="form-control"></div>
        <div class="col-md-3"><x-select name="class_id" label="Class" :options="$classes->pluck('name','id')" value="{{ $classId }}" placeholder="All classes" /></div>
        <div class="col-md-3 d-flex gap-2"><button class="btn btn-soft-primary px-3"><i class="bi bi-search me-1"></i>Load</button></div>
    </form>
</div>

<div class="row g-3 mb-3">
    <div class="col-6 col-md-2"><div class="summary-pill"><span class="sp-ic stat-tile-6"><i class="bi bi-check-circle"></i></span><div><div class="sp-v">{{ $counts['present'] }}</div><div class="sp-l">Present</div></div></div></div>
    <div class="col-6 col-md-2"><div class="summary-pill"><span class="sp-ic stat-tile-5"><i class="bi bi-x-circle"></i></span><div><div class="sp-v">{{ $counts['absent'] }}</div><div class="sp-l">Absent</div></div></div></div>
    <div class="col-6 col-md-2"><div class="summary-pill"><span class="sp-ic stat-tile-4"><i class="bi bi-clock"></i></span><div><div class="sp-v">{{ $counts['late'] }}</div><div class="sp-l">Late</div></div></div></div>
    <div class="col-6 col-md-2"><div class="summary-pill"><span class="sp-ic stat-tile-1"><i class="bi bi-backpack"></i></span><div><div class="sp-v">{{ $counts['leave'] }}</div><div class="sp-l">Leave</div></div></div></div>
    <div class="col-6 col-md-2"><div class="summary-pill"><span class="sp-ic stat-tile-3"><i class="bi bi-emoji-neutral"></i></span><div><div class="sp-v">{{ $counts['unmarked'] }}</div><div class="sp-l">Unmarked</div></div></div></div>
    <div class="col-6 col-md-2"><div class="summary-pill"><span class="sp-ic stat-tile-2"><i class="bi bi-people"></i></span><div><div class="sp-v">{{ $counts['total'] }}</div><div class="sp-l">Total roll</div></div></div></div>
</div>

<div class="report-head d-none no-print" style="display:none"></div>
<div class="d-none d-print-block mb-3">
    <h4 class="fw-bold mb-0">{{ school_setting('school_name') }}</h4>
    <div class="text-soft">Daily Attendance Report — {{ $date->format('l, d F Y') }}</div>
</div>

<div class="sf-card">
    <div class="table-responsive">
        <table class="table sf-table">
            <thead><tr><th>#</th><th>Student</th><th>Class</th><th>Section</th><th>Roll</th><th>Status</th></tr></thead>
            <tbody>
                @forelse($students as $i => $student)
                    @php $row = $rows->get($student->id); @endphp
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td>
                            <span class="person-cell" style="min-width:0">
                                <x-person-avatar :model="$student" />
                                <span class="info"><span class="nm">{{ $student->name }}</span><span class="sm">{{ $student->student_id }}</span></span>
                            </span>
                        </td>
                        <td>{{ $student->schoolClass?->name }}</td>
                        <td>{{ $student->section?->name }}</td>
                        <td>{{ $student->roll ?: '—' }}</td>
                        <td>
                            @if($row)
                                <span class="badge text-bg-{{ status_dot($row->status) }} px-3 py-2">{{ ucfirst($row->status) }}</span>
                                @if($row->remarks)<div class="text-soft fs-8 mt-1">{{ $row->remarks }}</div>@endif
                            @else
                                <span class="badge text-bg-light border text-secondary px-3 py-2">Not marked</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6"><div class="empty-state py-4"><i class="bi bi-inbox"></i><div class="es-title">No students match this filter</div></div></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer d-flex justify-content-between text-soft fs-8 flex-wrap gap-2">
        <span>Generated {{ now()->format('d M Y, h:i A') }} by {{ auth()->user()->name }}</span>
        <span>{{ school_setting('school_name') }} · {{ school_setting('phone') }}</span>
    </div>
</div>
@endsection
