@extends('layouts.app')

@section('title', 'Result Sheet · '.$exam->name)
@section('content')

<div class="page-head">
    <div>
        <h1 class="page-title">Result Sheet</h1>
        <div class="page-sub">{{ $exam->name }} · {{ $exam->academicYear?->name }}</div>
    </div>
    <button onclick="window.print()" class="btn btn-primary"><i class="bi bi-printer me-1"></i>Print / Save PDF</button>
</div>

<div class="d-none d-print-block mb-3">
    <h4 class="fw-bold mb-0">{{ school_setting('school_name') }}</h4>
    <div class="text-soft">Result Sheet — {{ $exam->name }} · {{ $exam->schoolClass?->name ?: 'All classes' }}</div>
</div>

@if($students->isEmpty())
    <div class="sf-card"><div class="empty-state py-5"><i class="bi bi-journal-x"></i><div class="es-title">No results to show yet</div>Enter marks first — the sheet appears automatically.</div></div>
@else
    <div class="sf-card">
        <div class="table-responsive">
            <table class="table sf-table">
                <thead>
                    <tr>
                        <th style="min-width:200px">Student</th>
                        @foreach($subjects as $sid => $rows)<th class="text-center">{{ $rows->first()->subject->name }}</th>@endforeach
                        <th class="text-center">Total</th><th class="text-center">%</th><th class="text-center">Grade</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($students as $s)
                        <tr>
                            <td>
                                <span class="person-cell" style="min-width:0">
                                    <x-person-avatar :model="$s['student']" />
                                    <span class="info"><span class="nm">{{ $s['student']->name }}</span><span class="sm">Roll {{ $s['student']->roll }}</span></span>
                                </span>
                            </td>
                            @foreach($subjects as $sid => $rows)
                                @php $mark = $s['marks']->firstWhere('subject_id', $sid); @endphp
                                <td class="text-center">
                                    @if($mark)
                                        <span class="{{ $mark->grade === 'F' ? 'text-danger fw-bold' : 'text-dark' }}">{{ $mark->obtained_marks }}</span>
                                        <div class="fs-8 text-soft">{{ $mark->subject->full_marks }}</div>
                                    @else<span class="text-soft">—</span>@endif
                                </td>
                            @endforeach
                            <td class="text-center fw-bold text-dark">{{ $s['total'] }}/{{ $s['possible'] }}</td>
                            <td class="text-center"><b>{{ $s['pct'] }}%</b></td>
                            <td class="text-center"><span class="badge text-bg-{{ $s['grade'] === 'F' ? 'danger' : 'success' }}">{{ $s['grade'] }}</span></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="card-footer d-flex justify-content-between text-soft fs-8">
            <span>Generated {{ now()->format('d M Y, h:i A') }}</span>
            <span>{{ school_setting('signature_name') }}</span>
        </div>
    </div>
@endif
@endsection
