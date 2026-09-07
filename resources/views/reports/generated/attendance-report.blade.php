@extends('layouts.app')
@section('title', $title)
@section('content')
<div class="page-head"><div><h1 class="page-title">{{ $title }}</h1><p class="page-sub">{{ $summary->count() }} students</p></div><div class="toolbar"><a href="{{ route('reports.center') }}" class="btn btn-soft-primary"><i class="bi bi-arrow-left me-1"></i> Back</a><button onclick="window.print()" class="btn btn-soft-info"><i class="bi bi-printer me-1"></i> Print</button></div></div>
<div class="sf-card"><div class="card-body p-0"><div class="table-responsive"><table class="table sf-table mb-0">
    <thead><tr><th>#</th><th>Student</th><th>Class</th><th>Present</th><th>Absent</th><th>Late</th><th>Total</th><th>Rate</th></tr></thead>
    <tbody>@foreach($summary as $row)
        @php $rate = $row['total']>0 ? round($row['present']/$row['total']*100,1) : 0; @endphp
        <tr><td>{{ $loop->iteration }}</td><td class="fw-semibold">{{ $row['student']?->name }}</td><td>{{ $row['student']?->full_class_name }}</td><td class="text-success">{{ $row['present'] }}</td><td class="text-danger">{{ $row['absent'] }}</td><td class="text-warning">{{ $row['late'] }}</td><td>{{ $row['total'] }}</td><td><span class="badge {{ $rate>=75?'text-bg-success':'text-bg-danger' }}">{{ $rate }}%</span></td></tr>
    @endforeach</tbody></table></div></div></div>
@endsection
