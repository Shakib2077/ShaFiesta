@extends('layouts.app')

@section('title', $teacher->name)
@section('content')

<div class="page-head">
    <div>
        <h1 class="page-title">{{ $teacher->name }}</h1>
        <div class="page-sub">{{ $teacher->teacher_id }} · {{ $teacher->designation ?: 'Teacher' }}</div>
    </div>
    <div class="toolbar">
        <a href="{{ route('teachers.index') }}" class="btn btn-light border"><i class="bi bi-arrow-left me-1"></i>Back</a>
        <a href="{{ route('teachers.edit', $teacher) }}" class="btn btn-soft-primary"><i class="bi bi-pencil me-1"></i>Edit</a>
        <span class="badge text-bg-{{ $teacher->status_badge }} fs-7 px-3 py-2">{{ ucwords(str_replace('_', ' ', $teacher->status)) }}</span>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-4">
        <div class="sf-card">
            <div class="card-body text-center p-4">
                <x-person-avatar :model="$teacher" size="xl" />
                <h4 class="fw-bold mb-0 mt-2">{{ $teacher->name }}</h4>
                <div class="text-soft">{{ $teacher->designation ?: 'Teacher' }}</div>
                <div class="d-flex justify-content-center gap-2 mt-2 flex-wrap">
                    <span class="badge text-bg-light border">{{ $teacher->teacher_id }}</span>
                    @if($teacher->status === 'active')<span class="badge text-bg-success"><i class="bi bi-check-circle me-1"></i>Active</span>@endif
                </div>
                <hr>
                <div class="info-list text-start">
                    <div><span class="k">Email</span><span class="v">{{ $teacher->email ?: '—' }}</span></div>
                    <div><span class="k">Phone</span><span class="v">{{ $teacher->phone ?: '—' }}</span></div>
                    <div><span class="k">Date of birth</span><span class="v">{{ school_date($teacher->dob) }}</span></div>
                    <div><span class="k">Joining date</span><span class="v">{{ school_date($teacher->joining_date) }}</span></div>
                    <div><span class="k">Qualification</span><span class="v">{{ $teacher->qualification ?: '—' }}</span></div>
                    <div><span class="k">Address</span><span class="v">{{ $teacher->address ?: '—' }}</span></div>
                </div>
            </div>
        </div>

        <div class="sf-card mt-4">
            <div class="card-header"><i class="bi bi-cash-coin me-2 text-primary"></i>Salary Information</div>
            <div class="card-body py-2">
                <div class="d-flex justify-content-between py-2 border-bottom"><span class="text-soft">Monthly salary</span><b class="text-dark">{{ money($teacher->salary) }}</b></div>
                <div class="d-flex justify-content-between py-2 border-bottom"><span class="text-soft">Annual (est.)</span><b class="text-dark">{{ money($teacher->salary * 12) }}</b></div>
                <div class="d-flex justify-content-between py-2"><span class="text-soft">Pay scale</span><b class="text-dark">Monthly</b></div>
            </div>
        </div>

        <div class="sf-card mt-4">
            <div class="card-header"><i class="bi bi-clipboard2-pulse me-2 text-primary"></i>Attendance Watch <span class="fs-8 text-soft">(assigned classes)</span></div>
            <div class="card-body py-2">
                @if($flagged->count())
                    <div class="text-soft fs-8 mb-2">{{ $flagged->count() }} student(s) below the {{ $threshold }}% threshold in the last 30 days:</div>
                    @foreach($flagged as $s)
                        <div class="d-flex justify-content-between py-1 border-bottom fs-8">
                            <span>{{ $s->name }}</span>
                            <a href="{{ route('attendance.reports.student', ['student_id' => $s->id]) }}" class="fw-semibold text-danger text-decoration-none">View report</a>
                        </div>
                    @endforeach
                @else
                    <div class="text-soft fs-8 py-1">
                        <i class="bi bi-check-circle text-success me-1"></i>
                        No students below the attendance threshold in this teacher's classes.
                    </div>
                @endif
                <a href="{{ route('attendance.analytics') }}" class="btn btn-sm btn-soft-primary w-100 mt-2"><i class="bi bi-graph-up-arrow me-1"></i>Open Analytics</a>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="sf-card">
            <div class="card-header pb-0 border-0">
                <ul class="nav sf-tabs" id="teacherTabs" role="tablist">
                    <li><button class="nav-link active" data-bs-toggle="tab" data-bs-target="#t-assign" type="button"><i class="bi bi-easel me-1"></i>Assigned Classes & Subjects</button></li>
                    <li><button class="nav-link" data-bs-toggle="tab" data-bs-target="#t-docs" type="button"><i class="bi bi-folder2-open me-1"></i>Documents <span class="badge text-bg-secondary">{{ $teacher->documents->count() }}</span></button></li>
                </ul>
            </div>
            <div class="card-body">
                <div class="tab-content">
                    <div class="tab-pane fade show active" id="t-assign">
                        <div class="row g-3">
                            @forelse($teacher->classes as $class)
                                <div class="col-md-6">
                                    <div class="border rounded-3 p-3 h-100">
                                        <div class="d-flex align-items-center gap-2 mb-2">
                                            <span class="stat-tile-1 stat-icon" style="width:38px;height:38px;font-size:1rem;margin:0"><i class="bi bi-easel2-fill"></i></span>
                                            <div><div class="fw-bold">{{ $class->name }}</div>
                                                <div class="text-soft fs-8">{{ $class->students()->count() }} students · {{ $class->subjects()->count() }} subjects</div>
                                            </div>
                                        </div>
                                        @php($classSubjects = $teacher->subjects->where('class_id', $class->id))
                                        @if($classSubjects->count())
                                            <div class="d-flex gap-1 flex-wrap">
                                                @foreach($classSubjects as $s)
                                                    <span class="badge text-bg-primary-subtle text-primary-emphasis border">{{ $s->name }}</span>
                                                @endforeach
                                            </div>
                                        @endif
                                        @if($teacher->classTeacherSections->where('class_id', $class->id)->count())
                                            <div class="text-soft fs-8 mt-2"><i class="bi bi-person-check me-1 text-success"></i>Class teacher of
                                                {{ $teacher->classTeacherSections->where('class_id', $class->id)->pluck('name')->join(', ') }}
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            @empty
                                <div class="col-12"><div class="empty-state py-4"><i class="bi bi-easel"></i><div class="es-title">No class assignments yet</div>Assign classes and subjects when editing this teacher.</div></div>
                            @endforelse
                        </div>
                    </div>
                    <div class="tab-pane fade" id="t-docs">
                        @include('partials.document-uploader', ['owner' => $teacher, 'uploadRoute' => 'teachers.documents.store', 'destroyRoute' => 'teachers.documents.destroy'])
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
