@extends('layouts.app')
@section('title', 'Class Routine')

@section('content')
<div class="page-head">
    <div>
        <h1 class="page-title">Class Routine</h1>
        <p class="page-sub">Weekly timetable view</p>
    </div>
    <div class="toolbar">
        <a href="{{ route('routines.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i> Add Slot</a>
        <form method="GET" action="{{ route('routines.print') }}" target="_blank" class="d-inline">
            @csrf
            <input type="hidden" name="academic_year_id" value="{{ $academicYearId }}">
            <input type="hidden" name="class_id" value="{{ $classId }}">
            <input type="hidden" name="section_id" value="{{ $sectionId }}">
            <button type="submit" class="btn btn-soft-info"><i class="bi bi-printer me-1"></i> Print</button>
        </form>
    </div>
</div>

{{-- Filters --}}
<div class="filter-bar">
    <form method="GET" class="d-flex align-items-end gap-2 flex-wrap">
        <div>
            <label class="form-label fs-8 mb-1">Academic Year</label>
            <select name="academic_year_id" class="form-select form-select-sm" style="min-width:150px">
                @foreach($academicYears as $ay)
                    <option value="{{ $ay->id }}" {{ $ay->id == $academicYearId ? 'selected' : '' }}>{{ $ay->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="form-label fs-8 mb-1">Class</label>
            <select name="class_id" class="form-select form-select-sm" style="min-width:120px" data-depend="section-filter" data-source="{{ route('api.sections-of-class', '__VALUE__') }}">
                <option value="">All</option>
                @foreach($classes as $c)
                    <option value="{{ $c->id }}" {{ $c->id == $classId ? 'selected' : '' }}>{{ $c->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="form-label fs-8 mb-1">Section</label>
            <select name="section_id" class="form-select form-select-sm" data-target="section-filter" style="min-width:120px">
                <option value="">All</option>
                @foreach($sections as $s)
                    <option value="{{ $s->id }}" {{ $s->id == $sectionId ? 'selected' : '' }}>{{ $s->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="form-label fs-8 mb-1">Teacher</label>
            <select name="teacher_id" class="form-select form-select-sm" style="min-width:140px">
                <option value="">All</option>
                @foreach($teachers as $t)
                    <option value="{{ $t->id }}" {{ $t->id == $teacherId ? 'selected' : '' }}>{{ $t->name }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="btn btn-sm btn-primary"><i class="bi bi-funnel me-1"></i> Filter</button>
    </form>
</div>

{{-- Weekly Timetable --}}
<div class="sf-card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table sf-table mb-0">
                <thead>
                    <tr>
                        <th style="width:80px">Day</th>
                        <th>Time</th>
                        <th>Subject</th>
                        <th>Teacher</th>
                        <th>Room</th>
                        <th style="width:80px">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($weekGrid as $day => $slots)
                        @if($slots->isEmpty())
                            <tr>
                                <td class="fw-bold text-primary" rowspan="1">{{ $day }}</td>
                                <td colspan="5" class="text-soft fst-italic fs-8">No classes scheduled</td>
                            </tr>
                        @else
                            @foreach($slots as $i => $slot)
                                <tr>
                                    @if($i === 0)
                                        <td class="fw-bold text-primary align-middle" rowspan="{{ $slots->count() }}">{{ $day }}</td>
                                    @endif
                                    <td>
                                        <span class="badge text-bg-light">{{ $slot->start_time }} — {{ $slot->end_time }}</span>
                                    </td>
                                    <td>
                                        <div class="fw-semibold">{{ $slot->subject->name ?? '—' }}</div>
                                        <div class="fs-8 text-soft">{{ $slot->subject->code ?? '' }}</div>
                                    </td>
                                    <td>{{ $slot->teacher->name ?? '—' }}</td>
                                    <td>{{ $slot->room ?? '—' }}</td>
                                    <td>
                                        <div class="toolbar">
                                            <a href="{{ route('routines.edit', $slot) }}" class="btn btn-sm btn-soft-primary" title="Edit"><i class="bi bi-pencil"></i></a>
                                            <form method="POST" action="{{ route('routines.duplicate', $slot) }}" class="d-inline">@csrf<button type="submit" class="btn btn-sm btn-soft-info" title="Duplicate"><i class="bi bi-copy"></i></button></form>
                                            <form method="POST" action="{{ route('routines.destroy', $slot) }}" class="d-inline" data-confirm="Delete this routine slot?">@csrf @method('DELETE')<button type="submit" class="btn btn-sm btn-soft-danger" title="Delete"><i class="bi bi-trash3"></i></button></form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        @endif
                    @empty
                        <tr><td colspan="6" class="text-center text-soft py-5"><i class="bi bi-calendar3 d-block mb-2" style="font-size:2rem"></i>No routine configured. Select a class & section above.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
