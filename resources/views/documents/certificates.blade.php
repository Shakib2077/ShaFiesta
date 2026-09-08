@extends('layouts.app')
@section('title', 'Certificates')
@section('content')
<div class="page-head d-flex justify-content-between align-items-center">
    <div><h1 class="page-title">Certificate Generator</h1><p class="page-sub">Generate and manage school certificates</p></div>
    <div class="d-flex gap-2">
        <a href="{{ route('documents.certificate.create') }}" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg"></i> New Certificate</a>
    </div>
</div>

{{-- Filters --}}
<div class="sf-card p-3 mb-4">
    <form class="row g-2 align-items-end">
        <div class="col-md-4"><input type="text" name="search" class="form-control form-control-sm" placeholder="Search number, name, title..." value="{{ request('search') }}"></div>
        <div class="col-md-3">
            <select name="type" class="form-select form-select-sm">
                <option value="">All Types</option>
                @foreach(\App\Models\Certificate::CERTIFICATE_TYPES as $k => $v)
                    <option value="{{ $k }}" {{ request('type') === $k ? 'selected' : '' }}>{{ $v }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2"><button class="btn btn-sm btn-primary w-100"><i class="bi bi-search"></i> Filter</button></div>
    </form>
</div>

{{-- Bulk Actions --}}
<div class="sf-card p-3 mb-4">
    <h6 class="fw-bold mb-3"><i class="bi bi-stack"></i> Bulk Generate</h6>
    <form action="{{ route('documents.certificates.bulk') }}" method="POST" class="row g-2 align-items-end">
        @csrf
        <div class="col-md-2">
            <select name="certificate_type" class="form-select form-select-sm" required>
                <option value="">Certificate Type</option>
                @foreach(\App\Models\Certificate::CERTIFICATE_TYPES as $k => $v)
                    <option value="{{ $k }}">{{ $v }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <select name="entity_type" class="form-select form-select-sm" required>
                <option value="">For</option>
                <option value="student">Students</option>
                <option value="teacher">Teachers</option>
                <option value="staff">Staff</option>
            </select>
        </div>
        <div class="col-md-2"><input type="text" name="title" class="form-control form-control-sm" placeholder="Title" required></div>
        <div class="col-md-2"><input type="text" name="reason" class="form-control form-control-sm" placeholder="Reason (optional)"></div>
        <div class="col-md-2"><input type="text" name="issued_by" class="form-control form-control-sm" placeholder="Issued By"></div>
        <div class="col-md-2"><button class="btn btn-sm btn-success w-100" onclick="return confirm('Generate certificates in bulk?')"><i class="bi bi-stack"></i> Generate All</button></div>
    </form>
</div>

{{-- Certificates Table --}}
<div class="sf-card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table sf-table mb-0">
                <thead><tr>
                    <th>#</th><th>Certificate No</th><th>Type</th><th>Issued To</th><th>Title</th><th>Date</th><th>Actions</th>
                </tr></thead>
                <tbody>
                @forelse($certificates as $cert)
                    <tr>
                        <td>{{ $loop->iteration + ($certificates->currentPage()-1)*$certificates->perPage() }}</td>
                        <td><code>{{ $cert->certificate_number }}</code></td>
                        <td><span class="badge text-bg-info">{{ \App\Models\Certificate::CERTIFICATE_TYPES[$cert->certificate_type] ?? $cert->certificate_type }}</span></td>
                        <td>{{ $cert->issued_to }}</td>
                        <td>{{ $cert->title }}</td>
                        <td>{{ school_date($cert->issued_date) }}</td>
                        <td>
                            <div class="btn-group btn-group-sm">
                                <a href="{{ route('documents.certificate.preview', $cert) }}" class="btn btn-outline-primary" title="Preview"><i class="bi bi-eye"></i></a>
                                <a href="{{ route('documents.certificate.pdf', $cert) }}" class="btn btn-outline-success" title="Download PDF"><i class="bi bi-download"></i></a>
                                <form action="{{ route('documents.certificate.destroy', $cert) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this certificate?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-outline-danger" title="Delete"><i class="bi bi-trash"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center py-4 text-muted">No certificates generated yet.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($certificates->hasPages())
        <div class="card-footer">{{ $certificates->links() }}</div>
    @endif
</div>
@endsection
