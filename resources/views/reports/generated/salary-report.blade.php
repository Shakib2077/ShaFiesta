@extends('layouts.app')
@section('title', $title)
@section('content')
<div class="page-head"><div><h1 class="page-title">{{ $title }}</h1><p class="page-sub">{{ $salaries->count() }} records · Total: ৳{{ number_format($salaries->sum('net_salary')) }}</p></div><div class="toolbar"><a href="{{ route('reports.center') }}" class="btn btn-soft-primary"><i class="bi bi-arrow-left me-1"></i> Back</a><button onclick="window.print()" class="btn btn-soft-info"><i class="bi bi-printer me-1"></i> Print</button></div></div>
<div class="sf-card"><div class="card-body p-0"><div class="table-responsive"><table class="table sf-table mb-0">
    <thead><tr><th>Employee</th><th>Type</th><th>Month</th><th>Basic</th><th>Net</th><th>Status</th></tr></thead>
    <tbody>@foreach($salaries as $s)
        <tr><td class="fw-semibold">{{ $s->employee_name }}</td><td>{{ ucfirst($s->employee_type) }}</td><td>{{ $s->month }}</td><td>৳{{ number_format($s->basic_salary) }}</td><td class="fw-bold">৳{{ number_format($s->net_salary) }}</td><td><span class="badge text-bg-{{ $s->status_badge }}">{{ ucfirst($s->status) }}</span></td></tr>
    @endforeach</tbody></table></div></div></div>
@endsection
