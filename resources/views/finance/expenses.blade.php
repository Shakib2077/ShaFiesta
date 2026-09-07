@extends('layouts.app')
@section('title', 'Expenses')
@section('content')
<div class="page-head"><div><h1 class="page-title">Expenses</h1></div><a href="{{ route('expenses.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i> Add Expense</a></div>
<div class="filter-bar"><form method="GET" class="d-flex align-items-end gap-2 flex-wrap">
    <div><label class="form-label fs-8 mb-1">Category</label><select name="category" class="form-select form-select-sm"><option value="">All</option>@foreach($categories as $k=>$v)<option value="{{ $k }}" {{ request('category')==$k?'selected':'' }}>{{ $v }}</option>@endforeach</select></div>
    <div><label class="form-label fs-8 mb-1">From</label><input type="date" name="from" class="form-control form-control-sm" value="{{ request('from') }}"></div>
    <div><label class="form-label fs-8 mb-1">To</label><input type="date" name="to" class="form-control form-control-sm" value="{{ request('to') }}"></div>
    <button class="btn btn-sm btn-primary">Filter</button>
</form></div>
<div class="sf-card"><div class="card-body p-0"><div class="table-responsive"><table class="table sf-table mb-0">
    <thead><tr><th>Date</th><th>Category</th><th>Title</th><th>Amount</th><th>Actions</th></tr></thead>
    <tbody>@forelse($expenses as $e)
        <tr><td>{{ $e->date->format('d M Y') }}</td><td><span class="badge text-bg-light">{{ Expense::CATEGORIES[$e->category] }}</span></td><td>{{ $e->title }}</td><td class="fw-bold">৳{{ number_format($e->amount, 2) }}</td>
        <td><div class="toolbar"><a href="{{ route('expenses.edit', $e) }}" class="btn btn-sm btn-soft-primary"><i class="bi bi-pencil"></i></a><form method="POST" action="{{ route('expenses.destroy', $e) }}" class="d-inline" data-confirm="Delete?">@csrf @method('DELETE')<button class="btn btn-sm btn-soft-danger"><i class="bi bi-trash3"></i></button></form></div></td></tr>
    @empty <tr><td colspan="5" class="text-center text-soft py-4">No expenses</td></tr>@endforelse
    </tbody></table></div></div></div>{{ $expenses->links() }}
@endsection
