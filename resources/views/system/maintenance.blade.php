@extends('layouts.app')
@section('title', 'System Maintenance')

@section('content')
<div class="page-head">
    <div><h1 class="page-title">System Maintenance</h1><p class="page-sub">Backups, health checks & system optimization</p></div>
</div>

{{-- Health Indicators --}}
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="sf-card">
            <div class="card-header"><i class="bi bi-database me-2"></i>Database Status</div>
            <div class="card-body">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="badge {{ $health['database']['status'] === 'healthy' ? 'text-bg-success' : 'text-bg-danger' }}">{{ ucfirst($health['database']['status']) }}</span>
                    <span class="fs-8 text-soft">{{ $health['database']['connection'] }}</span>
                </div>
                <div class="fs-8 text-soft">{{ $health['database']['tables'] }} tables</div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="sf-card">
            <div class="card-header"><i class="bi bi-hdd me-2"></i>Storage Status</div>
            <div class="card-body">
                <div class="fs-8 mb-1"><strong>Used:</strong> {{ $health['storage']['used'] }}</div>
                <div class="fs-8 mb-1"><strong>Free:</strong> {{ $health['storage']['free'] }}</div>
                <div class="fs-8 text-soft">Backup directory: {{ $health['storage']['backup_dir'] }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="sf-card">
            <div class="card-header"><i class="bi bi-gear me-2"></i>Application Status</div>
            <div class="card-body">
                <div class="fs-8 mb-1"><strong>PHP:</strong> {{ $health['application']['php_version'] }}</div>
                <div class="fs-8 mb-1"><strong>Laravel:</strong> {{ $health['application']['laravel_version'] }}</div>
                <div class="fs-8 mb-1"><strong>Environment:</strong> <span class="badge text-bg-primary">{{ ucfirst($health['application']['environment']) }}</span></div>
                <div class="fs-8 mb-1"><strong>Debug:</strong> <span class="badge {{ $health['application']['debug_mode'] === 'ON' ? 'text-bg-warning' : 'text-bg-success' }}">{{ $health['application']['debug_mode'] }}</span></div>
                <div class="fs-8 text-soft">Cache: {{ $health['application']['cache_driver'] }} · Session: {{ $health['application']['session_driver'] }}</div>
            </div>
        </div>
    </div>
</div>

{{-- Quick Actions --}}
<div class="sf-card mb-4">
    <div class="card-header"><i class="bi bi-lightning me-2"></i>System Actions</div>
    <div class="card-body">
        <div class="d-flex gap-2 flex-wrap">
            <form method="POST" action="{{ route('system.backup.create') }}" class="d-inline">@csrf<button class="btn btn-primary"><i class="bi bi-download me-1"></i> Create Backup Now</button></form>
            <form method="POST" action="{{ route('system.cache.clear') }}" class="d-inline">@csrf<button class="btn btn-soft-warning"><i class="bi bi-trash me-1"></i> Clear Cache</button></form>
            <form method="POST" action="{{ route('system.optimize') }}" class="d-inline">@csrf<button class="btn btn-soft-success"><i class="bi bi-lightning me-1"></i> Optimize App</button></form>
        </div>
    </div>
</div>

{{-- Backup History --}}
<div class="sf-card">
    <div class="card-header"><i class="bi bi-clock-history me-2"></i>Backup History</div>
    <div class="card-body p-0">
        @if(empty($backups))
            <div class="empty-state py-4"><i class="bi bi-cloud-download"></i><div class="es-title">No backups yet</div><p class="fs-8 text-soft">Create your first backup above.</p></div>
        @else
            <div class="table-responsive">
                <table class="table sf-table mb-0">
                    <thead><tr><th>Backup File</th><th>Size</th><th>Created</th><th>Actions</th></tr></thead>
                    <tbody>
                        @foreach($backups as $b)
                            <tr>
                                <td class="fw-semibold"><i class="bi bi-file-earmark-zip text-primary me-1"></i>{{ $b['name'] }}</td>
                                <td>{{ $b['size'] }}</td>
                                <td>{{ $b['date_human'] }}</td>
                                <td><div class="toolbar">
                                    <a href="{{ route('system.backup.download', $b['name']) }}" class="btn btn-sm btn-soft-primary"><i class="bi bi-download"></i> Download</a>
                                    <form method="POST" action="{{ route('system.backup.delete', $b['name']) }}" class="d-inline" data-confirm="Delete this backup?">@csrf @method('DELETE')<button class="btn btn-sm btn-soft-danger"><i class="bi bi-trash3"></i></button></form>
                                </div></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
@endsection
