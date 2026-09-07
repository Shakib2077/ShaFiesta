@extends('layouts.app')

@section('title', 'New Fee Invoice')
@section('content')
<div class="page-head">
    <div><h1 class="page-title">New Fee Invoice</h1><div class="page-sub">Issue an invoice to a single student</div></div>
    <a href="{{ route('finance.invoices') }}" class="btn btn-light border"><i class="bi bi-arrow-left me-1"></i>All Invoices</a>
</div>
<div class="row"><div class="col-lg-8">
    <div class="sf-card"><div class="card-body">
        <form method="POST" action="{{ route('finance.invoices.store') }}" class="row g-3">
            @csrf
            <div class="col-md-7">
                <label class="form-label required">Student</label>
                <select name="student_id" class="form-select" required>
                    <option value="">Select student…</option>
                    @foreach($students as $s)<option value="{{ $s->id }}">{{ $s->name }} · {{ $s->student_id }} ({{ $s->full_class_name }})</option>@endforeach
                </select>
            </div>
            <div class="col-md-5">
                <label class="form-label">Academic year</label>
                <select name="academic_year_id" class="form-select">
                    @foreach($academicYears as $y)<option value="{{ $y->id }}" @selected($y->is_active)>{{ $y->name }}</option>@endforeach
                </select>
            </div>
            <div class="col-md-8"><x-input name="title" label="Fee title" required placeholder="e.g. Monthly Tuition — September" /></div>
            <div class="col-md-4"><x-input name="amount" label="Amount ({{ school_currency(true) }})" type="number" step="0.01" min="1" required /></div>
            <div class="col-md-4"><x-input name="due_date" label="Due date" type="date" required /></div>
            <div class="col-md-8"><x-textarea name="note" label="Note (optional)" rows="2" placeholder="Shown on the invoice" /></div>
            <div class="col-12 mt-2"><button class="btn btn-primary px-4"><i class="bi bi-check-lg me-1"></i>Issue Invoice</button></div>
        </form>
    </div></div>
</div></div>
@endsection
