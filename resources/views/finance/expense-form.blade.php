@php $isEdit = isset($expense); @endphp
@extends('layouts.app')
@section('title', $isEdit ? 'Edit Expense' : 'Add Expense')
@section('content')
<div class="page-head"><div><h1 class="page-title">{{ $isEdit ? 'Edit' : 'Add' }} Expense</h1></div><a href="{{ route('expenses.index') }}" class="btn btn-soft-primary"><i class="bi bi-arrow-left me-1"></i> Back</a></div>
<div class="sf-card" style="max-width:650px"><div class="card-body">
    <form method="POST" action="{{ $isEdit ? route('expenses.update', $expense) : route('expenses.store') }}" enctype="multipart/form-data">
        @csrf @if($isEdit) @method('PUT') @endif
        <div class="row g-3">
            <div class="col-md-6"><label class="form-label required">Date</label><input type="date" name="date" class="form-control" value="{{ old('date', $expense?->date?->format('Y-m-d') ?? now()->format('Y-m-d')) }}" required></div>
            <div class="col-md-6"><label class="form-label required">Category</label><select name="category" class="form-select" required>@foreach($categories as $k=>$v)<option value="{{ $k }}" {{ old('category', $expense?->category ?? '') == $k ? 'selected' : '' }}>{{ $v }}</option>@endforeach</select></div>
            <div class="col-md-8"><label class="form-label required">Title</label><input name="title" class="form-control" value="{{ old('title', $expense?->title ?? '') }}" required></div>
            <div class="col-md-4"><label class="form-label required">Amount (৳)</label><input type="number" name="amount" class="form-control" value="{{ old('amount', $expense?->amount ?? '') }}" step="0.01" required></div>
            <div class="col-12"><label class="form-label">Description</label><textarea name="description" class="form-control" rows="2">{{ old('description', $expense?->description ?? '') }}</textarea></div>
            <div class="col-12"><label class="form-label">Attachment</label><input type="file" name="attachment" class="form-control"></div>
        </div>
        <div class="d-flex gap-2 mt-4"><button class="btn btn-primary"><i class="bi bi-check-lg me-1"></i> {{ $isEdit ? 'Update' : 'Save' }}</button><a href="{{ route('expenses.index') }}" class="btn btn-light">Cancel</a></div>
    </form>
</div></div>
@endsection
