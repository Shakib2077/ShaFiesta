@extends('layouts.app')
@section('title', 'Advanced Student Finder')
@section('content')
<div class="page-head">
    <h1 class="page-title">Advanced Student Finder</h1>
    <p class="page-sub">Search and filter students with multiple criteria</p>
</div>

@if(session('success'))<div class="alert alert-success alert-dismissible fade show"><i class="bi bi-check-circle"></i> {{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>@endif

<div class="row g-4">
    {{-- Filter Panel --}}
    <div class="col-lg-3">
        <div class="sf-card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h6 class="fw-bold mb-0"><i class="bi bi-funnel"></i> Filters</h6>
            </div>
            <div class="card-body">
                <form action="{{ route('search.index') }}" method="GET" id="searchForm">
                    {{-- Search --}}
                    <div class="mb-3">
                        <input type="text" name="search" class="form-control form-control-sm" placeholder="Name, ID, Phone..." value="{{ $filters['search'] ?? '' }}">
                    </div>

                    {{-- Academic Year --}}
                    <div class="mb-3">
                        <label class="form-label fs-8 fw-semibold">Academic Year</label>
                        <select name="academic_year_id" class="form-select form-select-sm">
                            <option value="">All Years</option>
                            @foreach($academicYears as $y)
                                <option value="{{ $y->id }}" {{ ($filters['academic_year_id'] ?? '') == $y->id ? 'selected' : '' }}>{{ $y->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Class & Section --}}
                    <div class="mb-3">
                        <label class="form-label fs-8 fw-semibold">Class</label>
                        <select name="class_id" class="form-select form-select-sm">
                            <option value="">All Classes</option>
                            @foreach($classes as $c)
                                <option value="{{ $c->id }}" {{ ($filters['class_id'] ?? '') == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fs-8 fw-semibold">Section</label>
                        <select name="section_id" class="form-select form-select-sm">
                            <option value="">All Sections</option>
                            @foreach($sections as $s)
                                <option value="{{ $s->id }}" {{ ($filters['section_id'] ?? '') == $s->id ? 'selected' : '' }}>{{ $s->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Gender --}}
                    <div class="mb-3">
                        <label class="form-label fs-8 fw-semibold">Gender</label>
                        <select name="gender" class="form-select form-select-sm">
                            <option value="">All</option>
                            <option value="male" {{ ($filters['gender'] ?? '') === 'male' ? 'selected' : '' }}>Male</option>
                            <option value="female" {{ ($filters['gender'] ?? '') === 'female' ? 'selected' : '' }}>Female</option>
                        </select>
                    </div>

                    {{-- Status --}}
                    <div class="mb-3">
                        <label class="form-label fs-8 fw-semibold">Status</label>
                        <select name="status" class="form-select form-select-sm">
                            <option value="">All</option>
                            @foreach(['active', 'inactive', 'transferred', 'graduated'] as $st)
                                <option value="{{ $st }}" {{ ($filters['status'] ?? '') === $st ? 'selected' : '' }}>{{ ucfirst($st) }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Attendance Range --}}
                    <div class="mb-3">
                        <label class="form-label fs-8 fw-semibold">Attendance %</label>
                        <div class="input-group input-group-sm">
                            <input type="number" name="min_attendance" class="form-control" placeholder="Min" min="0" max="100" value="{{ $filters['min_attendance'] ?? '' }}">
                            <span class="input-group-text">–</span>
                            <input type="number" name="max_attendance" class="form-control" placeholder="Max" min="0" max="100" value="{{ $filters['max_attendance'] ?? '' }}">
                        </div>
                    </div>

                    {{-- GPA Range --}}
                    <div class="mb-3">
                        <label class="form-label fs-8 fw-semibold">GPA / Average %</label>
                        <div class="input-group input-group-sm">
                            <input type="number" name="min_gpa" class="form-control" placeholder="Min" min="0" max="100" value="{{ $filters['min_gpa'] ?? '' }}">
                            <span class="input-group-text">–</span>
                            <input type="number" name="max_gpa" class="form-control" placeholder="Max" min="0" max="100" value="{{ $filters['max_gpa'] ?? '' }}">
                        </div>
                    </div>

                    {{-- Fee Status --}}
                    <div class="mb-3">
                        <label class="form-label fs-8 fw-semibold">Fee Status</label>
                        <select name="fee_status" class="form-select form-select-sm">
                            <option value="">All</option>
                            <option value="paid" {{ ($filters['fee_status'] ?? '') === 'paid' ? 'selected' : '' }}>Paid</option>
                            <option value="due" {{ ($filters['fee_status'] ?? '') === 'due' ? 'selected' : '' }}>Due</option>
                        </select>
                    </div>

                    {{-- Transport --}}
                    <div class="mb-3">
                        <label class="form-label fs-8 fw-semibold">Transport</label>
                        <select name="transport_status" class="form-select form-select-sm">
                            <option value="">All</option>
                            <option value="assigned" {{ ($filters['transport_status'] ?? '') === 'assigned' ? 'selected' : '' }}>Assigned</option>
                            <option value="not_assigned" {{ ($filters['transport_status'] ?? '') === 'not_assigned' ? 'selected' : '' }}>Not Assigned</option>
                        </select>
                    </div>

                    {{-- Library --}}
                    <div class="mb-3">
                        <label class="form-label fs-8 fw-semibold">Library</label>
                        <select name="library_status" class="form-select form-select-sm">
                            <option value="">All</option>
                            <option value="has_issues" {{ ($filters['library_status'] ?? '') === 'has_issues' ? 'selected' : '' }}>Has Books Out</option>
                            <option value="overdue" {{ ($filters['library_status'] ?? '') === 'overdue' ? 'selected' : '' }}>Overdue</option>
                            <option value="clear" {{ ($filters['library_status'] ?? '') === 'clear' ? 'selected' : '' }}>Clear</option>
                        </select>
                    </div>

                    {{-- At Risk --}}
                    <div class="mb-3">
                        <label class="form-check form-check-inline">
                            <input type="checkbox" name="at_risk" value="1" class="form-check-input" {{ ($filters['at_risk'] ?? '') === '1' ? 'checked' : '' }}>
                            <span class="form-check-label fs-8">At-Risk Students Only</span>
                        </label>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary btn-sm"><i class="bi bi-search"></i> Search</button>
                        <a href="{{ route('search.index') }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-x-circle"></i> Clear Filters</a>
                    </div>
                </form>

                {{-- Save Filter --}}
                <hr>
                <form action="{{ route('search.save-filter') }}" method="POST" class="input-group input-group-sm">
                    @csrf
                    <input type="text" name="name" class="form-control" placeholder="Save as..." required>
                    <button class="btn btn-outline-success" type="submit"><i class="bi bi-bookmark-plus"></i></button>
                </form>
            </div>
        </div>

        {{-- Saved Filters --}}
        @if($savedFilters->count())
        <div class="sf-card mt-3">
            <div class="card-header"><h6 class="fw-bold mb-0 fs-8"><i class="bi bi-bookmark"></i> Saved Filters</h6></div>
            <div class="card-body p-2">
                @foreach($savedFilters as $sf)
                    <div class="d-flex justify-content-between align-items-center py-1 {{ !$loop->last ? 'border-bottom' : '' }}">
                        <a href="{{ route('search.index', $sf->filters) }}" class="text-decoration-none fs-8 fw-semibold">{{ $sf->name }}</a>
                        <form action="{{ route('search.destroy-filter', $sf) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this filter?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm text-danger p-0"><i class="bi bi-x"></i></button>
                        </form>
                    </div>
                @endforeach
            </div>
        </div>
        @endif
    </div>

    {{-- Results --}}
    <div class="col-lg-9">
        <div class="sf-card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h6 class="fw-bold mb-0">Results ({{ $students->total() }} students)</h6>
                <div class="d-flex gap-2">
                    <a href="{{ route('search.export', request()->query()) }}" class="btn btn-outline-success btn-sm"><i class="bi bi-filetype-csv"></i> Export CSV</a>
                </div>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table sf-table mb-0">
                        <thead><tr>
                            <th>#</th><th>Student ID</th><th>Name</th><th>Class</th><th>Section</th><th>Gender</th><th>Status</th><th>Phone</th><th>Actions</th>
                        </tr></thead>
                        <tbody>
                        @forelse($students as $s)
                            <tr>
                                <td>{{ $loop->iteration + ($students->currentPage()-1)*$students->perPage() }}</td>
                                <td><code>{{ $s->student_id }}</code></td>
                                <td><a href="{{ route('students.show', $s) }}" class="fw-semibold">{{ $s->name }}</a></td>
                                <td>{{ $s->schoolClass?->name ?? '-' }}</td>
                                <td>{{ $s->section?->name ?? '-' }}</td>
                                <td>{{ ucfirst($s->gender) }}</td>
                                <td><span class="badge text-bg-{{ $s->status_badge }}">{{ ucfirst($s->status) }}</span></td>
                                <td>{{ $s->phone ?? '-' }}</td>
                                <td><a href="{{ route('students.show', $s) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i></a></td>
                            </tr>
                        @empty
                            <tr><td colspan="9" class="text-center py-4 text-muted">No students match the current filters.</td></tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            @if($students->hasPages())
                <div class="card-footer">{{ $students->links() }}</div>
            @endif
        </div>
    </div>
</div>
@endsection
