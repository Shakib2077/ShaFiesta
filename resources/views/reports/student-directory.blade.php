@extends('layouts.app')

@section('title', 'Student Directory')
@section('content')

<div class="page-head">
    <div>
        <h1 class="page-title">Student Directory</h1>
        <div class="page-sub">{{ $students->count() }} active student(s)</div>
    </div>
    <div class="toolbar">
        <a href="{{ route('students.export') }}" class="btn btn-light border"><i class="bi bi-download me-1"></i>CSV</a>
        <button onclick="window.print()" class="btn btn-primary"><i class="bi bi-printer me-1"></i>Print</button>
    </div>
</div>

<div class="filter-bar no-print">
    <form method="GET" class="row g-2 align-items-end">
        <div class="col-md-4">
            <x-select name="class_id" label="Class" :options="$classes->pluck('name','id')" value="{{ $classId }}" placeholder="All classes" />
        </div>
        <div class="col-md-3 d-flex gap-2"><button class="btn btn-soft-primary px-3"><i class="bi bi-search"></i>Load</button></div>
    </form>
</div>

<div class="d-none d-print-block mb-3">
    <h4 class="fw-bold mb-0">{{ school_setting('school_name') }}</h4>
    <div class="text-soft">Student Directory · Session {{ current_academic_year()?->name }} · {{ now()->format('d F Y') }}</div>
</div>

@if($students->count())
    @foreach($students->groupBy(fn ($s) => $s->schoolClass?->name ?: 'Unplaced') as $className => $list)
        <div class="sf-card mb-3">
            <div class="card-header py-2"><i class="bi bi-easel2 me-2 text-primary"></i>{{ $className }} <span class="badge text-bg-light border ms-1">{{ $list->count() }}</span></div>
            <div class="table-responsive">
                <table class="table sf-table mb-0">
                    <thead><tr><th>Roll</th><th>Student ID</th><th>Name</th><th>Section</th><th>Gender</th><th>Contact</th><th>Status</th></tr></thead>
                    <tbody>
                        @foreach($list->sortBy(fn ($s) => [$s->section?->name, $s->roll]) as $s)
                            <tr>
                                <td>{{ $s->roll ?: '—' }}</td>
                                <td><span class="badge text-bg-light border">{{ $s->student_id }}</span></td>
                                <td class="fw-semibold text-dark">{{ $s->name }}</td>
                                <td>{{ $s->section?->name ?: '—' }}</td>
                                <td>{{ ucfirst($s->gender) }}</td>
                                <td class="fs-8">{{ $s->phone ?: '—' }}</td>
                                <td><span class="badge text-bg-{{ $s->status_badge }}">{{ ucfirst($s->status) }}</span></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endforeach
@else
    <div class="sf-card"><div class="empty-state py-5"><i class="bi bi-people"></i><div class="es-title">No students match the selected class</div></div></div>
@endif
@endsection
