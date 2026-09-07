@extends('layouts.app')

@section('title', 'Reports')
@section('content')

<div class="page-head">
    <div>
        <h1 class="page-title">Reports Center</h1>
        <div class="page-sub">Print-ready reports and directories — all carrying school branding</div>
    </div>
</div>

<div class="row g-3">
    @php
        $links = [
            ['r' => 'reports.students', 'icon' => 'bi-person-lines-fill', 't' => 'Student Directory', 'd' => 'Class-wise roll list of all active students.', 'c' => 'stat-tile-1'],
            ['r' => 'attendance.reports.daily', 'icon' => 'bi-calendar-day', 't' => 'Daily Attendance', 'd' => 'Present/absent/late list for one date.', 'c' => 'stat-tile-6'],
            ['r' => 'attendance.reports.monthly', 'icon' => 'bi-calendar-month', 't' => 'Monthly Attendance', 'd' => 'Day-by-day totals with rates.', 'c' => 'stat-tile-4'],
            ['r' => 'attendance.reports.class', 'icon' => 'bi-people-fill', 't' => 'Class Attendance Matrix', 'd' => 'One class, one month, every student.', 'c' => 'stat-tile-3'],
            ['r' => 'reports.promotions', 'icon' => 'bi-arrow-up-circle-fill', 't' => 'Promotion Report', 'd' => 'Complete promotion log with new placements.', 'c' => 'stat-tile-2'],
            ['r' => 'students.index', 'icon' => 'bi-download', 't' => 'Export Students (CSV)', 'd' => 'Download the directory for Excel.', 'c' => 'stat-tile-5'],
        ];
    @endphp
    @foreach($links as $l)
        <div class="col-md-6 col-lg-4">
            <a href="{{ route($l['r']) }}" class="quick-action p-4 h-100">
                <span class="qa-ic {{ $l['c'] }}"><i class="bi {{ $l['icon'] }}"></i></span>
                <span><span class="qa-t d-block fs-6">{{ $l['t'] }}</span><span class="qa-s">{{ $l['d'] }}</span></span>
            </a>
        </div>
    @endforeach
</div>

<div class="sf-card mt-4">
    <div class="card-body fs-8 text-soft">
        <i class="bi bi-info-circle text-primary me-1"></i>
        All report pages include a <b>Print / Save PDF</b> button. PDFs are generated from the same branded templates used across the system
        (ID cards, invoices, notices) so the configured school name, logo and details always appear.
    </div>
</div>
@endsection
