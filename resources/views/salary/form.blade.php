@php $isEdit = isset($salary); @endphp
@extends('layouts.app')
@section('title', $isEdit ? 'Edit Salary' : 'Record Salary')
@section('content')
<div class="page-head"><div><h1 class="page-title">{{ $isEdit ? 'Edit' : 'Record' }} Salary</h1></div><a href="{{ route('salaries.index') }}" class="btn btn-soft-primary"><i class="bi bi-arrow-left me-1"></i> Back</a></div>
<div class="sf-card" style="max-width:700px"><div class="card-body">
    <form method="POST" action="{{ $isEdit ? route('salaries.update', $salary) : route('salaries.store') }}">
        @csrf @if($isEdit) @method('PUT') @endif
        <div class="row g-3">
            @if(!$isEdit)
            <div class="col-md-6"><label class="form-label required">Employee Type</label>
                <select name="employee_type" class="form-select" id="empType" required><option value="teacher">Teacher</option><option value="staff">Staff</option></select></div>
            <div class="col-md-6"><label class="form-label required">Employee</label>
                <select name="employee_id" class="form-select" id="empSelect" required>
                    <option value="">Select</option>
                    @foreach($teachers as $t)<option value="{{ $t->id }}" data-type="teacher">{{ $t->name }} ({{ $t->teacher_id }})</option>@endforeach
                    @foreach($staff as $s)<option value="{{ $s->id }}" data-type="staff" style="display:none">{{ $s->name }} ({{ $s->staff_id }})</option>@endforeach
                </select></div>
            @else <input type="hidden" name="employee_id" value="{{ $salary?->employee_id }}"><input type="hidden" name="employee_type" value="{{ $salary?->employee_type }}">
            @endif
            <div class="col-md-6"><label class="form-label required">Month</label><input type="month" name="month" class="form-control" value="{{ old('month', $salary?->month ?? now()->format('Y-m')) }}" required></div>
            <div class="col-md-6"><label class="form-label required">Basic Salary (৳)</label><input type="number" name="basic_salary" class="form-control salary-input" value="{{ old('basic_salary', $salary?->basic_salary ?? '') }}" step="0.01" required></div>
            <div class="col-md-4"><label class="form-label">Allowance (৳)</label><input type="number" name="allowance" class="form-control salary-input" value="{{ old('allowance', $salary?->allowance ?? 0) }}" step="0.01"></div>
            <div class="col-md-4"><label class="form-label">Bonus (৳)</label><input type="number" name="bonus" class="form-control salary-input" value="{{ old('bonus', $salary?->bonus ?? 0) }}" step="0.01"></div>
            <div class="col-md-4"><label class="form-label">Deduction (৳)</label><input type="number" name="deduction" class="form-control salary-input" value="{{ old('deduction', $salary?->deduction ?? 0) }}" step="0.01"></div>
            <div class="col-md-4"><label class="form-label">Advance (৳)</label><input type="number" name="advance" class="form-control salary-input" value="{{ old('advance', $salary?->advance ?? 0) }}" step="0.01"></div>
            <div class="col-md-4"><label class="form-label">Payment Date</label><input type="date" name="payment_date" class="form-control" value="{{ old('payment_date', $salary?->payment_date?->format('Y-m-d') ?? '') }}"></div>
            <div class="col-md-4"><label class="form-label required">Status</label><select name="status" class="form-select" required><option value="pending" {{ old('status', $salary?->status ?? 'pending')=='pending'?'selected':'' }}>Pending</option><option value="paid" {{ old('status', $salary?->status ?? '')=='paid'?'selected':'' }}>Paid</option><option value="partial" {{ old('status', $salary?->status ?? '')=='partial'?'selected':'' }}>Partial</option></select></div>
            <div class="col-12 p-3 bg-light rounded-3"><span class="fw-bold">Net Salary: ৳<span id="netSalary">0.00</span></span></div>
        </div>
        <div class="d-flex gap-2 mt-4"><button class="btn btn-primary"><i class="bi bi-check-lg me-1"></i> {{ $isEdit ? 'Update' : 'Save' }}</button><a href="{{ route('salaries.index') }}" class="btn btn-light">Cancel</a></div>
    </form>
</div></div>
@endsection
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded',function(){
    var type=document.getElementById('empType'),sel=document.getElementById('empSelect');
    if(type&&sel){type.addEventListener('change',function(){sel.querySelectorAll('option').forEach(o=>{o.style.display=(o.dataset.type===type.value||!o.dataset.type)?'':'none'})});type.dispatchEvent(new Event('change'))}
    function calc(){var b=parseFloat(document.querySelector('[name=basic_salary]')?.value)||0,a=parseFloat(document.querySelector('[name=allowance]')?.value)||0,bo=parseFloat(document.querySelector('[name=bonus]')?.value)||0,d=parseFloat(document.querySelector('[name=deduction]')?.value)||0,ad=parseFloat(document.querySelector('[name=advance]')?.value)||0;document.getElementById('netSalary').textContent=(b+a+bo-d-ad).toFixed(2)}
    document.querySelectorAll('.salary-input').forEach(i=>i.addEventListener('input',calc));calc();
});
</script>
@endpush
