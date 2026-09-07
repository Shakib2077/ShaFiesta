@extends('layouts.app')
@section('title', $title)
@section('content')
<div class="page-head"><div><h1 class="page-title">{{ $title }}</h1><p class="page-sub">{{ $assignments->count() }} records · Total: ৳{{ number_format($assignments->sum('amount')) }}</p></div><div class="toolbar"><a href="{{ route('reports.center') }}" class="btn btn-soft-primary"><i class="bi bi-arrow-left me-1"></i> Back</a><button onclick="window.print()" class="btn btn-soft-info"><i class="bi bi-printer me-1"></i> Print</button></div></div>
<div class="row g-3 mb-3">
    <div class="col-sm-3"><div class="stat-card"><div class="stat-label">Total Billed</div><div class="stat-value">৳{{ number_format($assignments->sum('amount')) }}</div></div></div>
    <div class="col-sm-3"><div class="stat-card"><div class="stat-label">Total Paid</div><div class="stat-value text-success">৳{{ number_format($assignments->sum('paid')) }}</div></div></div>
    <div class="col-sm-3"><div class="stat-card"><div class="stat-label">Total Due</div><div class="stat-value text-danger">৳{{ number_format($assignments->sum(fn($a)=>$a->amount-$a->discount-$a->paid)) }}</div></div></div>
    <div class="col-sm-3"><div class="stat-card"><div class="stat-label">Collection Rate</div><div class="stat-value">{{ $assignments->sum('amount') > 0 ? round($assignments->sum('paid')/$assignments->sum('amount')*100,1) : 0 }}%</div></div></div>
</div>
<div class="sf-card"><div class="card-body p-0"><div class="table-responsive"><table class="table sf-table mb-0">
    <thead><tr><th>Student</th><th>Fee Type</th><th>Amount</th><th>Discount</th><th>Paid</th><th>Due</th><th>Status</th></tr></thead>
    <tbody>@foreach($assignments as $a)<tr><td>{{ $a->student?->name }}</td><td>{{ $a->feeStructure?->name }}</td><td>৳{{ number_format($a->amount) }}</td><td>৳{{ number_format($a->discount) }}</td><td class="text-success">৳{{ number_format($a->paid) }}</td><td class="text-danger">৳{{ number_format($a->amount-$a->discount-$a->paid) }}</td><td><span class="badge text-bg-{{ match($a->status){'paid'=>'success','partial'=>'warning','overdue'=>'danger',default=>'info'} }}">{{ ucfirst($a->status) }}</span></td></tr>@endforeach
    </tbody></table></div></div></div>
@endsection
