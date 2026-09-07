@extends('layouts.app')
@section('title', $title)
@section('content')
<div class="page-head"><div><h1 class="page-title">{{ $title }}</h1><p class="page-sub">{{ $expenses->count() }} expenses · Total: ৳{{ number_format($expenses->sum('amount')) }}</p></div><div class="toolbar"><a href="{{ route('reports.center') }}" class="btn btn-soft-primary"><i class="bi bi-arrow-left me-1"></i> Back</a><button onclick="window.print()" class="btn btn-soft-info"><i class="bi bi-printer me-1"></i> Print</button></div></div>
<div class="sf-card"><div class="card-body p-0"><div class="table-responsive"><table class="table sf-table mb-0">
    <thead><tr><th>Date</th><th>Category</th><th>Title</th><th>Amount</th></tr></thead>
    <tbody>@foreach($expenses as $e)
        <tr><td>{{ $e->date->format('d M Y') }}</td><td><span class="badge text-bg-light">{{ \App\Models\Expense::CATEGORIES[$e->category] ?? $e->category }}</span></td><td>{{ $e->title }}</td><td class="fw-bold">৳{{ number_format($e->amount, 2) }}</td></tr>
    @endforeach</tbody></table></div></div></div>
@endsection
