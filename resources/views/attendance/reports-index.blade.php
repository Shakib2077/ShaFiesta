@extends('layouts.app')

@section('title', 'Attendance Reports')
@section('content')

<div class="page-head">
    <div>
        <h1 class="page-title">Attendance Reports</h1>
        <div class="page-sub">Daily, class, student and monthly summaries — print or save</div>
    </div>
</div>

<div class="row g-3">
    @php
        $reports = [
            ['route' => 'attendance.reports.daily', 'icon' => 'bi-calendar-day', 'title' => 'Daily Attendance Report', 'desc' => 'Who was present, absent, late or on leave for one date.', 'color' => 'stat-tile-1'],
            ['route' => 'attendance.reports.class', 'icon' => 'bi-people', 'title' => 'Class Attendance Report', 'desc' => 'A full attendance matrix for one class & month.', 'color' => 'stat-tile-4'],
            ['route' => 'attendance.reports.student', 'icon' => 'bi-person-check', 'title' => 'Student Attendance Report', 'desc' => 'One student\'s monthly percentages and recent record.', 'color' => 'stat-tile-6'],
            ['route' => 'attendance.reports.monthly', 'icon' => 'bi-calendar-month', 'title' => 'Monthly Attendance Report', 'desc' => 'Day-by-day totals with the overall monthly percentage.', 'color' => 'stat-tile-3'],
        ];
    @endphp
    @foreach($reports as $r)
        <div class="col-md-6">
            <a href="{{ route($r['route']) }}" class="quick-action p-4">
                <span class="qa-ic {{ $r['color'] }}"><i class="bi {{ $r['icon'] }}"></i></span>
                <span><span class="qa-t d-block fs-6">{{ $r['title'] }}</span><span class="qa-s">{{ $r['desc'] }}</span></span>
            </a>
        </div>
    @endforeach
</div>

<div class="sf-card mt-4">
    <div class="card-header"><i class="bi bi-lightning me-2 text-primary"></i>Quick shortcut</div>
    <div class="card-body">
        <form action="{{ route('attendance.reports.student') }}" method="GET" class="row g-2 align-items-end">
            <div class="col-md-8">
                <label class="form-label">Jump straight to a student's report</label>
                <select name="student_id" class="form-select" required>
                    <option value="">Select student…</option>
                    @foreach($students as $s)<option value="{{ $s->id }}">{{ $s->name }} ({{ $s->student_id }})</option>@endforeach
                </select>
            </div>
            <div class="col-md-2"><button class="btn btn-primary w-100">Open Report</button></div>
        </form>
    </div>
</div>
@endsection
