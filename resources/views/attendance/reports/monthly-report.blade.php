@extends('layouts.app')

@section('title', 'Monthly Attendance Report')
@section('content')

<div class="page-head">
    <div>
        <h1 class="page-title">Monthly Attendance Report</h1>
        <div class="page-sub">{{ $month->format('F Y') }}</div>
    </div>
    <button onclick="window.print()" class="btn btn-primary"><i class="bi bi-printer me-1"></i>Print / Save PDF</button>
</div>

<div class="filter-bar no-print">
    <form method="GET" class="row g-2 align-items-end">
        <div class="col-md-3"><label class="form-label">Month</label><input type="month" name="month" value="{{ $month->format('Y-m') }}" class="form-control"></div>
        <div class="col-md-3"><x-select name="class_id" label="Class" :options="$classes->pluck('name','id')" value="{{ $classId }}" placeholder="All classes" /></div>
        <div class="col-md-3 d-flex gap-2"><button class="btn btn-soft-primary px-3"><i class="bi bi-search me-1"></i>Load</button></div>
    </form>
</div>

<div class="d-none d-print-block mb-3">
    <h4 class="fw-bold mb-0">{{ school_setting('school_name') }}</h4>
    <div class="text-soft">Monthly Attendance Report — {{ $month->format('F Y') }}</div>
</div>

<div class="row g-3 mb-3">
    <div class="col-6 col-md-3"><div class="summary-pill"><span class="sp-ic stat-tile-6"><i class="bi bi-check-circle"></i></span><div><div class="sp-v">{{ $summary['present'] }}</div><div class="sp-l">Present marks</div></div></div></div>
    <div class="col-6 col-md-3"><div class="summary-pill"><span class="sp-ic stat-tile-5"><i class="bi bi-x-circle"></i></span><div><div class="sp-v">{{ $summary['absent'] }}</div><div class="sp-l">Absent marks</div></div></div></div>
    <div class="col-6 col-md-3"><div class="summary-pill"><span class="sp-ic stat-tile-4"><i class="bi bi-clock"></i></span><div><div class="sp-v">{{ $summary['late'] }}</div><div class="sp-l">Late marks</div></div></div></div>
    <div class="col-6 col-md-3"><div class="summary-pill"><span class="sp-ic stat-tile-1"><i class="bi bi-percent"></i></span><div><div class="sp-v">{{ $summary['pct'] }}%</div><div class="sp-l">Monthly rate</div></div></div></div>
</div>

<div class="sf-card">
    <div class="table-responsive">
        <table class="table sf-table">
            <thead><tr><th>Date</th><th class="text-center">P</th><th class="text-center">A</th><th class="text-center">L</th><th class="text-center">V</th><th class="text-center">Total</th><th style="width:30%">Daily rate</th><th class="text-end">%</th></tr></thead>
            <tbody>
                @forelse($byDay as $d => $day)
                    <tr>
                        <td class="fw-semibold text-dark">{{ \Carbon\Carbon::parse($d)->format('l, d M') }}</td>
                        <td class="text-center text-success fw-semibold">{{ $day['present'] }}</td>
                        <td class="text-center text-danger fw-semibold">{{ $day['absent'] }}</td>
                        <td class="text-center text-warning fw-semibold">{{ $day['late'] }}</td>
                        <td class="text-center text-info fw-semibold">{{ $day['leave'] }}</td>
                        <td class="text-center">{{ $day['total'] }}</td>
                        <td><div class="progress" style="height:8px"><div class="progress-bar {{ $day['pct'] < 75 ? 'bg-danger' : 'bg-success' }}" style="width:{{ $day['pct'] }}%"></div></div></td>
                        <td class="text-end"><b>{{ $day['pct'] }}%</b></td>
                    </tr>
                @empty
                    <tr><td colspan="8"><div class="empty-state py-4"><i class="bi bi-calendar-x"></i><div class="es-title">No attendance recorded in {{ $month->format('F Y') }}</div></div></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
