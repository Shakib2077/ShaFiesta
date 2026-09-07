@extends('layouts.app')

@section('title', 'Mark Attendance')
@section('content')

<div class="page-head">
    <div>
        <h1 class="page-title">Mark Attendance</h1>
        <div class="page-sub">Daily class attendance · fast marking on any device</div>
    </div>
    <span class="badge text-bg-light border fs-8 px-3 py-2"><i class="bi bi-calendar3 me-1"></i>{{ $date->format('l, d F Y') }}</span>
</div>

<div class="sf-card mb-4">
    <div class="card-header"><i class="bi bi-funnel me-2 text-primary"></i>Select class, section & date</div>
    <div class="card-body">
        <form method="GET" action="{{ route('attendance.mark') }}" class="row g-3 align-items-end">
            <div class="col-md-3">
                <label class="form-label">Academic year</label>
                <select name="academic_year_id" class="form-select">
                    @foreach($years as $y)
                        <option value="{{ $y->id }}" @selected(request('academic_year_id') == $y->id || ($y->is_active))>{{ $y->name }} {{ $y->is_active ? '(active)' : '' }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label required">Class</label>
                <select name="class_id" class="form-select" required data-depend="sec" data-source="{{ route('api.sections-of-class', ['schoolClass' => '__VALUE__']) }}">
                    <option value="">Select class…</option>
                    @foreach($classes as $c)<option value="{{ $c->id }}" @selected($classId === $c->id)>{{ $c->name }}</option>@endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label required">Section</label>
                <select name="section_id" data-target="sec" class="form-select" required>
                    <option value="">Select section…</option>
                    @foreach($sections as $s)<option value="{{ $s->id }}" @selected(request('section_id') == $s->id)>{{ $s->name }}</option>@endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label required">Date</label>
                <input type="date" name="date" value="{{ $date->format('Y-m-d') }}" max="{{ today()->format('Y-m-d') }}" class="form-control" required>
            </div>
            <div class="col-12 d-flex gap-2">
                <button class="btn btn-soft-primary px-4"><i class="bi bi-search me-1"></i>Load Students</button>
                <button type="submit" class="btn btn-light border" name="today" value="1" formaction="{{ route('attendance.mark') }}"><i class="bi bi-calendar-today me-1"></i>Today</button>
            </div>
        </form>
    </div>
</div>

@if($students->count())
    @php $already = $savedFor !== null; @endphp

    @if($already)
        <div class="alert alert-info d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div><i class="bi bi-pencil-square me-1"></i> Attendance for this date already exists — edit it below and re-save, or clear it first.</div>
            <form method="POST" action="{{ route('attendance.destroy', $date->toDateString()) }}">
                @csrf @method('DELETE')
                <input type="hidden" name="class_id" value="{{ $classId }}">
                <input type="hidden" name="section_id" value="{{ request('section_id') }}">
                <button class="btn btn-sm btn-soft-danger" data-confirm="Clear today's attendance for this section and re-mark from scratch?">Clear & Re-mark</button>
            </form>
        </div>
    @endif

    <form method="POST" action="{{ route('attendance.store') }}" id="attendance-form">
        @csrf
        <input type="hidden" name="date" value="{{ $date->format('Y-m-d') }}">
        <input type="hidden" name="class_id" value="{{ $classId }}">
        <input type="hidden" name="section_id" value="{{ request('section_id') }}">
        <input type="hidden" name="academic_year_id" value="{{ request('academic_year_id') }}">

        <div class="sf-card">
            <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
                <span><i class="bi bi-clipboard2-check me-2 text-primary"></i>{{ $students->first()->schoolClass?->name }} · {{ $students->first()->section?->name }} — {{ $students->count() }} student(s)</span>
                <div class="toolbar">
                    <span class="text-soft fs-8 d-none d-sm-inline">Mark all present first, then tap anyone absent</span>
                    <button type="button" class="btn btn-sm btn-soft-success" id="mark-all"><i class="bi bi-check-all me-1"></i>Mark All Present</button>
                </div>
            </div>
            <div class="card-body">
                @include('partials.attendance-legend', ['extra' => 'mb-3'])
                <div class="attn-grid mt-3" id="roster">
                    @foreach($students as $student)
                        @php
                            $st = $existing->has($student->id) ? $existing[$student->id]->status : 'present';
                            $chip = ['present' => 'p', 'absent' => 'a', 'late' => 'l', 'leave' => 'v'][$st];
                        @endphp
                        <div class="attn-chip chip-{{ $chip }}">
                            <span class="roll-no">{{ $student->roll ?: '—' }}</span>
                            <x-person-avatar :model="$student" />
                            <span class="me-auto">
                                <span class="nm d-block">{{ $student->name }}</span>
                                <span class="cls">{{ $student->student_id }}</span>
                            </span>
                            <span class="attn-seg">
                                <button type="button" class="btn-opt {{ $st === 'present' ? 'active-p' : '' }}" data-status="present" data-student="{{ $student->id }}" data-bs-toggle="tooltip" title="Present"><i class="bi bi-check-lg"></i></button>
                                <button type="button" class="btn-opt {{ $st === 'absent' ? 'active-a' : '' }}" data-status="absent" data-student="{{ $student->id }}" data-bs-toggle="tooltip" title="Absent"><i class="bi bi-x-lg"></i></button>
                                <button type="button" class="btn-opt {{ $st === 'late' ? 'active-l' : '' }}" data-status="late" data-student="{{ $student->id }}" data-bs-toggle="tooltip" title="Late"><i class="bi bi-clock"></i></button>
                                <button type="button" class="btn-opt {{ $st === 'leave' ? 'active-v' : '' }}" data-status="leave" data-student="{{ $student->id }}" data-bs-toggle="tooltip" title="Leave"><i class="bi bi-backpack"></i></button>
                            </span>
                            <input type="hidden" name="attendance[{{ $student->id }}]" value="{{ $st }}">
                        </div>
                    @endforeach
                </div>
            </div>
            <div class="card-footer d-flex justify-content-between align-items-center flex-wrap gap-2">
                <div class="col-md-4">
                    <input type="text" name="remarks" class="form-control form-control-sm" placeholder="Remarks for the day (optional)" value="{{ $existing->first()?->remarks }}">
                </div>
                <button type="submit" class="btn btn-primary px-5"><i class="bi bi-save me-1"></i>{{ $already ? 'Update Attendance' : 'Save Attendance' }}</button>
            </div>
        </div>
    </form>
@elseif($classId && request('section_id'))
    <div class="sf-card"><div class="empty-state py-5"><i class="bi bi-people"></i><div class="es-title">No active students in this class & section</div>Add students first or pick another section.</div></div>
@endif

@endsection

@push('scripts')
<script>
$(function () {
    // Status buttons
    $('.attn-seg .btn-opt').on('click', function () {
        var status = $(this).data('status');
        var studentId = $(this).data('student');
        window.SF.Attendance.set(studentId, status, this);
    });
    // Mark all present
    $('#mark-all').on('click', function () {
        $('#roster .attn-chip').each(function () {
            var $chip = $(this);
            var id = $chip.find('input[type="hidden"]').attr('name').match(/\d+/)[0];
            $chip.find('input[type="hidden"]').val('present');
            $chip.removeClass('chip-a chip-l chip-v').addClass('chip-p');
            $chip.find('.btn-opt').removeClass('active-a active-l active-v').addClass('active-p');
        });
    });
});
</script>
@endpush
