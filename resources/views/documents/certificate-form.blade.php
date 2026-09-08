@extends('layouts.app')
@section('title', 'New Certificate')
@section('content')
<div class="page-head">
    <h1 class="page-title">Generate New Certificate</h1>
    <p class="page-sub">Create a certificate for a student, teacher, or staff member</p>
</div>
<div class="sf-card p-4" style="max-width:700px">
    <form action="{{ route('documents.certificate.store') }}" method="POST">
        @csrf
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label required">Certificate Type</label>
                <select name="certificate_type" class="form-select" required>
                    <option value="">Select Type</option>
                    @foreach(\App\Models\Certificate::CERTIFICATE_TYPES as $k => $v)
                        <option value="{{ $k }}" {{ old('certificate_type') == $k ? 'selected' : '' }}>{{ $v }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label required">For</label>
                <select name="entity_type" id="entityType" class="form-select" required>
                    <option value="">Select Category</option>
                    <option value="student" {{ old('entity_type') == 'student' ? 'selected' : '' }}>Student</option>
                    <option value="teacher" {{ old('entity_type') == 'teacher' ? 'selected' : '' }}>Teacher</option>
                    <option value="staff" {{ old('entity_type') == 'staff' ? 'selected' : '' }}>Staff</option>
                </select>
            </div>
            <div class="col-md-12">
                <label class="form-label required">Person</label>
                <select name="entity_id" id="entityId" class="form-select" required>
                    <option value="">Select category first</option>
                </select>
            </div>
            <div class="col-md-12">
                <label class="form-label required">Certificate Title</label>
                <input type="text" name="title" class="form-control" value="{{ old('title') }}" placeholder="e.g. Character Certificate" required>
            </div>
            <div class="col-md-12">
                <label class="form-label">Reason / Remarks</label>
                <input type="text" name="reason" class="form-control" value="{{ old('reason') }}" placeholder="e.g. Good conduct throughout the academic year">
            </div>
            <div class="col-md-6">
                <label class="form-label required">Issue Date</label>
                <input type="date" name="issued_date" class="form-control" value="{{ old('issued_date', now()->format('Y-m-d')) }}" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Issued By</label>
                <input type="text" name="issued_by" class="form-control" value="{{ old('issued_by', school_setting('principal_name', '')) }}" placeholder="Principal / Authority">
            </div>
            <div class="col-12">
                <label class="form-label">Description (optional)</label>
                <textarea name="description" class="form-control" rows="2" placeholder="Additional notes">{{ old('description') }}</textarea>
            </div>
        </div>
        <div class="mt-4 d-flex gap-2">
            <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg"></i> Generate Certificate</button>
            <a href="{{ route('documents.certificates') }}" class="btn btn-outline-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
document.getElementById('entityType').addEventListener('change', function() {
    const type = this.value;
    const select = document.getElementById('entityId');
    select.innerHTML = '<option value="">Loading...</option>';
    if (!type) { select.innerHTML = '<option value="">Select category first</option>'; return; }
    fetch('/api/entities/' + type)
        .then(r => r.json())
        .then(data => {
            select.innerHTML = '<option value="">Select person</option>';
            data.forEach(e => { select.innerHTML += '<option value="'+e.id+'">'+e.name+' ('+e.id_field+')</option>'; });
        })
        .catch(() => { select.innerHTML = '<option value="">Error loading</option>'; });
});
</script>
@endpush
