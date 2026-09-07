@extends('layouts.app')
@section('title', 'Fee Invoices')
@section('content')
<div class="page-head">
    <div><h1 class="page-title">Fee Invoices</h1></div>
    <a href="{{ route('finance.overdues') }}" class="btn btn-soft-danger"><i class="bi bi-exclamation-triangle me-1"></i> Overdue</a>
</div>
<div class="filter-bar"><form method="GET" class="d-flex align-items-end gap-2 flex-wrap">
    <div><label class="form-label fs-8 mb-1">Status</label><select name="status" class="form-select form-select-sm"><option value="all">All</option><option value="pending" {{ request('status')=='pending'?'selected':'' }}>Pending</option><option value="partial" {{ request('status')=='partial'?'selected':'' }}>Partial</option><option value="paid" {{ request('status')=='paid'?'selected':'' }}>Paid</option><option value="overdue" {{ request('status')=='overdue'?'selected':'' }}>Overdue</option></select></div>
    <button class="btn btn-sm btn-primary">Filter</button>
</form></div>
<div class="sf-card"><div class="card-body p-0"><div class="table-responsive"><table class="table sf-table mb-0">
    <thead><tr><th>Invoice</th><th>Student</th><th>Fee Type</th><th>Amount</th><th>Discount</th><th>Paid</th><th>Due</th><th>Status</th><th>Actions</th></tr></thead>
    <tbody>
    @forelse($assignments as $a)
        <tr>
            <td class="fw-semibold">INV-{{ str_pad($a->id, 5, '0', STR_PAD_LEFT) }}</td>
            <td>{{ $a->student?->name ?? '—' }}</td>
            <td><span class="badge text-bg-light">{{ $a->feeStructure?->name }}</span></td>
            <td>৳{{ number_format($a->amount, 2) }}</td>
            <td>৳{{ number_format($a->discount, 2) }}</td>
            <td class="text-success fw-bold">৳{{ number_format($a->paid, 2) }}</td>
            <td class="text-danger">৳{{ number_format($a->due, 2) }}</td>
            <td><span class="badge text-bg-{{ $a->status_badge }}">{{ ucfirst($a->status) }}</span></td>
            <td><div class="toolbar">
                @if($a->status !== 'paid')
                <form method="POST" action="{{ route('finance.invoices.pay', $a) }}" class="d-inline" onsubmit="return prompt('Enter payment amount:')!==null" style="display:inline">
                    @csrf <input type="hidden" name="amount" id="payAmt{{ $a->id }}">
                    <input type="hidden" name="payment_method" value="cash">
                </form>
                <button class="btn btn-sm btn-soft-success" onclick="var a=prompt('Payment amount (৳):');if(a){var f=document.querySelector('form[action*={{ $a->id }}/pay]');f.querySelector('[name=amount]').value=a;f.submit();}"><i class="bi bi-cash"></i></button>
                @endif
                <a href="{{ route('finance.invoices.pdf', $a) }}" class="btn btn-sm btn-soft-info" target="_blank"><i class="bi bi-file-pdf"></i></a>
            </div></td>
        </tr>
    @empty <tr><td colspan="9" class="text-center text-soft py-4">No invoices found</td></tr>
    @endforelse
    </tbody></table></div></div></div>
{{ $assignments->links() }}
@endsection
