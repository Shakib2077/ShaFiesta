@extends('layouts.app')
@section('title', 'Staff ID Card — ' . $staff->name)
@section('content')
<div class="page-head d-flex justify-content-between align-items-center">
    <div><h1 class="page-title">Staff ID Card</h1><p class="page-sub">{{ $staff->name }}</p></div>
    <div class="d-flex gap-2">
        <a href="{{ route('documents.staff-id-card.pdf', $staff) }}" class="btn btn-primary btn-sm"><i class="bi bi-download"></i> Download PDF</a>
        <button onclick="window.print()" class="btn btn-outline-secondary btn-sm"><i class="bi bi-printer"></i> Print</button>
    </div>
</div>
<div class="sf-card p-4">
@php $info = school_info(); $logo = school_logo_url(); @endphp
<div class="id-card-wrapper d-flex justify-content-center">
    <div class="id-card" style="width:340px;min-height:210px;border:2px solid #8b5cf6;border-radius:12px;overflow:hidden;background:#fff;font-family:'Segoe UI',sans-serif;">
        <div class="text-center py-2" style="background:#8b5cf6;color:#fff">
            <div class="d-flex align-items-center justify-content-center gap-2">
                @if($logo)<img src="{{ $logo }}" style="height:36px;width:36px;object-fit:contain;border-radius:50%;background:#fff;padding:2px">@endif
                <div><div class="fw-bold" style="font-size:.95rem;line-height:1.1">{{ $info['school_name'] ?? 'SHAFIESTA' }}</div><div style="font-size:.65rem;opacity:.85">STAFF</div></div>
            </div>
        </div>
        <div class="d-flex p-3 gap-3">
            <div class="text-center">
                @if($staff->photo)<img src="{{ asset('storage/'.$staff->photo) }}" style="width:72px;height:80px;object-fit:cover;border-radius:6px;border:1px solid #ddd">
                @else<div style="width:72px;height:80px;border-radius:6px;border:1px solid #ddd;background:#f1f5f9;display:flex;align-items:center;justify-content:center;font-size:1.4rem;color:#94a3b8"><i class="bi bi-person-fill"></i></div>@endif
            </div>
            <div class="flex-grow-1" style="font-size:.75rem;line-height:1.6">
                <div class="fw-bold" style="font-size:.9rem">{{ $staff->name }}</div>
                <div><span class="text-muted">ID:</span> {{ $staff->staff_id }}</div>
                <div><span class="text-muted">Designation:</span> {{ $staff->designation ?? '-' }}</div>
                <div><span class="text-muted">Phone:</span> {{ $staff->phone ?? '-' }}</div>
            </div>
        </div>
        <div class="text-center py-1" style="font-size:.6rem;color:#94a3b8;border-top:1px solid #e2e8f0">{{ $info['school_phone'] ?? '' }} · {{ $info['school_email'] ?? '' }}</div>
    </div>
</div>
</div>
<style>@media print{.sf-sidebar,.sf-topbar,.page-head,.sf-footer{display:none!important}.sf-main{margin:0!important;padding:0!important}}</style>
@endsection
