@extends('layouts.app')

@section('title', 'Staff')
@section('content')

<div class="page-head">
    <div>
        <h1 class="page-title">Non-Teaching Staff</h1>
        <div class="page-sub">Manage administrative and support staff records</div>
    </div>
    <a href="{{ route('staff.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Add Staff Member</a>
</div>

<div class="filter-bar">
    <form method="GET" class="row g-2 align-items-end">
        <div class="col-md-5 col-lg-4">
            <label class="form-label">Search</label>
            <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Name, staff ID, designation…">
        </div>
        <div class="col-md-4 col-lg-3">
            <x-select name="status" label="Status" :options="['active' => 'Active', 'inactive' => 'Inactive']" value="{{ request('status') }}" placeholder="All statuses" />
        </div>
        <div class="col-md-3 col-lg-3 d-flex gap-2">
            <button class="btn btn-soft-primary px-3"><i class="bi bi-search me-1"></i>Filter</button>
            @if(request()->hasAny(['q','status']))<a href="{{ route('staff.index') }}" class="btn btn-light px-3">Reset</a>@endif
        </div>
    </form>
</div>

<div class="sf-card">
    <div class="table-responsive">
        <table class="table sf-table">
            <thead><tr>
                <th>Member</th><th>Staff ID</th><th>Designation</th><th>Phone</th><th>Joining date</th><th>Status</th><th class="text-end">Actions</th>
            </tr></thead>
            <tbody>
                @forelse($staff as $member)
                    <tr>
                        <td>
                            <a href="{{ route('staff.show', $member) }}" class="person-cell">
                                <x-person-avatar :model="$member" />
                                <span class="info"><span class="nm">{{ $member->name }}</span><span class="sm">{{ $member->email ?: '—' }}</span></span>
                            </a>
                        </td>
                        <td><span class="badge text-bg-light border">{{ $member->staff_id }}</span></td>
                        <td>{{ $member->designation }}</td>
                        <td>{{ $member->phone ?: '—' }}</td>
                        <td>{{ school_date($member->joining_date) }}</td>
                        <td><span class="badge text-bg-{{ $member->status_badge }}">{{ ucfirst($member->status) }}</span></td>
                        <td class="text-end">
                            <div class="toolbar justify-content-end">
                                <a href="{{ route('staff.show', $member) }}" class="btn btn-sm btn-soft-primary"><i class="bi bi-eye"></i></a>
                                <a href="{{ route('staff.edit', $member) }}" class="btn btn-sm btn-light border"><i class="bi bi-pencil"></i></a>
                                <form method="POST" action="{{ route('staff.destroy', $member) }}" data-confirm="Delete {{ $member->name }}'s record?">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-soft-danger"><i class="bi bi-trash3"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7"><div class="empty-state"><i class="bi bi-person-gear"></i><div class="es-title">No staff members found</div>Add non-teaching staff to the directory.</div></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer py-2 px-3">{{ $staff->links() }}</div>
</div>
@endsection
