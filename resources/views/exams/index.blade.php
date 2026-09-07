@extends('layouts.app')

@section('title', 'Exams')
@section('content')

<div class="page-head">
    <div>
        <h1 class="page-title">Examinations</h1>
        <div class="page-sub">Scheduled exams and results</div>
    </div>
    <div class="toolbar">
        <a href="{{ route('exams.entry') }}" class="btn btn-light border"><i class="bi bi-pencil-square me-1"></i>Enter Marks</a>
        <a href="{{ route('exams.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Schedule Exam</a>
    </div>
</div>

<div class="filter-bar">
    <form method="GET" class="row g-2 align-items-end">
        <div class="col-md-3"><x-select name="class_id" label="Class" :options="$classes->pluck('name','id')" value="{{ request('class_id') }}" placeholder="All classes" /></div>
        <div class="col-md-3"><x-select name="status" label="Status" :options="['upcoming'=>'Upcoming','running'=>'Running','completed'=>'Completed']" value="{{ request('status') }}" placeholder="All statuses" /></div>
        <div class="col-md-3 d-flex gap-2"><button class="btn btn-soft-primary px-3"><i class="bi bi-search"></i></button>
            @if(request()->hasAny(['class_id','status']))<a href="{{ route('exams.index') }}" class="btn btn-light px-3">Reset</a>@endif
        </div>
    </form>
</div>

<div class="row g-3">
    @forelse($exams as $exam)
        <div class="col-md-6 col-xxl-4">
            <div class="sf-card h-100">
                <div class="card-body">
                    <div class="d-flex align-items-start justify-content-between gap-2">
                        <div class="d-flex align-items-center gap-3">
                            <span class="stat-tile-2 stat-icon" style="margin:0"><i class="bi bi-journal-check"></i></span>
                            <div>
                                <h6 class="fw-bold mb-0">{{ $exam->name }}</h6>
                                <div class="text-soft fs-8">{{ $exam->schoolClass?->name ?: 'All classes' }} · {{ $exam->academicYear?->name }}</div>
                            </div>
                        </div>
                        <span class="badge text-bg-{{ $exam->status_badge }}">{{ ucfirst($exam->status) }}</span>
                    </div>
                    <div class="d-flex justify-content-between mt-3 fs-8 text-soft">
                        <span><i class="bi bi-calendar-start me-1"></i>{{ school_date($exam->starts_on) }}</span>
                        <span><i class="bi bi-calendar-end me-1"></i>{{ school_date($exam->ends_on) }}</span>
                    </div>
                    @if($exam->marks_count > 0)
                        <div class="text-soft fs-8 mt-1"><i class="bi bi-award me-1"></i>{{ $exam->marks_count }} marks entered</div>
                    @endif
                    <hr class="my-3">
                    <div class="toolbar">
                        @if($exam->status !== 'completed')
                            <a href="{{ route('exams.entry') }}" class="btn btn-sm btn-soft-primary"><i class="bi bi-pencil-square me-1"></i>Enter Marks</a>
                        @endif
                        @if($exam->marks_count > 0)
                            <a href="{{ route('exams.result-sheet', $exam) }}" class="btn btn-sm btn-soft-success"><i class="bi bi-table me-1"></i>Result Sheet</a>
                        @endif
                        <div class="ms-auto toolbar">
                            <a href="{{ route('exams.edit', $exam) }}" class="btn btn-sm btn-light border"><i class="bi bi-pencil"></i></a>
                            <form method="POST" action="{{ route('exams.destroy', $exam) }}" data-confirm="Delete exam {{ $exam->name }} and all its marks?">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-soft-danger"><i class="bi bi-trash3"></i></button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12"><div class="sf-card"><div class="empty-state py-5"><i class="bi bi-journal-x"></i><div class="es-title">No exams scheduled</div>Schedule your first exam to start entering marks.</div></div></div>
    @endforelse
</div>
<div class="mt-3">{{ $exams->links() }}</div>
@endsection
