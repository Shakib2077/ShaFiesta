@extends('layouts.app')

@section('title', 'Fee Collection')
@section('content')

<div class="page-head">
    <div>
        <h1 class="page-title">Fee Collection</h1>
        <div class="page-sub">Invoices, balances and payments</div>
    </div>
    <div class="toolbar">
        <a href="{{ route('finance.generate') }}" class="btn btn-light border"><i class="bi bi-collection me-1"></i>Generate Invoices</a>
        <a href="{{ route('finance.invoices.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>New Invoice</a>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-6 col-md-3"><div class="stat-card"><span class="stat-icon stat-tile-6"><i class="bi bi-wallet2"></i></span><div class="stat-label">Collected</div><div class="stat-value">{{ money($summary['collected']) }}</div><div class="stat-foot">All time</div></div></div>
    <div class="col-6 col-md-3"><div class="stat-card"><span class="stat-icon stat-tile-5"><i class="bi bi-hourglass-split"></i></span><div class="stat-label">Pending balance</div><div class="stat-value text-danger">{{ money($summary['pending']) }}</div><div class="stat-foot">Outstanding dues</div></div></div>
    <div class="col-6 col-md-3"><div class="stat-card"><span class="stat-icon stat-tile-4"><i class="bi bi-receipt"></i></span><div class="stat-label">Total billed</div><div class="stat-value">{{ money($summary['total']) }}</div><div class="stat-foot">{{ $summary['paid_count'] }} fully paid</div></div></div>
    <div class="col-6 col-md-3"><div class="stat-card"><span class="stat-icon stat-tile-1"><i class="bi bi-pie-chart"></i></span><div class="stat-label">Collection rate</div><div class="stat-value">{{ $summary['total'] > 0 ? round($summary['collected'] / $summary['total'] * 100) : 0 }}%</div><div class="stat-foot">Of billed amount</div></div></div>
</div>

<div class="filter-bar">
    <form method="GET" class="row g-2 align-items-end">
        <div class="col-md-3"><x-select name="status" label="Status" :options="['unpaid'=>'Unpaid','partial'=>'Partial','paid'=>'Paid']" value="{{ request('status') }}" placeholder="All statuses" /></div>
        <div class="col-md-3"><x-select name="class_id" label="Class" :options="$classes->pluck('name','id')" value="{{ request('class_id') }}" placeholder="All classes" /></div>
        <div class="col-md-4"><label class="form-label">Search</label><input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Invoice no. or student name"></div>
        <div class="col-md-2 d-flex gap-2"><button class="btn btn-soft-primary px-3"><i class="bi bi-search"></i></button>
            @if(request()->hasAny(['status','class_id','q']))<a href="{{ route('finance.invoices') }}" class="btn btn-light px-3">Reset</a>@endif
        </div>
    </form>
</div>

<div class="sf-card">
    <div class="table-responsive">
        <table class="table sf-table">
            <thead><tr><th>Invoice</th><th>Student</th><th>Fee title</th><th>Amount</th><th>Paid</th><th>Due</th><th>Due date</th><th>Status</th><th class="text-end">Actions</th></tr></thead>
            <tbody>
                @forelse($invoices as $invoice)
                    <tr>
                        <td><span class="badge text-bg-light border">{{ $invoice->invoice_no }}</span></td>
                        <td>
                            <a href="{{ route('students.show', $invoice->student_id) }}" class="person-cell">
                                <x-person-avatar :model="$invoice->student" />
                                <span class="info"><span class="nm">{{ $invoice->student?->name }}</span><span class="sm">{{ $invoice->student?->student_id }}</span></span>
                            </a>
                        </td>
                        <td class="fw-semibold text-dark">{{ $invoice->title }}</td>
                        <td>{{ money($invoice->amount) }}</td>
                        <td class="text-success fw-semibold">{{ money($invoice->paid_total ?? 0) }}</td>
                        <td class="{{ $invoice->due_amount > 0 ? 'text-danger fw-bold' : 'text-soft' }}">{{ money($invoice->due_amount) }}</td>
                        <td class="text-soft fs-8">
                            {{ school_date($invoice->due_date) }}
                            @if($invoice->due_amount > 0 && $invoice->due_date->isPast())<span class="badge text-bg-danger ms-1">Overdue</span>@endif
                        </td>
                        <td><span class="badge text-bg-{{ $invoice->status_badge }}">{{ ucfirst($invoice->status) }}</span></td>
                        <td class="text-end">
                            <div class="toolbar justify-content-end">
                                @if($invoice->due_amount > 0)
                                    <button class="btn btn-sm btn-soft-success" data-bs-toggle="modal" data-bs-target="#payModal{{ $invoice->id }}"><i class="bi bi-cash-coin me-1"></i>Collect</button>
                                @endif
                                <a href="{{ route('finance.invoices.print', $invoice) }}" target="_blank" class="btn btn-sm btn-soft-primary"><i class="bi bi-receipt"></i></a>
                                <a href="{{ route('finance.invoices.pdf', $invoice) }}" class="btn btn-sm btn-light border"><i class="bi bi-file-earmark-pdf text-danger"></i></a>
                                <form method="POST" action="{{ route('finance.invoices.destroy', $invoice) }}" data-confirm="Delete invoice {{ $invoice->invoice_no }}?">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-soft-danger"><i class="bi bi-trash3"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>

                    {{-- Payment modal --}}
                    <div class="modal fade" id="payModal{{ $invoice->id }}" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                            <form class="modal-content" method="POST" action="{{ route('finance.invoices.pay', $invoice) }}">
                                @csrf
                                <div class="modal-header py-2"><h6 class="modal-title fw-bold">Collect Payment</h6><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                                <div class="modal-body">
                                    <div class="alert alert-light border fs-7 py-2">{{ $invoice->invoice_no }} · {{ $invoice->title }}<br>
                                        <b>Balance due:</b> {{ money($invoice->due_amount) }}</div>
                                    <div class="row g-2">
                                        <div class="col-md-6"><label class="form-label">Amount</label><input type="number" name="amount" step="0.01" min="0.01" max="{{ $invoice->due_amount }}" class="form-control" value="{{ $invoice->due_amount }}" required></div>
                                        <div class="col-md-6"><label class="form-label">Method</label>
                                            <select name="method" class="form-select" required>
                                                @foreach(['cash'=>'Cash','bank'=>'Bank transfer','card'=>'Card','mobile'=>'Mobile banking','other'=>'Other'] as $k => $v)<option value="{{ $k }}">{{ $v }}</option>@endforeach
                                            </select></div>
                                        <div class="col-md-6"><label class="form-label">Paid on</label><input type="date" name="paid_on" class="form-control" value="{{ today()->format('Y-m-d') }}" required></div>
                                        <div class="col-md-6"><label class="form-label">Reference</label><input type="text" name="reference" class="form-control" placeholder="Tx / cheque no."></div>
                                    </div>
                                </div>
                                <div class="modal-footer py-2"><button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button><button type="submit" class="btn btn-success">Record Payment</button></div>
                            </form>
                        </div>
                    </div>
                @empty
                    <tr><td colspan="9"><div class="empty-state py-4"><i class="bi bi-receipt"></i><div class="es-title">No invoices found</div>Generate invoices for a class or issue a new one.</div></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer py-2 px-3">{{ $invoices->links() }}</div>
</div>
@endsection
