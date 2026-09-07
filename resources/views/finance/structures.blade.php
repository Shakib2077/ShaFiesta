@extends('layouts.app')
@section('title', 'Fee Structures')

@section('content')
<div class="page-head">
    <div><h1 class="page-title">Fee Structures</h1><p class="page-sub">Define fee types and amounts</p></div>
    <div class="toolbar">
        <a href="{{ route('finance.assign') }}" class="btn btn-soft-primary"><i class="bi bi-link me-1"></i> Assign Fees</a>
        <a href="{{ route('finance.structures.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i> Add Structure</a>
    </div>
</div>

@if($structures->isEmpty())
    <div class="sf-card"><div class="card-body"><div class="empty-state"><i class="bi bi-cash-stack"></i><div class="es-title">No fee structures yet</div></div></div></div>
@else
    <div class="sf-card"><div class="card-body p-0"><div class="table-responsive"><table class="table sf-table mb-0">
        <thead><tr><th>Name</th><th>Type</th><th>Amount</th><th>Class</th><th>Year</th><th>Assigned</th><th>Paid</th><th>Status</th><th>Actions</th></tr></thead>
        <tbody>
        @foreach($structures as $s)
            <tr>
                <td class="fw-semibold">{{ $s->name }}</td>
                <td><span class="badge text-bg-primary">{{ FeeStructure::TYPES[$s->type] ?? $s->type }}</span></td>
                <td class="fw-bold">৳{{ number_format($s->amount, 2) }}</td>
                <td>{{ $s->schoolClass?->name ?? 'All' }}</td>
                <td>{{ $s->academicYear?->name ?? '—' }}</td>
                <td>{{ $s->assignments_count }}</td>
                <td><span class="text-success">{{ $s->paid_count }}</span></td>
                <td><span class="badge {{ $s->is_active ? 'text-bg-success' : 'text-bg-secondary' }}">{{ $s->is_active ? 'Active' : 'Inactive' }}</span></td>
                <td><div class="toolbar">
                    <a href="{{ route('finance.structures.edit', $s) }}" class="btn btn-sm btn-soft-primary"><i class="bi bi-pencil"></i></a>
                    <form method="POST" action="{{ route('finance.structures.destroy', $s) }}" class="d-inline" data-confirm="Delete?">@csrf @method('DELETE')<button class="btn btn-sm btn-soft-danger"><i class="bi bi-trash3"></i></button></form>
                </div></td>
            </tr>
        @endforeach
        </tbody>
    </table></div></div></div>
    {{ $structures->links() }}
@endif
@endsection
