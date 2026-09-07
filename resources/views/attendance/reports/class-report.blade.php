@extends('layouts.app')

@section('title', 'Class Attendance Report')
@section('content')

<div class="page-head">
    <div>
        <h1 class="page-title">Class Attendance Report</h1>
        <div class="page-sub">Full monthly matrix for one class</div>
    </div>
    <button onclick="window.print()" class="btn btn-primary"><i class="bi bi-printer me-1"></i>Print / Save PDF</button>
</div>

<div class="filter-bar no-print">
    <form method="GET" class="row g-2 align-items-end">
        <div class="col-md-3"><x-select name="class_id" label="Class" :options="$classes->pluck('name','id')" value="{{ $classId }}" required /></div>
        <div class="col-md-3"><label class="form-label">Month</label><input type="month" name="month" value="{{ $month->format('Y-m') }}" class="form-control"></div>
        <div class="col-md-3 d-flex gap-2"><button class="btn btn-soft-primary px-3"><i class="bi bi-search me-1"></i>Load</button></div>
    </form>
</div>

@if($classId)
<div class="d-none d-print-block mb-3">
    <h4 class="fw-bold mb-0">{{ school_setting('school_name') }}</h4>
    <div class="text-soft">Class Attendance Report — {{ \App\Models\SchoolClass::find($classId)?->name }} · {{ $month->format('F Y') }}</div>
</div>

<div class="sf-card mb-3">
    <div class="table-responsive">
        <table class="table sf-table table-sm">
            <thead>
                <tr>
                    <th style="min-width:200px">Student</th>
                    <th>Roll</th>
                    @foreach($days as $d)
                        <th class="text-center" style="min-width:26px">{{ \Carbon\Carbon::parse($d)->format('j') }}</th>
                    @endforeach
                    <th class="text-center">P</th><th class="text-center">A</th><th class="text-center">L</th><th class="text-center">V</th><th class="text-center">%</th>
                </tr>
            </thead>
            <tbody>
                @forelse($studentStats as $stat)
                    <tr>
                        <td>
                            <span class="person-cell" style="min-width:0">
                                <x-person-avatar :model="$stat['student']" />
                                <span class="info"><span class="nm">{{ $stat['student']->name }}</span></span>
                            </span>
                        </td>
                        <td>{{ $stat['student']->roll ?: '—' }}</td>
                        @foreach($stat['days'] as $day)
                            <td class="text-center p-0">
                                @if($day)
                                    <span class="badge p-1 m-1 text-bg-{{ status_dot($day->status) }}" style="width:22px" data-bs-toggle="tooltip" title="{{ ucfirst($day->status) }}">{{ strtoupper($day->status[0]) }}</span>
                                @else<span class="text-soft p-1">·</span>@endif
                            </td>
                        @endforeach
                        <td class="text-center fw-semibold text-success">{{ $stat['present'] }}</td>
                        <td class="text-center fw-semibold text-danger">{{ $stat['absent'] }}</td>
                        <td class="text-center fw-semibold text-warning">{{ $stat['late'] }}</td>
                        <td class="text-center fw-semibold text-info">{{ $stat['leave'] }}</td>
                        <td class="text-center"><b>{{ $stat['pct'] }}%</b></td>
                    </tr>
                @empty
                    <tr><td colspan="14"><div class="empty-state py-4"><i class="bi bi-inbox"></i><div class="es-title">No attendance recorded this month</div></div></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@include('partials.attendance-legend')
@else
<div class="sf-card"><div class="empty-state py-5"><i class="bi bi-search"></i><div class="es-title">Choose a class & month</div>P = Present · A = Absent · L = Late · V = Leave</div></div>
@endif
@endsection
