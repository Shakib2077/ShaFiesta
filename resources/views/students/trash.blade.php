@extends('layouts.app')

@section('title', 'Recycle Bin')
@section('content')

<div class="page-head">
    <div>
        <h1 class="page-title">Recycle Bin</h1>
        <div class="page-sub">Soft-deleted student records — restore or delete permanently</div>
    </div>
    <a href="{{ route('students.index') }}" class="btn btn-light border"><i class="bi bi-arrow-left me-1"></i>All Students</a>
</div>

<div class="filter-bar">
    <form method="GET" class="row g-2 align-items-end">
        <div class="col-md-6 col-lg-5">
            <label class="form-label">Search deleted records</label>
            <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Student name">
        </div>
        <div class="col-md-4 col-lg-3 d-flex gap-2">
            <button class="btn btn-soft-primary px-3"><i class="bi bi-search me-1"></i>Filter</button>
            @if(request()->has('q'))<a href="{{ route('students.trash') }}" class="btn btn-light px-3">Reset</a>@endif
        </div>
    </form>
</div>

<div class="sf-card">
    <div class="table-responsive">
        <table class="table sf-table">
            <thead><tr><th>Student</th><th>Student ID</th><th>Class & Section</th><th>Deleted on</th><th class="text-end">Actions</th></tr></thead>
            <tbody>
                @forelse($students as $student)
                    <tr>
                        <td>
                            <span class="person-cell">
                                <x-person-avatar :model="$student" />
                                <span class="info"><span class="nm">{{ $student->name }}</span><span class="sm">{{ $student->admission_number }}</span></span>
                            </span>
                        </td>
                        <td><span class="badge text-bg-light border">{{ $student->student_id }}</span></td>
                        <td>{{ $student->schoolClass?->name ?: '—' }} <span class="text-soft">{{ $student->section?->name }}</span></td>
                        <td class="text-soft">{{ $student->deleted_at->format('d M Y, h:i A') }}</td>
                        <td class="text-end">
                            <div class="toolbar justify-content-end">
                                <form method="POST" action="{{ route('students.restore', $student) }}">
                                    @csrf
                                    <button class="btn btn-sm btn-soft-success"><i class="bi bi-arrow-counterclockwise me-1"></i>Restore</button>
                                </form>
                                <form method="POST" action="{{ route('students.force-delete', $student) }}" data-confirm="Permanently delete {{ $student->name }}? All records (documents, attendance, fees) will be removed. This cannot be undone.">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-soft-danger"><i class="bi bi-trash3 me-1"></i>Delete Forever</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5"><div class="empty-state"><i class="bi bi-trash3"></i><div class="es-title">Recycle bin is empty</div>Soft-deleted students will appear here.</div></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer py-2 px-3">{{ $students->links() }}</div>
</div>
@endsection
