@extends('layouts.app')
@section('title', $title)
@section('content')
<div class="page-head"><div><h1 class="page-title">{{ $title }}</h1><p class="page-sub">{{ $promotions->count() }} promotions</p></div><div class="toolbar"><a href="{{ route('reports.center') }}" class="btn btn-soft-primary"><i class="bi bi-arrow-left me-1"></i> Back</a><button onclick="window.print()" class="btn btn-soft-info"><i class="bi bi-printer me-1"></i> Print</button></div></div>
<div class="sf-card"><div class="card-body p-0"><div class="table-responsive"><table class="table sf-table mb-0">
    <thead><tr><th>Student</th><th>From Class</th><th>To Class</th><th>Promoted On</th></tr></thead>
    <tbody>@foreach($promotions as $p)
        <tr><td class="fw-semibold">{{ $p->student?->name }}</td><td>{{ $p->fromClass?->name }} ({{ $p->fromSection?->name }})</td><td>{{ $p->toClass?->name }} ({{ $p->toSection?->name }})</td><td>{{ $p->created_at?->format('d M Y') }}</td></tr>
    @endforeach</tbody></table></div></div></div>
@endsection
