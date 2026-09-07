@extends('layouts.app')

@section('title', 'Enter Marks')
@section('content')

<div class="page-head">
    <div><h1 class="page-title">Enter Marks</h1><div class="page-sub">Pick an exam, subject and section to open the marks grid</div></div>
</div>

<div class="sf-card">
    <div class="card-body">
        @if($exams->isEmpty())
            <div class="empty-state py-5"><i class="bi bi-journal-x"></i><div class="es-title">No running or completed exams</div><a href="{{ route('exams.create') }}">Schedule an exam first</a>, then enter marks here.</div>
        @else
            <form method="GET" id="entry-form" action="{{ $exams->first()->id ? route('exams.marks-form', $exams->first()) : '#' }}" class="row g-3">
                @php $firstExam = $exams->first(); @endphp
                <div class="col-md-4">
                    <label class="form-label required">Exam</label>
                    <select name="exam" id="e-exam" class="form-select" required onchange="location = '/exams/' + this.value + '/marks?subject_id=' + $('#e-subject').val() + '&section_id=' + $('#e-section').val()">
                        @foreach($exams as $ex)<option value="{{ $ex->id }}">{{ $ex->name }} ({{ $ex->schoolClass?->name ?: 'All classes' }})</option>@endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Class</label>
                    <select class="form-select" id="e-class" data-depend="subj" data-source="{{ route('api.subjects-of-class', ['schoolClass' => '__VALUE__']) }}">
                        <option value="">Whole school / all subjects</option>
                        @foreach($classes as $c)<option value="{{ $c->id }}">{{ $c->name }}</option>@endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Subject</label>
                    <select name="subject_id" id="e-subject" data-target="subj" class="form-select" required>
                        <option value="">Select subject…</option>
                        @foreach($subjects as $s)<option value="{{ $s->id }}">{{ $s->schoolClass?->name }} — {{ $s->name }}</option>@endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Section</label>
                    <select name="section_id" id="e-section" class="form-select">
                        <option value="">All sections</option>
                        @foreach($sections as $s)<option value="{{ $s->id }}">{{ $s->schoolClass?->name }} — {{ $s->name }}</option>@endforeach
                    </select>
                </div>
                <div class="col-12">
                    <button class="btn btn-primary px-5" type="submit"><i class="bi bi-table me-1"></i>Open Marks Grid</button>
                    <div class="form-text mt-2">The grid shows each student's saved marks — enter or update, then save all at once.</div>
                </div>
            </form>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script>
$(function () {
    $('#entry-form').on('submit', function (e) {
        e.preventDefault();
        var examId = $('#e-exam').val();
        var subjectId = $('#e-subject').val();
        var sectionId = $('#e-section').val() || '';
        if (!examId || !subjectId) { window.SF.toast('Choose an exam and a subject first.', 'warning'); return; }
        window.location = '/exams/' + examId + '/marks?subject_id=' + subjectId + '&section_id=' + sectionId;
    });
});
</script>
@endpush
