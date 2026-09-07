@extends('layouts.app')
@section('title', 'Salary Management')
@section('content')
<div class="page-head"><div><h1 class="page-title">Salary Management</h1></div><div class="toolbar"><a href="{{ route('salaries.report') }}" class="btn btn-soft-info"><i class="bi bi-file-bar-graph me-1"></i> Report</a><a href="{{ route('salaries.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i> Add Salary</a></div></div>
<div class="filter-bar"><form method="GET" class="d-flex align-items-end gap-2 flex-wrap">
    <div><label class="form-label fs-8 mb-1">Month</label><select name="month" class="form-select form-select-sm"><option value="">All</option>@foreach($months as $m)<option value="{{ $m }}" {{ request('month')==$m?'selected':'' }}>{{ $m }}</option>@endforeach</select></div>
    <div><label class="form-label fs-8 mb-1">Status</label><select name="status" class="form-select form-select-sm"><option value="">All</option><option value="paid" {{ request('status')=='paid'?'selected':'' }}>Paid</option><option value="pending" {{ request('status')=='pending'?'selected':'' }}>Pending</option></select></div>
    <button class="btn btn-sm btn-primary">Filter</button>
</form></div>
<div class="sf-card"><div class="card-body p-0"><div class="table-responsive"><table class="table sf-table mb-0">
    <thead><tr><th>Employee</th><th>Type</th><th>Month</th><th>Basic</th><th>Allowance</th><th>Deduction</th><th>Net</th><th>Status</th><th>Actions</th></tr></thead>
    <tbody>@forelse($salaries as $s)
        <tr>
            <td class="fw-semibold">{{ $s->employee_name }}</td>
            <td><span class="badge text-bg-light">{{ ucfirst($s->employee_type) }}</span></td>
            <td>{{ $s->month }}</td>
            <td>৳{{ number_format($s->basic_salary, 2) }}</td>
            <td>৳{{ number_format($s->allowance, 2) }}</td>
            <td class="text-danger">৳{{ number_format($s->deduction, 2) }}</td>
            <td class="fw-bold">৳{{ number_format($s->net_salary, 2) }}</td>
            <td><span class="badge text-bg-{{ $s->status_badge }}">{{ ucfirst($s->status) }}</span></td>
            <td><div class="toolbar">
                <a href="{{ route('salaries.slip', $s) }}" class="btn btn-sm btn-soft-info" target="_blank"><i class="bi bi-file-pdf"></i></a>
                <a href="{{ route('salaries.edit', $s) }}" class="btn btn-sm btn-soft-primary"><i class="bi bi-pencil"></i></a>
                <form method="POST" action="{{ route('salaries.destroy', $s) }}" class="d-inline" data-confirm="Delete?">@csrf @method('DELETE')<button class="btn btn-sm btn-soft-danger"><i class="bi bi-trash3"></i></button></form>
            </div></td>
        </tr>
    @empty <tr><td colspan="9" class="text-center text-soft py-4">No salary records</td></tr>@endforelse
    </tbody></table></div></div></div>{{ $salaries->links() }}
@endsection
