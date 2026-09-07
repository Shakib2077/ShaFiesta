@extends('layouts.app')
@section('title', 'Result — '.$student->name)

@section('content')
<div class="page-head">
    <div>
        <h1 class="page-title">Result — {{ $student->name }}</h1>
        <p class="page-sub">{{ $student->student_id }} · {{ $student->full_class_name }}</p>
    </div>
    <div class="toolbar">
        <a href="{{ route('students.show', $student) }}" class="btn btn-soft-primary"><i class="bi bi-arrow-left me-1"></i> Back to Profile</a>
        @if($byExam->count())
            <a href="{{ route('results.report-card', ['student' => $student->id, 'exam_id' => $byExam->first()['exam']->id]) }}" class="btn btn-primary" target="_blank"><i class="bi bi-file-pdf me-1"></i> Report Card PDF</a>
        @endif
    </div>
</div>

@if($byExam->isEmpty())
    <div class="sf-card"><div class="card-body"><div class="empty-state"><i class="bi bi-journal-text"></i><div class="es-title">No results yet</div><p class="text-soft fs-8">Marks have not been entered for this student.</p></div></div></div>
@else
    @foreach($byExam as $examResult)
        <div class="sf-card mb-3">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-journal-text me-2"></i>{{ $examResult['exam']->name }}</span>
                <div class="d-flex gap-2 align-items-center">
                    <span class="badge text-bg-light">GPA: {{ $examResult['gpa'] }}</span>
                    <span class="badge text-bg-primary">{{ $examResult['grade'] }}</span>
                    <a href="{{ route('results.report-card', ['student' => $student->id, 'exam_id' => $examResult['exam']->id]) }}" class="btn btn-sm btn-soft-primary" target="_blank"><i class="bi bi-file-pdf"></i> PDF</a>
                </div>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table sf-table mb-0">
                        <thead><tr><th>Subject</th><th>Full Marks</th><th>Obtained</th><th>Percentage</th><th>Grade</th></tr></thead>
                        <tbody>
                            @foreach($examResult['marks'] as $m)
                                @php $pct = $m->subject->full_marks > 0 ? round($m->obtained_marks / $m->subject->full_marks * 100, 1) : 0; @endphp
                                <tr>
                                    <td class="fw-semibold">{{ $m->subject->name }}</td>
                                    <td>{{ $m->subject->full_marks }}</td>
                                    <td class="fw-bold">{{ $m->obtained_marks }}</td>
                                    <td>{{ $pct }}%</td>
                                    <td><span class="badge {{ $pct >= 50 ? 'text-bg-success' : ($pct >= 33 ? 'text-bg-warning' : 'text-bg-danger') }}">{{ $m->grade ?? \App\Support\Grade::letter($pct) }}</span></td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr class="fw-bold">
                                <td>Total</td>
                                <td>{{ $examResult['total_full'] }}</td>
                                <td>{{ $examResult['total_obtained'] }}</td>
                                <td>{{ $examResult['percentage'] }}%</td>
                                <td><span class="badge text-bg-primary">{{ $examResult['grade'] }}</span></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    @endforeach
@endif
@endsection
