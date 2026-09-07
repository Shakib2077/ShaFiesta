@extends('layouts.app')

@section('title', 'Sections')
@section('content')

<div class="page-head">
    <div>
        <h1 class="page-title">Sections</h1>
        <div class="page-sub">Divide each class into sections with a class teacher</div>
    </div>
    <a href="{{ route('sections.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Add Section</a>
</div>

<div class="filter-bar">
    <form method="GET" class="row g-2 align-items-end">
        <div class="col-md-4">
            <x-select name="class_id" label="Class" :options="$classes->pluck('name', 'id')" value="{{ request('class_id') }}" placeholder="All classes" />
        </div>
        <div class="col-md-4">
            <label class="form-label">Search</label>
            <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Section name or class">
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button class="btn btn-soft-primary px-3"><i class="bi bi-search me-1"></i>Filter</button>
            @if(request()->hasAny(['class_id','q']))<a href="{{ route('sections.index') }}" class="btn btn-light px-3">Reset</a>@endif
        </div>
    </form>
</div>

<div class="sf-card">
    <div class="table-responsive">
        <table class="table sf-table">
            <thead><tr>
                <th>Section</th><th>Class</th><th>Room</th><th>Capacity</th><th>Class teacher</th><th>Students</th><th class="text-end">Actions</th>
            </tr></thead>
            <tbody>
                @forelse($sections as $section)
                    <tr>
                        <td><div class="fw-bold text-dark">{{ $section->name }}</div></td>
                        <td>{{ $section->schoolClass?->name ?? '—' }}</td>
                        <td>{{ $section->room ?: '—' }}</td>
                        <td>{{ $section->capacity }}</td>
                        <td>
                            @if($section->classTeacher)
                                <span class="person-cell" style="min-width:0">
                                    <x-person-avatar :model="$section->classTeacher" size="" />
                                    <span class="info"><span class="nm">{{ $section->classTeacher->name }}</span></span>
                                </span>
                            @else<span class="text-soft">Not assigned</span>@endif
                        </td>
                        <td><span class="badge text-bg-light border">{{ $section->students_count }}</span></td>
                        <td class="text-end">
                            <div class="toolbar justify-content-end">
                                <a href="{{ route('sections.edit', $section) }}" class="btn btn-sm btn-soft-primary"><i class="bi bi-pencil"></i></a>
                                <form method="POST" action="{{ route('sections.destroy', $section) }}" data-confirm="Delete section {{ $section->name }} of {{ $section->schoolClass?->name }}?">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-soft-danger"><i class="bi bi-trash3"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7"><div class="empty-state"><i class="bi bi-diagram-3"></i><div class="es-title">No sections yet</div>Create sections (A, B, C…) for each class.</div></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer py-2 px-3">{{ $sections->links() }}</div>
</div>
@endsection
