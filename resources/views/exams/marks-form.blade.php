@extends('layouts.app')

@section('title', 'Enter Marks · '.$subject->name)
@section('content')

<div class="page-head">
    <div>
        <h1 class="page-title">Marks Entry</h1>
        <div class="page-sub">{{ $exam->name }} · {{ $subject->name }} ({{ $subject->schoolClass?->name }})</div>
    </div>
    <a href="{{ route('exams.entry') }}" class="btn btn-light border"><i class="bi bi-arrow-left me-1"></i>Change Exam / Subject</a>
</div>

<div class="filter-bar">
    <form method="GET" action="{{ route('exams.marks-form', $exam) }}" class="row g-2 align-items-end">
        <input type="hidden" name="subject_id" value="{{ $subject->id }}">
        <div class="col-md-4">
            <label class="form-label">Section</label>
            <select name="section_id" class="form-select" onchange="this.form.submit()">
                @foreach($sections as $s)<option value="{{ $s->id }}" @selected($sectionId === $s->id)>{{ $s->name }}</option>@endforeach
            </select>
        </div>
        <div class="col-md-8">
            <div class="alert alert-light border fs-8 mb-0 py-2">
                <i class="bi bi-info-circle text-primary me-1"></i>
                Full marks <b>{{ $subject->full_marks }}</b> · Pass marks <b>{{ $subject->pass_marks }}</b> · Values are clamped to full marks on save.
            </div>
        </div>
    </form>
</div>

<form method="POST" action="{{ route('exams.marks-save', $exam) }}" id="marks-form">
    @csrf
    <input type="hidden" name="subject_id" value="{{ $subject->id }}">
    <input type="hidden" name="section_id" value="{{ $sectionId }}">

    <div class="sf-card">
        <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
            <span><i class="bi bi-people me-2 text-primary"></i>{{ $students->count() }} student(s) · {{ $subject->schoolClass?->name }} — {{ $sections->firstWhere('id', $sectionId)?->name }}</span>
            <div class="toolbar">
                <span class="text-soft fs-8 d-none d-md-inline">{{ $existing->count() }} already saved</span>
                <button type="submit" class="btn btn-success"><i class="bi bi-save me-1"></i>Save All Marks</button>
            </div>
        </div>
        <div class="table-responsive">
            <table class="table sf-table">
                <thead><tr><th style="min-width:220px">Student</th><th class="text-center">Roll</th><th class="text-center">Saved</th><th style="min-width:190px">Marks ({{ $subject->full_marks }})</th><th class="text-center">Preview</th></tr></thead>
                <tbody>
                    @forelse($students as $student)
                        @php $row = $existing->get($student->id); @endphp
                        <tr>
                            <td>
                                <span class="person-cell" style="min-width:0">
                                    <x-person-avatar :model="$student" />
                                    <span class="info"><span class="nm">{{ $student->name }}</span><span class="sm">{{ $student->student_id }}</span></span>
                                </span>
                            </td>
                            <td class="text-center">{{ $student->roll ?: '—' }}</td>
                            <td class="text-center">@if($row)<span class="badge text-bg-success">✓</span>@else<span class="badge text-bg-light border">—</span>@endif</td>
                            <td>
                                <input type="number" name="marks[{{ $student->id }}][obtained]" min="0" max="{{ $subject->full_marks }}" step="0.5"
                                       class="form-control form-control-sm mark-input" value="{{ $row?->obtained_marks }}" placeholder="0 – {{ $subject->full_marks }}">
                            </td>
                            <td class="text-center">
                                @if($row)
                                    <span class="badge text-bg-{{ $row->grade === 'F' ? 'danger' : 'primary' }}">{{ $row->grade }}</span>
                                @else<span class="text-soft">—</span>@endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5"><div class="empty-state py-4"><i class="bi bi-inbox"></i><div class="es-title">No students in this section</div></div></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($students->count())
            <div class="card-footer text-end">
                <button type="submit" class="btn btn-success px-5"><i class="bi bi-save me-1"></i>Save All Marks</button>
            </div>
        @endif
    </div>
</form>
@endsection
