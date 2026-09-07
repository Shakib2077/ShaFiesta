@extends('layouts.app')
@section('title', $title)
@section('content')
<div class="page-head"><div><h1 class="page-title">{{ $title }}</h1><p class="page-sub">{{ $issues->count() }} records</p></div><div class="toolbar"><a href="{{ route('reports.center') }}" class="btn btn-soft-primary"><i class="bi bi-arrow-left me-1"></i> Back</a><button onclick="window.print()" class="btn btn-soft-info"><i class="bi bi-printer me-1"></i> Print</button></div></div>
<div class="sf-card"><div class="card-body p-0"><div class="table-responsive"><table class="table sf-table mb-0">
    <thead><tr><th>Book</th><th>Student</th><th>Issue Date</th><th>Due Date</th><th>Return Date</th><th>Status</th></tr></thead>
    <tbody>@foreach($issues as $i)
        <tr><td>{{ $i->book?->title }}</td><td>{{ $i->student?->name }}</td><td>{{ $i->issue_date?->format('d M Y') }}</td><td>{{ $i->due_date?->format('d M Y') }}</td><td>{{ $i->return_date?->format('d M Y') ?? '—' }}</td><td><span class="badge {{ $i->return_date ? 'text-bg-success' : ($i->due_date && $i->due_date->isPast() ? 'text-bg-danger' : 'text-bg-warning') }}">{{ $i->return_date ? 'Returned' : ($i->due_date && $i->due_date->isPast() ? 'Overdue' : 'Issued') }}</span></td></tr>
    @endforeach</tbody></table></div></div></div>
@endsection
