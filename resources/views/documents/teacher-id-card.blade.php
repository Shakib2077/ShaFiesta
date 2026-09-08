@extends('layouts.app')
@section('title', 'Teacher ID Card — ' . $teacher->name)
@section('content')
<div class="page-head d-flex justify-content-between align-items-center">
    <div>
        <h1 class="page-title">Teacher ID Card</h1>
        <p class="page-sub">{{ $teacher->name }}</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('documents.teacher-id-card.pdf', $teacher) }}" class="btn btn-primary btn-sm"><i class="bi bi-download"></i> Download PDF</a>
        <button onclick="window.print()" class="btn btn-outline-secondary btn-sm"><i class="bi bi-printer"></i> Print</button>
    </div>
</div>
<div class="sf-card p-4">
@php
    $info = school_info();
    $logo = school_logo_url();
@endphp
<div class="id-card-wrapper d-flex justify-content-center">
    <div class="id-card" style="width:340px;min-height:210px;border:2px solid var(--bs-success);border-radius:12px;overflow:hidden;background:#fff;font-family:'Segoe UI',sans-serif;">
        <div class="text-center py-2" style="background:var(--bs-success);color:#fff">
            <div class="d-flex align-items-center justify-content-center gap-2">
                @if($logo)
                    <img src="{{ $logo }}" alt="Logo" style="height:36px;width:36px;object-fit:contain;border-radius:50%;background:#fff;padding:2px">
                @endif
                <div>
                    <div class="fw-bold" style="font-size:.95rem;line-height:1.1">{{ $info['school_name'] ?? 'SHAFIESTA' }}</div>
                    <div style="font-size:.65rem;opacity:.85">TEACHER</div>
                </div>
            </div>
        </div>
        <div class="d-flex p-3 gap-3">
            <div class="text-center">
                @if($teacher->photo)
                    <img src="{{ asset('storage/'.$teacher->photo) }}" style="width:72px;height:80px;object-fit:cover;border-radius:6px;border:1px solid #ddd">
                @else
                    <div style="width:72px;height:80px;border-radius:6px;border:1px solid #ddd;background:#f1f5f9;display:flex;align-items:center;justify-content:center;font-size:1.4rem;color:#94a3b8"><i class="bi bi-person-fill"></i></div>
                @endif
            </div>
            <div class="flex-grow-1" style="font-size:.75rem;line-height:1.6">
                <div class="fw-bold" style="font-size:.9rem">{{ $teacher->name }}</div>
                <div><span class="text-muted">ID:</span> {{ $teacher->teacher_id }}</div>
                <div><span class="text-muted">Designation:</span> {{ $teacher->designation ?? '-' }}</div>
                <div><span class="text-muted">Phone:</span> {{ $teacher->phone ?? '-' }}</div>
            </div>
        </div>
        <div class="text-center py-1" style="font-size:.6rem;color:#94a3b8;border-top:1px solid #e2e8f0">
            {{ $info['school_phone'] ?? '' }} · {{ $info['school_email'] ?? '' }}
        </div>
    </div>
</div>
</div>
<style>@media print{.sf-sidebar,.sf-topbar,.page-head,.sf-footer{display:none!important}.sf-main{margin:0!important;padding:0!important}}</style>
@endsection
