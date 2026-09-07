@extends('layouts.app')

@section('title', 'Generate Invoices')
@section('content')
<div class="page-head">
    <div><h1 class="page-title">Generate Invoices</h1><div class="page-sub">Create one invoice per active student in a class & section</div></div>
    <a href="{{ route('finance.invoices') }}" class="btn btn-light border"><i class="bi bi-arrow-left me-1"></i>All Invoices</a>
</div>
<div class="row">
    <div class="col-lg-7">
        <div class="sf-card"><div class="card-body">
            <form method="POST" action="{{ route('finance.generate.store') }}" class="row g-3">
                @csrf
                <div class="col-md-6">
                    <label class="form-label required">Class</label>
                    <select name="class_id" class="form-select" required data-depend="sec2" data-source="{{ route('api.sections-of-class', ['schoolClass' => '__VALUE__']) }}">
                        <option value="">Select class…</option>
                        @foreach($classes as $c)<option value="{{ $c->id }}">{{ $c->name }}</option>@endforeach
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label required">Section</label>
                    <select name="section_id" data-target="sec2" class="form-select" required>
                        <option value="">Select section…</option>
                        @foreach($sections as $s)<option value="{{ $s->id }}">{{ $s->name }}</option>@endforeach
                    </select>
                </div>
                <div class="col-md-6"><x-input name="title" label="Fee title" required placeholder="e.g. Admission Fee 2026" /></div>
                <div class="col-md-3"><x-input name="amount" label="Amount ({{ school_currency(true) }})" type="number" step="0.01" min="1" required /></div>
                <div class="col-md-3"><x-input name="due_date" label="Due date" type="date" required /></div>
                <div class="col-md-6">
                    <label class="form-label">Academic year</label>
                    <select name="academic_year_id" class="form-select">
                        @foreach($academicYears as $y)<option value="{{ $y->id }}" @selected($y->is_active)>{{ $y->name }}</option>@endforeach
                    </select>
                </div>
                <div class="col-12 mt-2"><button class="btn btn-primary px-4"><i class="bi bi-magic me-1"></i>Generate Invoices</button></div>
            </form>
        </div></div>
    </div>
    <div class="col-lg-5">
        <div class="alert alert-light border fs-8">
            <i class="bi bi-shield-check text-success me-1"></i>
            Generation is <b>duplicate-safe</b>: the same fee title & due date cannot be issued twice to the same class.
        </div>
        <div class="alert alert-light border fs-8">
            <i class="bi bi-info-circle text-primary me-1"></i>
            Each student receives a unique invoice number and the configured invoice footer & school identity are applied automatically.
        </div>
    </div>
</div>
@endsection
