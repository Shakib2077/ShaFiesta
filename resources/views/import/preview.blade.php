@extends('layouts.app')
@section('title', 'Import Preview — '.ucfirst($type))

@section('content')
<div class="page-head">
    <div><h1 class="page-title">Import Preview</h1><p class="page-sub">{{ ucfirst($type) }} — {{ $filename }}</p></div>
    <a href="{{ route('import.index') }}" class="btn btn-soft-primary"><i class="bi bi-arrow-left me-1"></i> Back</a>
</div>

{{-- Stats --}}
<div class="row g-3 mb-4">
    <div class="col"><div class="summary-pill"><span class="sp-ic stat-tile-1"><i class="bi bi-file-earmark"></i></span><div><div class="sp-v">{{ $validation['total'] }}</div><div class="sp-l">Total Rows</div></div></div></div>
    <div class="col"><div class="summary-pill"><span class="sp-ic stat-tile-6"><i class="bi bi-check-circle"></i></span><div><div class="sp-v text-success">{{ $validation['valid_count'] }}</div><div class="sp-l">Valid</div></div></div></div>
    <div class="col"><div class="summary-pill"><span class="sp-ic stat-tile-5"><i class="bi bi-x-circle"></i></span><div><div class="sp-v text-danger">{{ $validation['invalid_count'] }}</div><div class="sp-l">Invalid</div></div></div></div>
    <div class="col"><div class="summary-pill"><span class="sp-ic stat-tile-4"><i class="bi bi-files"></i></span><div><div class="sp-v text-warning">{{ $validation['duplicate_count'] }}</div><div class="sp-l">Duplicates</div></div></div></div>
</div>

@if($validation['valid_count'] > 0)
    <div class="sf-card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span><i class="bi bi-check-circle me-2 text-success"></i>Valid Rows ({{ $validation['valid_count'] }})</span>
            <form method="POST" action="{{ route('import.execute') }}">
                @csrf
                <input type="hidden" name="import_type" value="{{ $type }}">
                <input type="hidden" name="rows" value="{{ json_encode($validation['valid']) }}">
                <button class="btn btn-sm btn-success" onclick="return confirm('Import {{ $validation['valid_count'] }} records?')"><i class="bi bi-check-lg me-1"></i> Confirm Import</button>
            </form>
        </div>
        <div class="card-body p-0"><div class="table-responsive"><table class="table sf-table mb-0">
            <thead><tr><th>#</th><th>Data</th></tr></thead>
            <tbody>@foreach($validation['valid'] as $i => $row)<tr><td>{{ $i+1 }}</td><td class="fs-8">{{ implode(' | ', array_filter($row)) }}</td></tr>@endforeach</tbody>
        </table></div></div>
    </div>
@endif

@if($validation['invalid_count'] > 0)
    <div class="sf-card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span class="text-danger"><i class="bi bi-exclamation-triangle me-2"></i>Invalid Rows ({{ $validation['invalid_count'] }})</span>
            <a href="{{ route('import.error-report', ['type' => $type]) }}" class="btn btn-sm btn-soft-danger"><i class="bi bi-download me-1"></i> Error Report</a>
        </div>
        <div class="card-body p-0"><div class="table-responsive"><table class="table sf-table table-danger-subtle mb-0">
            <thead><tr><th>Row</th><th>Data</th><th>Errors</th></tr></thead>
            <tbody>@foreach($validation['invalid'] as $i => $item)<tr>
                <td>{{ $i+1 }}</td><td class="fs-8">{{ implode(' | ', array_filter($item['row'])) }}</td>
                <td><ul class="mb-0 ps-3 text-danger" style="font-size:8px">@foreach($item['errors'] as $e)<li>{{ $e }}</li>@endforeach</ul></td>
            </tr>@endforeach</tbody>
        </table></div></div>
    </div>
@endif

@if($validation['valid_count'] === 0)
    <div class="sf-card"><div class="card-body"><div class="empty-state py-4"><i class="bi bi-x-circle text-danger"></i><div class="es-title">No valid rows to import</div><p class="fs-8 text-soft">Fix the errors above and re-upload.</p></div></div></div>
@endif
@endsection
