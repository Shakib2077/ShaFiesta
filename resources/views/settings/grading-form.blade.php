@php $isEdit = isset($rule); @endphp

@extends('layouts.app')
@section('title', $isEdit ? 'Edit Grading Rule' : 'Add Grading Rule')

@section('content')
<div class="page-head">
    <div>
        <h1 class="page-title">{{ $isEdit ? 'Edit' : 'Add' }} Grading Rule</h1>
        <p class="page-sub">Define grade letters, GPA points and percentage ranges</p>
    </div>
    <a href="{{ route('grading-rules.index') }}" class="btn btn-soft-primary"><i class="bi bi-arrow-left me-1"></i> Back</a>
</div>

<div class="sf-card" style="max-width:800px">
    <div class="card-body">
        <form method="POST" action="{{ $isEdit ? route('grading-rules.update', $rule) : route('grading-rules.store') }}">
            @csrf
            @if($isEdit) @method('PUT') @endif

            <div class="row g-3 mb-4">
                <div class="col-md-5">
                    <label class="form-label required">Rule Name</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name', $rule->name ?? '') }}" required placeholder="e.g. Bangladesh Standard Grading">
                </div>
                <div class="col-md-5">
                    <label class="form-label">Academic Year (optional)</label>
                    <select name="academic_year_id" class="form-select">
                        <option value="">Apply to all years</option>
                        @foreach($academicYears as $ay)
                            <option value="{{ $ay->id }}" {{ old('academic_year_id', $rule->academic_year_id ?? '') == $ay->id ? 'selected' : '' }}>{{ $ay->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="is_default" value="1" id="isDefault" {{ old('is_default', $rule->is_default ?? false) ? 'checked' : '' }}>
                        <label class="form-check-label fw-semibold fs-8" for="isDefault">Default</label>
                    </div>
                </div>
            </div>

            <h6 class="fw-bold mb-3"><i class="bi bi-table me-2"></i>Grade Definitions</h6>
            <div class="table-responsive">
                <table class="table sf-table" id="gradesTable">
                    <thead>
                        <tr><th>Grade</th><th>Min %</th><th>Max %</th><th>GPA</th><th>Description</th><th style="width:50px"></th></tr>
                    </thead>
                    <tbody>
                        @php
                            $items = $rule && $rule->items->count() ? $rule->items->sortByDesc('min_pct')->values() : collect([
                                (object)['grade_letter'=>'A+','min_pct'=>80,'max_pct'=>100,'grade_point'=>5.0,'description'=>'Outstanding'],
                                (object)['grade_letter'=>'A','min_pct'=>70,'max_pct'=>79.99,'grade_point'=>4.0,'description'=>'Excellent'],
                                (object)['grade_letter'=>'A-','min_pct'=>60,'max_pct'=>69.99,'grade_point'=>3.5,'description'=>'Very Good'],
                                (object)['grade_letter'=>'B','min_pct'=>50,'max_pct'=>59.99,'grade_point'=>3.0,'description'=>'Good'],
                                (object)['grade_letter'=>'C','min_pct'=>40,'max_pct'=>49.99,'grade_point'=>2.0,'description'=>'Above Average'],
                                (object)['grade_letter'=>'D','min_pct'=>33,'max_pct'=>39.99,'grade_point'=>1.0,'description'=>'Pass'],
                                (object)['grade_letter'=>'F','min_pct'=>0,'max_pct'=>32.99,'grade_point'=>0.0,'description'=>'Fail'],
                            ]);
                        @endphp
                        @foreach($items as $item)
                            <tr>
                                <td><input type="text" name="grade_letter[]" class="form-control form-control-sm" value="{{ $item->grade_letter }}" style="width:60px" required></td>
                                <td><input type="number" name="min_pct[]" class="form-control form-control-sm" value="{{ $item->min_pct }}" step="0.01" style="width:80px" required></td>
                                <td><input type="number" name="max_pct[]" class="form-control form-control-sm" value="{{ $item->max_pct }}" step="0.01" style="width:80px" required></td>
                                <td><input type="number" name="grade_point[]" class="form-control form-control-sm" value="{{ $item->grade_point }}" step="0.1" min="0" max="5" style="width:70px" required></td>
                                <td><input type="text" name="description[]" class="form-control form-control-sm" value="{{ $item->description ?? '' }}" style="width:140px"></td>
                                <td><button type="button" class="btn btn-sm btn-soft-danger remove-row"><i class="bi bi-x"></i></button></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <button type="button" id="addRow" class="btn btn-sm btn-soft-info mt-2"><i class="bi bi-plus me-1"></i> Add Grade</button>

            <div class="d-flex gap-2 mt-4">
                <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i> {{ $isEdit ? 'Update' : 'Save' }} Rule</button>
                <a href="{{ route('grading-rules.index') }}" class="btn btn-light">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.getElementById('addRow').addEventListener('click', function() {
    var tbody = document.querySelector('#gradesTable tbody');
    var row = document.createElement('tr');
    row.innerHTML = '<td><input type="text" name="grade_letter[]" class="form-control form-control-sm" style="width:60px" required></td>' +
        '<td><input type="number" name="min_pct[]" class="form-control form-control-sm" step="0.01" style="width:80px" required></td>' +
        '<td><input type="number" name="max_pct[]" class="form-control form-control-sm" step="0.01" style="width:80px" required></td>' +
        '<td><input type="number" name="grade_point[]" class="form-control form-control-sm" step="0.1" min="0" max="5" style="width:70px" required></td>' +
        '<td><input type="text" name="description[]" class="form-control form-control-sm" style="width:140px"></td>' +
        '<td><button type="button" class="btn btn-sm btn-soft-danger remove-row"><i class="bi bi-x"></i></button></td>';
    tbody.appendChild(row);
});
document.addEventListener('click', function(e) {
    if (e.target.closest('.remove-row')) {
        e.target.closest('tr').remove();
    }
});
</script>
@endpush
