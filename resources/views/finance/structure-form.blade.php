@php $isEdit = isset($structure); @endphp
@extends('layouts.app')
@section('title', $isEdit ? 'Edit Fee Structure' : 'Add Fee Structure')
@section('content')
<div class="page-head">
    <div><h1 class="page-title">{{ $isEdit ? 'Edit' : 'Add' }} Fee Structure</h1></div>
    <a href="{{ route('finance.structures') }}" class="btn btn-soft-primary"><i class="bi bi-arrow-left me-1"></i> Back</a>
</div>
<div class="sf-card" style="max-width:650px"><div class="card-body">
    <form method="POST" action="{{ $isEdit ? route('finance.structures.update', $structure) : route('finance.structures.store') }}">
        @csrf @if($isEdit) @method('PUT') @endif
        <div class="row g-3">
            <div class="col-md-6"><label class="form-label required">Name</label><input name="name" class="form-control" value="{{ old('name', $structure->name ?? '') }}" required></div>
            <div class="col-md-6"><label class="form-label required">Type</label>
                <select name="type" class="form-select" required>@foreach($types as $k=>$v)<option value="{{ $k }}" {{ old('type', $structure->type ?? '') == $k ? 'selected' : '' }}>{{ $v }}</option>@endforeach</select></div>
            <div class="col-md-6"><label class="form-label required">Amount (৳)</label><input type="number" name="amount" class="form-control" value="{{ old('amount', $structure->amount ?? '') }}" step="0.01" required></div>
            <div class="col-md-6"><label class="form-label">Class</label>
                <select name="class_id" class="form-select"><option value="">All Classes</option>@foreach($classes as $c)<option value="{{ $c->id }}" {{ old('class_id', $structure->class_id ?? '') == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>@endforeach</select></div>
            <div class="col-md-6"><label class="form-label">Academic Year</label>
                <select name="academic_year_id" class="form-select"><option value="">All Years</option>@foreach($academicYears as $ay)<option value="{{ $ay->id }}" {{ old('academic_year_id', $structure->academic_year_id ?? '') == $ay->id ? 'selected' : '' }}>{{ $ay->name }}</option>@endforeach</select></div>
            <div class="col-12"><label class="form-label">Description</label><textarea name="description" class="form-control" rows="2">{{ old('description', $structure->description ?? '') }}</textarea></div>
        </div>
        <div class="d-flex gap-2 mt-4"><button class="btn btn-primary"><i class="bi bi-check-lg me-1"></i> {{ $isEdit ? 'Update' : 'Save' }}</button><a href="{{ route('finance.structures') }}" class="btn btn-light">Cancel</a></div>
    </form>
</div></div>
@endsection
