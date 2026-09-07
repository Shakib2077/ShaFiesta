@extends('layouts.app')

@section('title', 'Academic Years')
@section('content')

<div class="page-head">
    <div>
        <h1 class="page-title">Academic Years</h1>
        <div class="page-sub">Define the school calendar sessions. Only one year can be active at a time.</div>
    </div>
    <a href="{{ route('academic-years.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Add Academic Year</a>
</div>

<div class="filter-bar">
    <form method="GET" class="row g-2 align-items-end">
        <div class="col-md-8 col-lg-5">
            <label class="form-label">Search</label>
            <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Search by session name (e.g. 2026–2027)">
        </div>
        <div class="col-md-4 col-lg-3 d-flex gap-2">
            <button class="btn btn-soft-primary px-3"><i class="bi bi-search me-1"></i>Filter</button>
            @if(request()->has('q'))<a href="{{ route('academic-years.index') }}" class="btn btn-light px-3">Reset</a>@endif
        </div>
    </form>
</div>

<div class="sf-card">
    <div class="table-responsive">
        <table class="table sf-table">
            <thead>
                <tr>
                    <th>Session</th>
                    <th>Start date</th>
                    <th>End date</th>
                    <th>Status</th>
                    <th>Students</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($years as $year)
                    <tr>
                        <td>
                            <div class="fw-bold text-dark">{{ $year->name }}</div>
                            @if($year->is_active)<span class="badge text-bg-success"><i class="bi bi-check-circle me-1"></i>Current session</span>@endif
                        </td>
                        <td>{{ school_date($year->start_date) }}</td>
                        <td>{{ school_date($year->end_date) }}</td>
                        <td>
                            @if($year->is_active)
                                <span class="badge text-bg-success">Active</span>
                            @else
                                <span class="badge text-bg-light border text-secondary">Inactive</span>
                            @endif
                        </td>
                        <td>
                            <span class="badge text-bg-light border">{{ $year->students_count }} enrolled</span>
                        </td>
                        <td class="text-end">
                            <div class="toolbar justify-content-end">
                                <a href="{{ route('academic-years.edit', $year) }}" class="btn btn-sm btn-soft-primary" data-bs-toggle="tooltip" title="Edit"><i class="bi bi-pencil"></i></a>
                                <form method="POST" action="{{ route('academic-years.destroy', $year) }}" data-confirm="Delete this academic year?">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-soft-danger" data-bs-toggle="tooltip" title="Delete"><i class="bi bi-trash3"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6"><div class="empty-state"><i class="bi bi-calendar-x"></i><div class="es-title">No academic years yet</div>Create your first session to get started.</div></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer py-2 px-3">
        {{ $years->links() }}
    </div>
</div>
@endsection
