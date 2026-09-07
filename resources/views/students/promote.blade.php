@extends('layouts.app')

@section('title', 'Promote Students')
@section('content')

<div class="page-head">
    <div>
        <h1 class="page-title">Bulk Promotion</h1>
        <div class="page-sub">Move a whole class & section to the next level in one transaction</div>
    </div>
    <a href="{{ route('students.index') }}" class="btn btn-light border"><i class="bi bi-arrow-left me-1"></i>All Students</a>
</div>

<div class="sf-card mb-4">
    <div class="card-header"><i class="bi bi-funnel me-2 text-primary"></i>Step 1 — Choose source & target</div>
    <div class="card-body">
        <form method="GET" action="{{ route('students.promote') }}" class="row g-3 align-items-end">
            <div class="col-md-2">
                <label class="form-label">Academic year</label>
                <select name="year" class="form-select">
                    @php $currentYear = current_academic_year(); @endphp
                    @foreach(\App\Models\AcademicYear::orderByDesc('start_date')->get() as $y)
                        <option value="{{ $y->id }}" @selected(request('year') == $y->id || $currentYear?->id == $y->id)>{{ $y->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label required">Current class</label>
                <select name="from_class_id" class="form-select" required data-depend="sec" data-source="{{ route('api.sections-of-class', ['schoolClass' => '__VALUE__']) }}">
                    <option value="">Select class…</option>
                    @foreach($classes as $c)<option value="{{ $c->id }}" @selected(request('from_class_id') == $c->id)>{{ $c->name }}</option>@endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label required">Current section</label>
                <select name="from_section_id" id="from-section" data-target="sec" class="form-select" required>
                    <option value="">Select section…</option>
                    @foreach($sections as $s)<option value="{{ $s->id }}" @selected(request('from_section_id') == $s->id)>{{ $s->name }}</option>@endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label required">Target class</label>
                <select name="to_class_id" class="form-select" required>
                    <option value="">Select…</option>
                    @foreach($classes as $c)<option value="{{ $c->id }}" @selected(request('to_class_id') == $c->id)>{{ $c->name }}</option>@endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label required">Target section</label>
                <select name="to_section_id" class="form-select" required>
                    <option value="">Select…</option>
                    @foreach(\App\Models\Section::all() as $s)<option value="{{ $s->id }}" @selected(request('to_section_id') == $s->id)>{{ $s->schoolClass?->name }} — {{ $s->name }}</option>@endforeach
                </select>
            </div>
            <div class="col-12">
                <button class="btn btn-primary px-4"><i class="bi bi-search me-1"></i>Show Candidates</button>
            </div>
        </form>
    </div>
</div>

@if($fromClass && $fromSection)
    <form method="POST" action="{{ route('students.promote.store') }}" id="promote-form">
        @csrf
        <input type="hidden" name="academic_year_id" value="{{ request('year') }}">
        <input type="hidden" name="from_class_id" value="{{ $fromClass->id }}">
        <input type="hidden" name="from_section_id" value="{{ $fromSection->id }}">
        <input type="hidden" name="to_class_id" value="{{ request('to_class_id') }}">
        <input type="hidden" name="to_section_id" value="{{ request('to_section_id') }}">

        <div class="sf-card">
            <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
                <span><i class="bi bi-person-check me-2 text-primary"></i>Step 2 — Select students</span>
                <span class="badge text-bg-light border">{{ $fromClass->name }} · {{ $fromSection->name }} → {{ \App\Models\SchoolClass::find(request('to_class_id'))?->name }} · {{ \App\Models\Section::find(request('to_section_id'))?->name }}</span>
            </div>
            <div class="card-body">
                @if($candidates->isEmpty())
                    <div class="empty-state py-4"><i class="bi bi-people"></i><div class="es-title">No promotable students found</div>There are no active students in the selected class & section.</div>
                @else
                    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
                        <div class="toolbar">
                            <button type="button" class="btn btn-sm btn-soft-primary" id="select-all">Select all ({{ $candidates->count() }})</button>
                            <button type="button" class="btn btn-sm btn-light border" id="select-none">Clear</button>
                        </div>
                        <span class="text-soft fs-8" id="count-label">0 of {{ $candidates->count() }} selected</span>
                    </div>
                    <div class="row g-2" style="max-height:420px;overflow-y:auto">
                        @foreach($candidates as $student)
                            <div class="col-md-6 col-xl-4">
                                <label class="attn-chip w-100 cursor-pointer" style="align-items:center">
                                    <input type="checkbox" name="student_ids[]" value="{{ $student->id }}" class="form-check-input mt-0 flex-shrink-0">
                                    <x-person-avatar :model="$student" />
                                    <span>
                                        <span class="nm d-block">{{ $student->name }}</span>
                                        <span class="cls">{{ $student->student_id }} · Roll {{ $student->roll ?: '—' }}</span>
                                    </span>
                                </label>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
            @if($candidates->isNotEmpty())
                <div class="card-footer d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <div class="col-md-5">
                        <input type="text" name="note" class="form-control form-control-sm" placeholder="Promotion note (e.g. Passed annual exam)">
                    </div>
                    <button type="submit" class="btn btn-success px-4" data-confirm="Promote the selected students now? This runs inside a database transaction and records full history.">
                        <i class="bi bi-arrow-up-circle me-1"></i>Promote Selected Students
                    </button>
                </div>
            @endif
        </div>
    </form>
@endif
@endsection

@push('scripts')
<script>
$(function () {
    var $boxes = $('#promote-form input[name="student_ids[]"]');
    function updateCount() { $('#count-label').text($boxes.filter(':checked').length + ' of ' + $boxes.length + ' selected'); }
    $boxes.on('change', updateCount);
    $('#select-all').on('click', function () { $boxes.prop('checked', true); updateCount(); });
    $('#select-none').on('click', function () { $boxes.prop('checked', false); updateCount(); });
});
</script>
@endpush
