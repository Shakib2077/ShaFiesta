@extends('layouts.app')

@section('title', 'Attendance History')
@section('content')

<div class="page-head">
    <div>
        <h1 class="page-title">Attendance History</h1>
        <div class="page-sub">Browse recorded attendance by date, class & status</div>
    </div>
    <div class="toolbar">
        <a href="{{ route('attendance.mark') }}" class="btn btn-light border"><i class="bi bi-check2-square me-1"></i>Mark Attendance</a>
        <a href="{{ route('attendance.analytics') }}" class="btn btn-soft-primary"><i class="bi bi-graph-up-arrow me-1"></i>Analytics</a>
    </div>
</div>

<div class="row g-3 mb-3">
    <div class="col-6 col-md-3"><div class="summary-pill"><span class="sp-ic stat-tile-6"><i class="bi bi-check-circle"></i></span><div><div class="sp-v">{{ $summary->present ?? 0 }}</div><div class="sp-l">Present</div></div></div></div>
    <div class="col-6 col-md-3"><div class="summary-pill"><span class="sp-ic stat-tile-5"><i class="bi bi-x-circle"></i></span><div><div class="sp-v">{{ $summary->absent ?? 0 }}</div><div class="sp-l">Absent</div></div></div></div>
    <div class="col-6 col-md-3"><div class="summary-pill"><span class="sp-ic stat-tile-4"><i class="bi bi-clock"></i></span><div><div class="sp-v">{{ $summary->late ?? 0 }}</div><div class="sp-l">Late</div></div></div></div>
    <div class="col-6 col-md-3"><div class="summary-pill"><span class="sp-ic stat-tile-1"><i class="bi bi-backpack"></i></span><div><div class="sp-v">{{ $summary->leave_count ?? 0 }}</div><div class="sp-l">Leave</div></div></div></div>
</div>

<div class="filter-bar">
    <form method="GET" class="row g-2 align-items-end">
        <div class="col-md-2"><label class="form-label">Date</label><input type="date" name="date" value="{{ request('date') }}" class="form-control"></div>
        <div class="col-md-2"><label class="form-label">Month</label><input type="month" name="month" value="{{ request('month') }}" class="form-control"></div>
        <div class="col-md-2"><x-select name="class_id" label="Class" :options="$classes->pluck('name','id')" value="{{ request('class_id') }}" placeholder="All classes" /></div>
        <div class="col-md-2"><x-select name="status" label="Status" :options="['present'=>'Present','absent'=>'Absent','late'=>'Late','leave'=>'Leave']" value="{{ request('status') }}" placeholder="All statuses" /></div>
        <div class="col-md-4 d-flex gap-2 align-items-end">
            <button class="btn btn-soft-primary px-3"><i class="bi bi-search me-1"></i>Filter</button>
            @if(request()->hasAny(['date','month','class_id','status']))<a href="{{ route('attendance.history') }}" class="btn btn-light px-3">Reset</a>@endif
        </div>
    </form>
</div>

<div class="sf-card">
    <div class="table-responsive">
        <table class="table sf-table">
            <thead><tr><th>Date</th><th>Student</th><th>Class & Section</th><th>Status</th><th>Remarks</th><th>Marked by</th></tr></thead>
            <tbody>
                @forelse($records as $record)
                    <tr>
                        <td class="text-nowrap">{{ school_date($record->date) }}</td>
                        <td>
                            <a href="{{ route('students.show', $record->student_id) }}" class="person-cell">
                                <x-person-avatar :model="$record->student" />
                                <span class="info"><span class="nm">{{ $record->student?->name }}</span><span class="sm">{{ $record->student?->student_id }}</span></span>
                            </a>
                        </td>
                        <td>{{ $record->schoolClass?->name }} <span class="text-soft">{{ $record->section?->name }}</span></td>
                        <td><span class="badge text-bg-{{ status_dot($record->status) }} px-3">{{ ucfirst($record->status) }}</span></td>
                        <td class="fs-8 text-soft">{{ $record->remarks ?: '—' }}</td>
                        <td class="text-soft fs-8">Admin</td>
                    </tr>
                @empty
                    <tr><td colspan="6"><div class="empty-state py-4"><i class="bi bi-clock-history"></i><div class="es-title">No attendance records found</div>Adjust the filters above.</div></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer py-2 px-3">{{ $records->links() }}</div>
</div>
@endsection
