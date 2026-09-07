@extends('layouts.app')

@section('title', 'Classes')
@section('content')

<div class="page-head">
    <div>
        <h1 class="page-title">Classes</h1>
        <div class="page-sub">Manage grade levels, capacity and class structure</div>
    </div>
    <a href="{{ route('classes.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Add Class</a>
</div>

<div class="filter-bar">
    <form method="GET" class="row g-2 align-items-end">
        <div class="col-md-6 col-lg-5">
            <label class="form-label">Search</label>
            <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Search by class name or code">
        </div>
        <div class="col-md-4 col-lg-3 d-flex gap-2">
            <button class="btn btn-soft-primary px-3"><i class="bi bi-search me-1"></i>Filter</button>
            @if(request()->has('q'))<a href="{{ route('classes.index') }}" class="btn btn-light px-3">Reset</a>@endif
        </div>
    </form>
</div>

<div class="row g-3">
    @forelse($classes as $class)
        <div class="col-md-6 col-xxl-4">
            <div class="sf-card h-100">
                <div class="card-body">
                    <div class="d-flex align-items-start gap-3">
                        <div class="stat-tile-1 stat-icon" style="margin-bottom:0"><i class="bi bi-easel2-fill"></i></div>
                        <div class="flex-grow-1">
                            <h5 class="fw-bold mb-0">{{ $class->name }}</h5>
                            <div class="text-soft fs-8">Code: <b class="text-dark">{{ $class->code }}</b> · Capacity: <b class="text-dark">{{ $class->capacity }}</b></div>
                        </div>
                        <div class="toolbar">
                            <a href="{{ route('classes.edit', $class) }}" class="btn btn-sm btn-soft-primary"><i class="bi bi-pencil"></i></a>
                            <form method="POST" action="{{ route('classes.destroy', $class) }}" data-confirm="Delete class {{ $class->name }}?">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-soft-danger"><i class="bi bi-trash3"></i></button>
                            </form>
                        </div>
                    </div>
                    @if($class->description)<div class="text-soft fs-8 mt-2">{{ \Illuminate\Support\Str::limit($class->description, 110) }}</div>@endif
                    <hr class="my-3">
                    <div class="d-flex justify-content-between text-center">
                        <div><div class="fw-bold text-dark fs-5">{{ $class->students_count }}</div><div class="text-soft fs-8">Students</div></div>
                        <div><div class="fw-bold text-dark fs-5">{{ $class->sections_count }}</div><div class="text-soft fs-8">Sections</div></div>
                        <div><div class="fw-bold text-dark fs-5">{{ $class->subjects_count }}</div><div class="text-soft fs-8">Subjects</div></div>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="sf-card"><div class="empty-state"><i class="bi bi-easel2"></i><div class="es-title">No classes found</div>Add your first class to build the academic structure.</div></div>
        </div>
    @endforelse
</div>
<div class="mt-3">{{ $classes->links() }}</div>
@endsection
