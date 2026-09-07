@extends('layouts.app')
@section('title', $title)
@section('content')
<div class="page-head"><div><h1 class="page-title">{{ $title }}</h1><p class="page-sub">{{ $marks->count() }} marks records</p></div><div class="toolbar"><a href="{{ route('reports.center') }}" class="btn btn-soft-primary"><i class="bi bi-arrow-left me-1"></i> Back</a><button onclick="window.print()" class="btn btn-soft-info"><i class="bi bi-printer me-1"></i> Print</button></div></div>
<div class="sf-card"><div class="card-body p-0"><div class="table-responsive"><table class="table sf-table mb-0">
    <thead><tr><th>Student</th><th>Exam</th><th>Subject</th><th>Full</th><th>Obtained</th><th>Grade</th></tr></thead>
    <tbody>@foreach($marks as $m)
        <tr><td class="fw-semibold">{{ $m->student?->name }}</td><td>{{ $m->exam?->name }}</td><td>{{ $m->subject?->name }}</td><td>{{ $m->subject?->full_marks }}</td><td class="fw-bold">{{ $m->obtained_marks }}</td><td><span class="badge text-bg-primary">{{ $m->grade }}</span></td></tr>
    @endforeach</tbody></table></div></div></div>
@endsection
