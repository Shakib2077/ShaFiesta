@extends('layouts.app')
@section('title', 'Print Center')
@section('content')
<div class="page-head">
    <h1 class="page-title">Print Center</h1>
    <p class="page-sub">Centralized print interface for all school documents</p>
</div>

<div class="row g-4">

    {{-- Student List --}}
    <div class="col-md-4 col-sm-6">
        <div class="sf-card p-4 text-center h-100">
            <div class="stat-tile-2 rounded-3 p-3 d-inline-block mb-3"><i class="bi bi-people-fill fs-3"></i></div>
            <h6 class="fw-bold">Student List</h6>
            <p class="text-muted fs-8 mb-3">Print student directory filtered by class and section</p>
            <a href="{{ route('reports.generate', ['type' => 'students', 'format' => 'pdf']) }}" class="btn btn-outline-primary btn-sm"><i class="bi bi-printer"></i> Print</a>
        </div>
    </div>

    {{-- Attendance Sheet --}}
    <div class="col-md-4 col-sm-6">
        <div class="sf-card p-4 text-center h-100">
            <div class="stat-tile-6 rounded-3 p-3 d-inline-block mb-3"><i class="bi bi-clipboard2-check fs-3"></i></div>
            <h6 class="fw-bold">Attendance Sheet</h6>
            <p class="text-muted fs-8 mb-3">Print daily attendance sheet for any class/section</p>
            <a href="{{ route('attendance.mark') }}" class="btn btn-outline-success btn-sm"><i class="bi bi-printer"></i> Go to Attendance</a>
        </div>
    </div>

    {{-- Class Routine --}}
    <div class="col-md-4 col-sm-6">
        <div class="sf-card p-4 text-center h-100">
            <div class="stat-tile-1 rounded-3 p-3 d-inline-block mb-3"><i class="bi bi-calendar-week fs-3"></i></div>
            <h6 class="fw-bold">Class Routine</h6>
            <p class="text-muted fs-8 mb-3">Print weekly timetable for a class or teacher</p>
            <a href="{{ route('routines.print') }}" class="btn btn-outline-primary btn-sm"><i class="bi bi-printer"></i> Print Routine</a>
        </div>
    </div>

    {{-- Mark Sheet --}}
    <div class="col-md-4 col-sm-6">
        <div class="sf-card p-4 text-center h-100">
            <div class="stat-tile-4 rounded-3 p-3 d-inline-block mb-3"><i class="bi bi-pencil-square fs-3"></i></div>
            <h6 class="fw-bold">Mark Sheet</h6>
            <p class="text-muted fs-8 mb-3">Print exam mark sheets for a class</p>
            <a href="{{ route('exams.index') }}" class="btn btn-outline-warning btn-sm"><i class="bi bi-printer"></i> Go to Exams</a>
        </div>
    </div>

    {{-- Report Card --}}
    <div class="col-md-4 col-sm-6">
        <div class="sf-card p-4 text-center h-100">
            <div class="stat-tile-5 rounded-3 p-3 d-inline-block mb-3"><i class="bi bi-trophy fs-3"></i></div>
            <h6 class="fw-bold">Report Card</h6>
            <p class="text-muted fs-8 mb-3">Generate and print individual or batch report cards</p>
            <a href="{{ route('results.batch-report-cards') }}" class="btn btn-outline-danger btn-sm"><i class="bi bi-printer"></i> Report Cards</a>
        </div>
    </div>

    {{-- ID Cards --}}
    <div class="col-md-4 col-sm-6">
        <div class="sf-card p-4 text-center h-100">
            <div class="stat-tile-3 rounded-3 p-3 d-inline-block mb-3"><i class="bi bi-credit-card fs-3"></i></div>
            <h6 class="fw-bold">ID Cards</h6>
            <p class="text-muted fs-8 mb-3">Print student, teacher, or staff ID cards in bulk</p>
            <a href="{{ route('bulk.index') }}#id-cards" class="btn btn-outline-info btn-sm"><i class="bi bi-printer"></i> Print ID Cards</a>
        </div>
    </div>

    {{-- Fee Invoice --}}
    <div class="col-md-4 col-sm-6">
        <div class="sf-card p-4 text-center h-100">
            <div class="stat-tile-4 rounded-3 p-3 d-inline-block mb-3"><i class="bi bi-receipt fs-3"></i></div>
            <h6 class="fw-bold">Fee Invoice</h6>
            <p class="text-muted fs-8 mb-3">Print fee invoices for students</p>
            <a href="{{ route('finance.invoices.fee') }}" class="btn btn-outline-warning btn-sm"><i class="bi bi-printer"></i> Fee Invoices</a>
        </div>
    </div>

    {{-- Salary Slip --}}
    <div class="col-md-4 col-sm-6">
        <div class="sf-card p-4 text-center h-100">
            <div class="stat-tile-2 rounded-3 p-3 d-inline-block mb-3"><i class="bi bi-wallet2 fs-3"></i></div>
            <h6 class="fw-bold">Salary Slip</h6>
            <p class="text-muted fs-8 mb-3">Print salary slips for teachers and staff</p>
            <a href="{{ route('salaries.index') }}" class="btn btn-outline-primary btn-sm"><i class="bi bi-printer"></i> Salary Slips</a>
        </div>
    </div>

    {{-- Certificate --}}
    <div class="col-md-4 col-sm-6">
        <div class="sf-card p-4 text-center h-100">
            <div class="stat-tile-5 rounded-3 p-3 d-inline-block mb-3"><i class="bi bi-award fs-3"></i></div>
            <h6 class="fw-bold">Certificates</h6>
            <p class="text-muted fs-8 mb-3">Generate and print school certificates</p>
            <a href="{{ route('documents.certificates') }}" class="btn btn-outline-danger btn-sm"><i class="bi bi-printer"></i> Certificates</a>
        </div>
    </div>

    {{-- Library Report --}}
    <div class="col-md-4 col-sm-6">
        <div class="sf-card p-4 text-center h-100">
            <div class="stat-tile-6 rounded-3 p-3 d-inline-block mb-3"><i class="bi bi-journal-richtext fs-3"></i></div>
            <h6 class="fw-bold">Library Report</h6>
            <p class="text-muted fs-8 mb-3">Print book catalog and issue records</p>
            <a href="{{ route('library.issues') }}" class="btn btn-outline-success btn-sm"><i class="bi bi-printer"></i> Library</a>
        </div>
    </div>

    {{-- Finance Report --}}
    <div class="col-md-4 col-sm-6">
        <div class="sf-card p-4 text-center h-100">
            <div class="stat-tile-1 rounded-3 p-3 d-inline-block mb-3"><i class="bi bi-bar-chart-line fs-3"></i></div>
            <h6 class="fw-bold">Finance Report</h6>
            <p class="text-muted fs-8 mb-3">Print financial summaries and reports</p>
            <a href="{{ route('finance.dashboard') }}" class="btn btn-outline-primary btn-sm"><i class="bi bi-printer"></i> Finance</a>
        </div>
    </div>

    {{-- Routine Print --}}
    <div class="col-md-4 col-sm-6">
        <div class="sf-card p-4 text-center h-100">
            <div class="stat-tile-3 rounded-3 p-3 d-inline-block mb-3"><i class="bi bi-calendar-event fs-3"></i></div>
            <h6 class="fw-bold">School Calendar</h6>
            <p class="text-muted fs-8 mb-3">Print school calendar with events and exams</p>
            <a href="{{ route('calendar.index') }}" class="btn btn-outline-info btn-sm"><i class="bi bi-printer"></i> Calendar</a>
        </div>
    </div>

</div>
@endsection
