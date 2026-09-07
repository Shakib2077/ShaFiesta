@extends('layouts.app')
@section('title', 'Transport Management')
@section('content')
<div class="page-head"><div><h1 class="page-title">Transport Management</h1></div><a href="{{ route('transport.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i> Add Bus</a></div>
@if($buses->isEmpty())
    <div class="sf-card"><div class="card-body"><div class="empty-state"><i class="bi bi-bus-front"></i><div class="es-title">No buses added yet</div></div></div></div>
@else
    <div class="row g-3">@foreach($buses as $b)
        <div class="col-md-4"><div class="sf-card h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between mb-2"><h6 class="fw-bold mb-0"><i class="bi bi-bus-front me-1 text-primary"></i> {{ $b->bus_number }}</h6><span class="badge {{ $b->is_active ? 'text-bg-success' : 'text-bg-secondary' }}">{{ $b->is_active ? 'Active' : 'Inactive' }}</span></div>
                <p class="fs-8 text-soft mb-1"><i class="bi bi-person me-1"></i>Driver: {{ $b->driver_name }} {{ $b->driver_phone ? '('.$b->driver_phone.')' : '' }}</p>
                <p class="fs-8 text-soft mb-1"><i class="bi bi-geo-alt me-1"></i>Route: {{ $b->route }}</p>
                <p class="fs-8 text-soft mb-2"><i class="bi bi-cash me-1"></i>Fee: ৳{{ number_format($b->monthly_fee) }}/month · {{ $b->students_count }} students</p>
                <div class="toolbar"><a href="{{ route('transport.edit', $b) }}" class="btn btn-sm btn-soft-primary"><i class="bi bi-pencil"></i></a><a href="{{ route('transport.assign', $b) }}" class="btn btn-sm btn-soft-success"><i class="bi bi-person-plus"></i> Assign</a><form method="POST" action="{{ route('transport.destroy', $b) }}" class="d-inline" data-confirm="Delete bus?">@csrf @method('DELETE')<button class="btn btn-sm btn-soft-danger"><i class="bi bi-trash3"></i></button></form></div>
            </div>
        </div></div>
    @endforeach</div>
@endif
@endsection
