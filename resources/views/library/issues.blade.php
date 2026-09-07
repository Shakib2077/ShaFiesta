@extends('layouts.app')

@section('title', 'Book Issues')
@section('content')

<div class="page-head">
    <div>
        <h1 class="page-title">Issue & Returns</h1>
        <div class="page-sub">Lend books to students and record returns</div>
    </div>
    <a href="{{ route('library.index') }}" class="btn btn-light border"><i class="bi bi-arrow-left me-1"></i>Catalog</a>
</div>

<div class="sf-card mb-4">
    <div class="card-header"><i class="bi bi-arrow-right-left me-2 text-primary"></i>Issue a book</div>
    <div class="card-body">
        @if($books->isEmpty())
            <div class="alert alert-warning py-2 fs-8 mb-0"><i class="bi bi-exclamation-triangle me-1"></i>No books are currently available to lend.</div>
        @else
            <form method="POST" action="{{ route('library.issue') }}" class="row g-3 align-items-end">
                @csrf
                <div class="col-md-5">
                    <label class="form-label required">Book (available copies)</label>
                    <select name="book_id" class="form-select" required>
                        <option value="">Select book…</option>
                        @foreach($books as $b)<option value="{{ $b->id }}">{{ $b->title }} ({{ $b->available }} left)</option>@endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label required">Student</label>
                    <select name="student_id" class="form-select" required>
                        <option value="">Select student…</option>
                        @foreach($students as $s)<option value="{{ $s->id }}">{{ $s->name }} · {{ $s->student_id }}</option>@endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label required">Due back by</label>
                    <input type="date" name="due_date" class="form-control" value="{{ today()->addDays(14)->format('Y-m-d') }}" required>
                </div>
                <div class="col-12"><button class="btn btn-primary px-4"><i class="bi bi-arrow-right-left me-1"></i>Issue Book</button></div>
            </form>
        @endif
    </div>
</div>

<div class="filter-bar">
    <form method="GET" class="row g-2 align-items-end">
        <div class="col-md-3">
            <x-select name="scope" label="Show" :options="['active' => 'Issued out', 'overdue' => 'Overdue only', 'all' => 'All records']" value="{{ request('scope') ?: 'active' }}" />
        </div>
        <div class="col-md-5"><label class="form-label">Search</label><input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Book title or student name"></div>
        <div class="col-md-4 d-flex gap-2"><button class="btn btn-soft-primary px-3"><i class="bi bi-search me-1"></i>Filter</button>
            @if(request()->hasAny(['scope','q']))<a href="{{ route('library.issues') }}" class="btn btn-light px-3">Reset</a>@endif
        </div>
    </form>
</div>

<div class="sf-card">
    <div class="table-responsive">
        <table class="table sf-table">
            <thead><tr><th>Book</th><th>Borrower</th><th>Issued</th><th>Due date</th><th>Status</th><th>Returned</th><th class="text-end">Action</th></tr></thead>
            <tbody>
                @forelse($issues as $issue)
                    <tr class="{{ $issue->isOverdue() ? 'table-danger-subtle' : '' }}">
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <span class="stat-tile-3 stat-icon" style="width:32px;height:32px;font-size:.9rem;margin:0"><i class="bi bi-book-half"></i></span>
                                <span class="fw-semibold text-dark">{{ $issue->book?->title }}</span>
                            </div>
                        </td>
                        <td>
                            <a href="{{ route('students.show', $issue->student_id) }}" class="person-cell" style="min-width:0">
                                <x-person-avatar :model="$issue->student" />
                                <span class="info"><span class="nm">{{ $issue->student?->name }}</span><span class="sm">{{ $issue->student?->student_id }}</span></span>
                            </a>
                        </td>
                        <td class="text-soft fs-8">{{ school_date($issue->issue_date) }}</td>
                        <td class="{{ $issue->isOverdue() ? 'text-danger fw-bold' : '' }}">{{ school_date($issue->due_date) }}</td>
                        <td>
                            @if($issue->return_date)
                                <span class="badge text-bg-success">Returned</span>
                            @elseif($issue->isOverdue())
                                <span class="badge text-bg-danger">Overdue · {{ $issue->due_date->diffInDays(today()) }} day(s)</span>
                            @else
                                <span class="badge text-bg-primary">Issued</span>
                            @endif
                        </td>
                        <td class="text-soft fs-8">{{ $issue->return_date ? school_date($issue->return_date) : '—' }}</td>
                        <td class="text-end">
                            @unless($issue->return_date)
                                <form method="POST" action="{{ route('library.return', $issue) }}" data-confirm="Confirm '{{ $issue->book?->title }}' has been returned?">
                                    @csrf
                                    <button class="btn btn-sm btn-soft-success"><i class="bi bi-check2-circle me-1"></i>Return</button>
                                </form>
                            @endunless
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7"><div class="empty-state py-4"><i class="bi bi-arrow-right-left"></i><div class="es-title">No book issues found</div>Issue a book above to get started.</div></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer py-2 px-3">{{ $issues->links() }}</div>
</div>
@endsection
