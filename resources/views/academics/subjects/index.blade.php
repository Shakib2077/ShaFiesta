@extends('layouts.app')

@section('title', 'Subjects')
@section('content')

<div class="page-head">
    <div>
        <h1 class="page-title">Subjects</h1>
        <div class="page-sub">Subjects taught per class with marking schemes</div>
    </div>
    <a href="{{ route('subjects.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Add Subject</a>
</div>

<div class="filter-bar">
    <form method="GET" class="row g-2 align-items-end">
        <div class="col-md-3">
            <x-select name="class_id" label="Class" :options="$classes->pluck('name', 'id')" value="{{ request('class_id') }}" placeholder="All classes" />
        </div>
        <div class="col-md-3">
            <x-select name="type" label="Type" :options="['theory' => 'Theory', 'practical' => 'Practical', 'theory_practical' => 'Theory + Practical']" value="{{ request('type') }}" placeholder="All types" />
        </div>
        <div class="col-md-4">
            <label class="form-label">Search</label>
            <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Subject name or code">
        </div>
        <div class="col-md-2 d-flex gap-2">
            <button class="btn btn-soft-primary px-3"><i class="bi bi-search"></i></button>
            @if(request()->hasAny(['class_id','type','q']))<a href="{{ route('subjects.index') }}" class="btn btn-light px-3">Reset</a>@endif
        </div>
    </form>
</div>

<div class="row g-3">
    @forelse($subjects as $subject)
        <div class="col-md-6 col-xxl-4">
            <div class="sf-card h-100">
                <div class="card-body">
                    <div class="d-flex align-items-start gap-3">
                        <div class="stat-tile-3 stat-icon" style="margin-bottom:0"><i class="bi bi-journal-bookmark-fill"></i></div>
                        <div class="flex-grow-1">
                            <h6 class="fw-bold mb-0">{{ $subject->name }} <span class="badge text-bg-light border ms-1">{{ $subject->code }}</span></h6>
                            <div class="text-soft fs-8">{{ $subject->schoolClass?->name }} · <span class="badge text-bg-info-subtle text-info-emphasis">{{ $subject->type_label }}</span></div>
                        </div>
                        <div class="toolbar">
                            <a href="{{ route('subjects.edit', $subject) }}" class="btn btn-sm btn-soft-primary"><i class="bi bi-pencil"></i></a>
                            <form method="POST" action="{{ route('subjects.destroy', $subject) }}" data-confirm="Delete subject {{ $subject->name }}?">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-soft-danger"><i class="bi bi-trash3"></i></button>
                            </form>
                        </div>
                    </div>
                    <div class="d-flex gap-3 mt-3 fs-8 flex-wrap">
                        <span class="text-soft">Full: <b class="text-dark">{{ $subject->full_marks }}</b></span>
                        <span class="text-soft">Pass: <b class="text-success">{{ $subject->pass_marks }}</b></span>
                        <span class="text-soft">Theory: <b class="text-dark">{{ $subject->theory_marks }}</b></span>
                        <span class="text-soft">Practical: <b class="text-dark">{{ $subject->practical_marks }}</b></span>
                        <span class="text-soft ms-auto">Teachers: <b class="text-dark">{{ $subject->teachers_count }}</b></span>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12"><div class="sf-card"><div class="empty-state"><i class="bi bi-journal-bookmark"></i><div class="es-title">No subjects found</div>Add subjects for each class with their marking scheme.</div></div></div>
    @endforelse
</div>
<div class="mt-3">{{ $subjects->links() }}</div>
@endsection
