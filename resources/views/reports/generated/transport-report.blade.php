@extends('layouts.app')
@section('title', $title)
@section('content')
<div class="page-head"><div><h1 class="page-title">{{ $title }}</h1></div><div class="toolbar"><a href="{{ route('reports.center') }}" class="btn btn-soft-primary"><i class="bi bi-arrow-left me-1"></i> Back</a><button onclick="window.print()" class="btn btn-soft-info"><i class="bi bi-printer me-1"></i> Print</button></div></div>
<div class="sf-card"><div class="card-body p-0"><div class="table-responsive"><table class="table sf-table mb-0">
    <thead><tr><th>Bus No</th><th>Driver</th><th>Route</th><th>Fee</th><th>Students</th></tr></thead>
    <tbody>@foreach($buses as $b)
        <tr><td class="fw-semibold">{{ $b->bus_number }}</td><td>{{ $b->driver_name }}</td><td>{{ $b->route }}</td><td>৳{{ number_format($b->monthly_fee) }}</td><td>{{ $b->students_count }}</td></tr>
    @endforeach</tbody></table></div></div></div>
@endsection
