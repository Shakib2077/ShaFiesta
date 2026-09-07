@extends('layouts.app')

@section('title', 'Students')
@section('content')

<div class="page-head">
    <div>
        <h1 class="page-title">Students</h1>
        <div class="page-sub">Admissions directory · {{ $students->total() }} record(s)</div>
    </div>
    <div class="toolbar">
        <a href="{{ route('students.export', request()->query()) }}" class="btn btn-light border"><i class="bi bi-download me-1"></i>Export CSV</a>
        <a href="{{ route('students.create') }}" class="btn btn-primary"><i class="bi bi-person-plus me-1"></i>Admit Student</a>
    </div>
</div>

<div class="filter-bar">
    <form method="GET" class="row g-2 align-items-end">
        <div class="col-md-3 col-lg-2">
            <label class="form-label">Class</label>
            <select name="class_id" id="f-class" class="form-select" data-depend="section" data-source="{{ route('api.sections-of-class', ['schoolClass' => '__VALUE__']) }}">
                <option value="">All classes</option>
                @foreach($classes as $c)<option value="{{ $c->id }}" @selected(request('class_id') == $c->id)>{{ $c->name }}</option>@endforeach
            </select>
        </div>
        <div class="col-md-3 col-lg-2">
            <label class="form-label">Section</label>
            <select name="section_id" id="f-section" data-target="section" class="form-select">
                <option value="">All sections</option>
                @foreach($sections as $s)<option value="{{ $s->id }}" @selected(request('section_id') == $s->id)>{{ $s->name }}</option>@endforeach
            </select>
        </div>
        <div class="col-md-3 col-lg-2">
            <label class="form-label">Status</label>
            <select name="status" class="form-select">
                <option value="all">All statuses</option>
                @foreach($statuses as $st)<option value="{{ $st }}" @selected(request('status') === $st)>{{ ucfirst($st) }}</option>@endforeach
            </select>
        </div>
        <div class="col-md-3 col-lg-2">
            <label class="form-label">Gender</label>
            <select name="gender" class="form-select">
                <option value="all">All</option>
                <option value="male" @selected(request('gender') === 'male')>Male</option>
                <option value="female" @selected(request('gender') === 'female')>Female</option>
                <option value="other" @selected(request('gender') === 'other')>Other</option>
            </select>
        </div>
        <div class="col-md-6 col-lg-3">
            <label class="form-label">Search</label>
            <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Name, student ID, admission no…">
        </div>
        <div class="col-md-3 col-lg-1 d-flex gap-2">
            <button class="btn btn-soft-primary w-100"><i class="bi bi-search"></i></button>
            @if(request()->hasAny(['q','class_id','section_id','status','gender']))
                <a href="{{ route('students.index') }}" class="btn btn-light w-100">Reset</a>
            @endif
        </div>
    </form>
</div>

<div class="sf-card">
    <div class="table-responsive">
        <table class="table sf-table">
            <thead><tr>
                <th>Student</th><th>Student ID</th><th>Class & Section</th><th>Roll</th><th>Gender</th><th>Contact</th><th>Status</th><th class="text-end">Actions</th>
            </tr></thead>
            <tbody>
                @forelse($students as $student)
                    <tr>
                        <td>
                            <a href="{{ route('students.show', $student) }}" class="person-cell">
                                <x-person-avatar :model="$student" />
                                <span class="info"><span class="nm">{{ $student->name }}</span><span class="sm">{{ $student->admission_number }}</span></span>
                            </a>
                        </td>
                        <td><span class="badge text-bg-light border">{{ $student->student_id }}</span></td>
                        <td><b class="text-dark">{{ $student->schoolClass?->name ?: '—' }}</b> <span class="text-soft">{{ $student->section?->name }}</span></td>
                        <td>{{ $student->roll ?: '—' }}</td>
                        <td>{{ ucfirst($student->gender) }}</td>
                        <td><span class="text-soft fs-8">{{ $student->phone ?: '—' }}</span></td>
                        <td><span class="badge text-bg-{{ $student->status_badge }}">{{ ucfirst($student->status) }}</span></td>
                        <td class="text-end">
                            <div class="toolbar justify-content-end">
                                <a href="{{ route('students.show', $student) }}" class="btn btn-sm btn-soft-primary" data-bs-toggle="tooltip" title="Profile"><i class="bi bi-eye"></i></a>
                                <a href="{{ route('students.id-card', $student) }}" class="btn btn-sm btn-light border" data-bs-toggle="tooltip" title="ID Card"><i class="bi bi-credit-card-2-front"></i></a>
                                <a href="{{ route('students.edit', $student) }}" class="btn btn-sm btn-light border" data-bs-toggle="tooltip" title="Edit"><i class="bi bi-pencil"></i></a>
                                <form method="POST" action="{{ route('students.destroy', $student) }}" data-confirm="Move {{ $student->name }} to the recycle bin?">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-soft-danger" data-bs-toggle="tooltip" title="Soft delete"><i class="bi bi-trash3"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8"><div class="empty-state"><i class="bi bi-people"></i><div class="es-title">No students found</div>Adjust the filters or admit a new student.</div></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer py-2 px-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
        <span class="text-soft fs-8">Showing {{ $students->firstItem() ?: 0 }}–{{ $students->lastItem() ?: 0 }} of {{ $students->total() }}</span>
        {{ $students->links() }}
    </div>
</div>
@endsection
