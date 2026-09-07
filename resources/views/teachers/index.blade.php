@extends('layouts.app')

@section('title', 'Teachers')
@section('content')

<div class="page-head">
    <div>
        <h1 class="page-title">Teachers</h1>
        <div class="page-sub">Manage faculty records, assignments and salaries</div>
    </div>
    <a href="{{ route('teachers.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Add Teacher</a>
</div>

<div class="filter-bar">
    <form method="GET" class="row g-2 align-items-end">
        <div class="col-md-5 col-lg-4">
            <label class="form-label">Search</label>
            <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Name, teacher ID, designation…">
        </div>
        <div class="col-md-4 col-lg-3">
            <x-select name="status" label="Status" :options="['active' => 'Active', 'inactive' => 'Inactive', 'on_leave' => 'On Leave']" value="{{ request('status') }}" placeholder="All statuses" />
        </div>
        <div class="col-md-3 col-lg-3 d-flex gap-2">
            <button class="btn btn-soft-primary px-3"><i class="bi bi-search me-1"></i>Filter</button>
            @if(request()->hasAny(['q','status']))<a href="{{ route('teachers.index') }}" class="btn btn-light px-3">Reset</a>@endif
        </div>
    </form>
</div>

<div class="sf-card">
    <div class="table-responsive">
        <table class="table sf-table">
            <thead><tr>
                <th>Teacher</th><th>Teacher ID</th><th>Designation</th><th>Phone</th><th>Assignments</th><th>Status</th><th class="text-end">Actions</th>
            </tr></thead>
            <tbody>
                @forelse($teachers as $teacher)
                    <tr>
                        <td>
                            <a href="{{ route('teachers.show', $teacher) }}" class="person-cell">
                                <x-person-avatar :model="$teacher" />
                                <span class="info"><span class="nm">{{ $teacher->name }}</span><span class="sm">{{ $teacher->email ?: $teacher->qualification }}</span></span>
                            </a>
                        </td>
                        <td><span class="badge text-bg-light border">{{ $teacher->teacher_id }}</span></td>
                        <td>{{ $teacher->designation ?: '—' }}</td>
                        <td>{{ $teacher->phone ?: '—' }}</td>
                        <td>
                            <span class="badge text-bg-light border">{{ $teacher->classes_count }} classes</span>
                            <span class="badge text-bg-light border">{{ $teacher->subjects_count }} subjects</span>
                        </td>
                        <td><span class="badge text-bg-{{ $teacher->status_badge }}">{{ ucwords(str_replace('_',' ',$teacher->status)) }}</span></td>
                        <td class="text-end">
                            <div class="toolbar justify-content-end">
                                <a href="{{ route('teachers.show', $teacher) }}" class="btn btn-sm btn-soft-primary"><i class="bi bi-eye"></i></a>
                                <a href="{{ route('teachers.edit', $teacher) }}" class="btn btn-sm btn-light border"><i class="bi bi-pencil"></i></a>
                                <form method="POST" action="{{ route('teachers.destroy', $teacher) }}" data-confirm="Delete {{ $teacher->name }}'s record?">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-soft-danger"><i class="bi bi-trash3"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7"><div class="empty-state"><i class="bi bi-person-x"></i><div class="es-title">No teachers found</div>Add teachers to build the faculty directory.</div></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer py-2 px-3">{{ $teachers->links() }}</div>
</div>
@endsection
