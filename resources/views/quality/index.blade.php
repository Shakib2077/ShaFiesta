@extends('layouts.app')
@section('title', 'Data Quality Center')

@section('content')
<div class="page-head">
    <div><h1 class="page-title">Data Quality Center</h1><p class="page-sub">Automated database record scanner — detect and fix data issues</p></div>
</div>

{{-- Stats --}}
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="sf-card"><div class="card-body text-center">
            <div class="stat-value text-primary" style="font-size:2.5rem">{{ $stats['total'] }}</div>
            <div class="stat-label">Total Issues</div>
        </div></div>
    </div>
    <div class="col-md-4">
        <div class="sf-card"><div class="card-body">
            <div class="d-flex gap-3 justify-content-center">
                <div class="text-center"><span class="badge text-bg-danger fs-6">{{ $stats['critical'] }}</span><div class="fs-8 text-soft mt-1">Critical</div></div>
                <div class="text-center"><span class="badge text-bg-warning fs-6">{{ $stats['warning'] }}</span><div class="fs-8 text-soft mt-1">Warnings</div></div>
                <div class="text-center"><span class="badge text-bg-info fs-6">{{ $stats['info'] }}</span><div class="fs-8 text-soft mt-1">Info</div></div>
            </div>
        </div></div>
    </div>
    <div class="col-md-4">
        <div class="sf-card"><div class="card-body text-center">
            <div class="stat-value {{ $stats['total'] === 0 ? 'text-success' : 'text-danger' }}" style="font-size:2rem">
                @if($stats['total'] === 0) <i class="bi bi-check-circle-fill"></i> All Good @else <i class="bi bi-exclamation-triangle-fill"></i> Needs Attention @endif
            </div>
        </div></div>
    </div>
</div>

{{-- Category Filter --}}
<div class="filter-bar mb-4">
    <div class="toolbar">
        @foreach($categories as $key => $label)
            <a href="{{ $key === 'all' ? route('quality.index') : route('quality.index', ['category' => $key]) }}"
               class="btn btn-sm {{ ($selectedCategory ?? 'all') === $key ? 'btn-primary' : 'btn-light border' }}">
                {{ $label }}
            </a>
        @endforeach
    </div>
</div>

{{-- Issues List --}}
@if(empty($issues))
    <div class="sf-card"><div class="card-body">
        <div class="empty-state py-5">
            <i class="bi bi-shield-check text-success" style="font-size:3rem"></i>
            <div class="es-title">No Data Quality Issues</div>
            <p class="fs-8 text-soft">All records are clean and properly configured.</p>
        </div>
    </div></div>
@else
    <div class="sf-card">
        <div class="card-header"><i class="bi bi-list-check me-2"></i>Issues Found ({{ count($issues) }})</div>
        <div class="card-body p-0"><div class="table-responsive">
            <table class="table sf-table mb-0">
                <thead><tr><th>Severity</th><th>Category</th><th>Issue</th><th>Count</th><th>Action</th></tr></thead>
                <tbody>
                    @foreach($issues as $issue)
                        <tr>
                            <td>
                                <span class="badge text-bg-{{ match($issue['severity']){ 'critical'=>'danger', 'warning'=>'warning', default=>'info' } }}">
                                    {{ ucfirst($issue['severity']) }}
                                </span>
                            </td>
                            <td><span class="badge text-bg-light">{{ $issue['category'] }}</span></td>
                            <td class="fw-semibold">{{ $issue['title'] }}</td>
                            <td>{{ $issue['count'] }}</td>
                            <td>
                                <a href="{{ $issue['url'] }}" class="btn btn-sm btn-soft-primary">
                                    <i class="bi bi-box-arrow-right me-1"></i> View & Fix
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div></div>
    </div>
@endif
@endsection
