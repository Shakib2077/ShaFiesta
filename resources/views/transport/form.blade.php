@php $isEdit = isset($bus); @endphp
@extends('layouts.app')
@section('title', $isEdit ? 'Edit Bus' : 'Add Bus')
@section('content')
<div class="page-head"><div><h1 class="page-title">{{ $isEdit ? 'Edit' : 'Add' }} Bus</h1></div><a href="{{ route('transport.index') }}" class="btn btn-soft-primary"><i class="bi bi-arrow-left me-1"></i> Back</a></div>
<div class="sf-card" style="max-width:650px"><div class="card-body">
    <form method="POST" action="{{ $isEdit ? route('transport.update', $bus) : route('transport.store') }}">
        @csrf @if($isEdit) @method('PUT') @endif
        <div class="row g-3">
            <div class="col-md-6"><label class="form-label required">Bus Number</label><input name="bus_number" class="form-control" value="{{ old('bus_number', $bus->bus_number ?? '') }}" required></div>
            <div class="col-md-6"><label class="form-label required">Monthly Fee (৳)</label><input type="number" name="monthly_fee" class="form-control" value="{{ old('monthly_fee', $bus->monthly_fee ?? 0) }}" step="0.01" required></div>
            <div class="col-md-6"><label class="form-label required">Driver Name</label><input name="driver_name" class="form-control" value="{{ old('driver_name', $bus->driver_name ?? '') }}" required></div>
            <div class="col-md-6"><label class="form-label">Driver Phone</label><input name="driver_phone" class="form-control" value="{{ old('driver_phone', $bus->driver_phone ?? '') }}"></div>
            <div class="col-12"><label class="form-label required">Route</label><input name="route" class="form-control" value="{{ old('route', $bus->route ?? '') }}" required></div>
            <div class="col-12"><label class="form-label">Pickup Points</label><textarea name="pickup_points" class="form-control" rows="2" placeholder="One per line">{{ old('pickup_points', $bus->pickup_points ?? '') }}</textarea></div>
        </div>
        <div class="d-flex gap-2 mt-4"><button class="btn btn-primary"><i class="bi bi-check-lg me-1"></i> {{ $isEdit ? 'Update' : 'Save' }}</button><a href="{{ route('transport.index') }}" class="btn btn-light">Cancel</a></div>
    </form>
</div></div>
@endsection
