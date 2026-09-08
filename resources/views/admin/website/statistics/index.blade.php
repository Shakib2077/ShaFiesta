@extends('layouts.app')
@section('title', 'School Statistics')

@section('content')
<div class="page-head">
    <div>
        <h1 class="page-title">School Statistics</h1>
        <p class="page-sub">Manage the statistics counters shown on the homepage</p>
    </div>
    <a href="{{ route('admin.statistics.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Add Statistic</a>
</div>

@if(session('success'))
<div class="alert alert-success alert-dismissible fade show"><i class="bi bi-check-circle me-2"></i>{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
@endif

<div class="sf-card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table sf-table mb-0">
                <thead>
                    <tr>
                        <th style="width:50px">Order</th>
                        <th>Icon</th>
                        <th>Label</th>
                        <th>Value</th>
                        <th>Color</th>
                        <th>Status</th>
                        <th style="width:120px">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($statistics as $stat)
                    <tr>
                        <td>{{ $stat->sort_order }}</td>
                        <td><i class="bi bi-{{ $stat->icon ?? 'bar-chart' }} fs-4 text-{{ $stat->color }}"></i></td>
                        <td><strong>{{ $stat->label }}</strong></td>
                        <td>{{ number_format($stat->value) }}</td>
                        <td><span class="badge bg-{{ $stat->color }}">{{ $stat->color }}</span></td>
                        <td><span class="badge bg-{{ $stat->is_active ? 'success' : 'secondary' }}">{{ $stat->is_active ? 'Active' : 'Inactive' }}</span></td>
                        <td>
                            <div class="d-flex gap-1">
                                <a href="{{ route('admin.statistics.edit', $stat) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                                <form method="POST" action="{{ route('admin.statistics.destroy', $stat) }}" onsubmit="return confirm('Delete?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="text-center py-4 text-muted">No statistics yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
