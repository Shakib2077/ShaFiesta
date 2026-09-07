@extends('layouts.app')
@section('title', 'Assign Fees')
@section('content')
<div class="page-head">
    <div><h1 class="page-title">Assign Fees</h1><p class="page-sub">Assign fee structures to students</p></div>
    <a href="{{ route('finance.structures') }}" class="btn btn-soft-primary"><i class="bi bi-arrow-left me-1"></i> Back</a>
</div>
<div class="sf-card"><div class="card-body">
    <form method="POST" action="{{ route('finance.assign.store') }}">
        @csrf
        <div class="row g-3 mb-3">
            <div class="col-md-4"><label class="form-label required">Fee Structure</label>
                <select name="fee_structure_id" class="form-select" required><option value="">Select fee</option>@foreach($structures as $s)<option value="{{ $s->id }}">৳{{ number_format($s->amount) }} — {{ $s->name }} ({{ $s->type }})</option>@endforeach</select></div>
            <div class="col-md-2"><label class="form-label">Discount (৳)</label><input type="number" name="discount" class="form-control" value="0" min="0"></div>
            <div class="col-md-2"><label class="form-label">Due Date</label><input type="date" name="due_date" class="form-control"></div>
            <div class="col-md-2"><label class="form-label">Class</label>
                <select class="form-select" data-depend="sec-assign" data-source="{{ route('api.sections-of-class', '__VALUE__') }}"><option value="">All</option>@foreach($classes as $c)<option value="{{ $c->id }}" {{ $c->id == $classId ? 'selected' : '' }}>{{ $c->name }}</option>@endforeach</select></div>
            <div class="col-md-2 d-flex align-items-end"><button type="submit" class="btn btn-primary w-100"><i class="bi bi-check-lg me-1"></i> Assign</button></div>
        </div>
        @if($students->count())
        <div class="table-responsive"><table class="table sf-table"><thead><tr><th><input type="checkbox" id="checkAll"></th><th>Student</th><th>Class</th><th>Roll</th></tr></thead><tbody>
            @foreach($students as $s)<tr><td><input type="checkbox" name="student_ids[]" value="{{ $s->id }}" class="student-check"></td><td>{{ $s->name }}</td><td>{{ $s->full_class_name }}</td><td>{{ $s->roll }}</td></tr>@endforeach
        </tbody></table></div>
        @else <div class="empty-state py-3"><i class="bi bi-people"></i><div class="es-title">No students found</div></div>
        @endif
    </form>
</div></div>
@endsection
@push('scripts')
<script>document.getElementById('checkAll')?.addEventListener('change',function(){document.querySelectorAll('.student-check').forEach(c=>c.checked=this.checked)});</script>
@endpush
