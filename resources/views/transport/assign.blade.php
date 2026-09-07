@extends('layouts.app')
@section('title', 'Assign Students — '.$bus->bus_number)
@section('content')
<div class="page-head"><div><h1 class="page-title">Assign Students — {{ $bus->bus_number }}</h1><p class="page-sub">Route: {{ $bus->route }}</p></div><a href="{{ route('transport.index') }}" class="btn btn-soft-primary"><i class="bi bi-arrow-left me-1"></i> Back</a></div>
<div class="row g-3">
    <div class="col-lg-5">
        <div class="sf-card"><div class="card-header"><i class="bi bi-people me-2"></i>Currently Assigned ({{ $bus->students->count() }})</div><div class="card-body p-0">
            @if($bus->students->isEmpty())<div class="empty-state py-3"><i class="bi bi-people"></i><div class="es-title">No students assigned</div></div>
            @else<div class="table-responsive"><table class="table sf-table mb-0"><tbody>
                @foreach($bus->students as $s)<tr><td>{{ $s->name }}</td><td>{{ $s->student_id }}</td><td><form method="POST" action="{{ route('transport.remove-student', [$bus, $s]) }}" class="d-inline">@csrf @method('DELETE')<button class="btn btn-sm btn-soft-danger"><i class="bi bi-x-lg"></i></button></form></td></tr>@endforeach
            </tbody></table></div>@endif
        </div></div>
    </div>
    <div class="col-lg-7">
        <div class="sf-card"><div class="card-header"><i class="bi bi-person-plus me-2"></i>Add Students</div><div class="card-body">
            @if($students->isEmpty())<div class="empty-state py-3"><i class="bi bi-people"></i><div class="es-title">All active students are already assigned</div></div>
            @else<form method="POST" action="{{ route('transport.assign.store', $bus) }}">@csrf
                <div class="table-responsive"><table class="table sf-table"><thead><tr><th><input type="checkbox" id="checkAll"></th><th>Student</th><th>ID</th><th>Class</th></tr></thead><tbody>
                    @foreach($students as $s)<tr><td><input type="checkbox" name="student_ids[]" value="{{ $s->id }}" class="stu-check"></td><td>{{ $s->name }}</td><td>{{ $s->student_id }}</td><td>{{ $s->full_class_name }}</td></tr>@endforeach
                </tbody></table></div>
                <button class="btn btn-primary mt-2"><i class="bi bi-check-lg me-1"></i> Assign Selected</button>
            </form>@endif
        </div></div>
    </div>
</div>
@endsection
@push('scripts')
<script>document.getElementById('checkAll')?.addEventListener('change',function(){document.querySelectorAll('.stu-check').forEach(c=>c.checked=this.checked)});</script>
@endpush
