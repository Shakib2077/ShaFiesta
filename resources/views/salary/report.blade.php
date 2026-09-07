@extends('layouts.app')
@section('title', 'Salary Report — '.$month)
@section('content')
<div class="page-head"><div><h1 class="page-title">Salary Report — {{ $month }}</h1></div><a href="{{ route('salaries.index') }}" class="btn btn-soft-primary"><i class="bi bi-arrow-left me-1"></i> Back</a></div>
<div class="row g-3 mb-4">
    <div class="col-sm-3"><div class="stat-card"><div class="stat-label">Total Basic</div><div class="stat-value">৳{{ number_format($totalBasic) }}</div></div></div>
    <div class="col-sm-3"><div class="stat-card"><div class="stat-label">Total Allowance</div><div class="stat-value">৳{{ number_format($totalAllowance) }}</div></div></div>
    <div class="col-sm-3"><div class="stat-card"><div class="stat-label">Total Deduction</div><div class="stat-value text-danger">৳{{ number_format($totalDeduction) }}</div></div></div>
    <div class="col-sm-3"><div class="stat-card"><div class="stat-label">Total Net</div><div class="stat-value text-primary">৳{{ number_format($totalNet) }}</div></div></div>
</div>
<div class="sf-card"><div class="card-body p-0"><div class="table-responsive"><table class="table sf-table mb-0">
    <thead><tr><th>Employee</th><th>Type</th><th>Basic</th><th>Allowance</th><th>Bonus</th><th>Deduction</th><th>Advance</th><th>Net</th><th>Status</th></tr></thead>
    <tbody>@foreach($salaries as $s)<tr><td class="fw-semibold">{{ $s->employee_name }}</td><td>{{ ucfirst($s->employee_type) }}</td><td>৳{{ number_format($s->basic_salary) }}</td><td>৳{{ number_format($s->allowance) }}</td><td>৳{{ number_format($s->bonus) }}</td><td class="text-danger">৳{{ number_format($s->deduction) }}</td><td>৳{{ number_format($s->advance) }}</td><td class="fw-bold">৳{{ number_format($s->net_salary) }}</td><td><span class="badge text-bg-{{ $s->status_badge }}">{{ ucfirst($s->status) }}</span></td></tr>@endforeach
    </tbody></table></div></div></div>
@endsection
