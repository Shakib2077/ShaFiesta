@extends('layouts.app')
@section('title', 'Bulk Operations Center')
@section('content')
<div class="page-head">
    <h1 class="page-title">Bulk Operations Center</h1>
    <p class="page-sub">Perform bulk actions across students, fees, attendance, marks, and more</p>
</div>

@if(session('success'))<div class="alert alert-success alert-dismissible fade show"><i class="bi bi-check-circle"></i> {{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>@endif
@if(session('error'))<div class="alert alert-danger alert-dismissible fade show"><i class="bi bi-exclamation-circle"></i> {{ session('error') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>@endif

<div class="row g-4">

    {{-- Bulk Student Import --}}
    <div class="col-md-6">
        <div class="sf-card p-4 h-100">
            <div class="d-flex align-items-center gap-2 mb-3">
                <div class="stat-tile-2 rounded-3 p-2"><i class="bi bi-upload"></i></div>
                <h5 class="fw-bold mb-0">Import Students</h5>
            </div>
            <p class="text-muted fs-8">Upload a CSV file with student data. Columns: name, student_id, gender, dob, phone, address, class_id, section_id</p>
            <a href="{{ route('import.template', 'students') }}" class="btn btn-outline-primary btn-sm mb-3"><i class="bi bi-download"></i> Download Template</a>
            <form action="{{ route('bulk.import-students') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="mb-3"><input type="file" name="csv" class="form-control form-control-sm" accept=".csv" required></div>
                <button class="btn btn-primary btn-sm"><i class="bi bi-upload"></i> Import Students</button>
            </form>
        </div>
    </div>

    {{-- Bulk Fee Assignment --}}
    <div class="col-md-6">
        <div class="sf-card p-4 h-100">
            <div class="d-flex align-items-center gap-2 mb-3">
                <div class="stat-tile-4 rounded-3 p-2"><i class="bi bi-cash-stack"></i></div>
                <h5 class="fw-bold mb-0">Assign Fee Structure</h5>
            </div>
            <p class="text-muted fs-8">Bulk assign a fee structure to all students in a class.</p>
            <form action="{{ route('bulk.fee-assign') }}" method="POST">
                @csrf
                <div class="row g-2">
                    <div class="col-6">
                        <select name="class_id" class="form-select form-select-sm" required>
                            <option value="">Select Class</option>
                            @foreach(\App\Models\SchoolClass::orderBy('name')->get() as $c)
                                <option value="{{ $c->id }}">{{ $c->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-6">
                        <select name="fee_structure_id" class="form-select form-select-sm" required>
                            <option value="">Select Fee Structure</option>
                            @foreach(\App\Models\FeeStructure::all() as $f)
                                <option value="{{ $f->id }}">{{ $f->name }} — {{ money($f->amount) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12"><button class="btn btn-warning btn-sm" onclick="return confirm('Assign fee to all students in this class?')"><i class="bi bi-cash-stack"></i> Assign Fees</button></div>
                </div>
            </form>
        </div>
    </div>

    {{-- Bulk Attendance --}}
    <div class="col-md-6">
        <div class="sf-card p-4 h-100">
            <div class="d-flex align-items-center gap-2 mb-3">
                <div class="stat-tile-6 rounded-3 p-2"><i class="bi bi-clipboard2-check"></i></div>
                <h5 class="fw-bold mb-0">Mark Bulk Attendance</h5>
            </div>
            <p class="text-muted fs-8">Mark all students in a section with the same status at once.</p>
            <form action="{{ route('bulk.attendance') }}" method="POST">
                @csrf
                <div class="row g-2">
                    <div class="col-6"><input type="date" name="date" class="form-control form-control-sm" value="{{ now()->format('Y-m-d') }}" required></div>
                    <div class="col-6">
                        <select name="status" class="form-select form-select-sm" required>
                            <option value="present">Present</option><option value="absent">Absent</option><option value="late">Late</option><option value="leave">Leave</option>
                        </select>
                    </div>
                    <div class="col-6">
                        <select name="class_id" class="form-select form-select-sm" required>
                            <option value="">Class</option>
                            @foreach(\App\Models\SchoolClass::orderBy('name')->get() as $c)
                                <option value="{{ $c->id }}">{{ $c->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-6">
                        <select name="section_id" class="form-select form-select-sm" required>
                            <option value="">Section</option>
                            @foreach(\App\Models\Section::orderBy('name')->get() as $s)
                                <option value="{{ $s->id }}">{{ $s->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12"><button class="btn btn-success btn-sm" onclick="return confirm('Mark all students with this status?')"><i class="bi bi-clipboard2-check"></i> Mark Attendance</button></div>
                </div>
            </form>
        </div>
    </div>

    {{-- Bulk Marks Import --}}
    <div class="col-md-6">
        <div class="sf-card p-4 h-100">
            <div class="d-flex align-items-center gap-2 mb-3">
                <div class="stat-tile-1 rounded-3 p-2"><i class="bi bi-pencil-square"></i></div>
                <h5 class="fw-bold mb-0">Import Marks (CSV)</h5>
            </div>
            <p class="text-muted fs-8">CSV columns: student_id, marks. Upload per exam and subject.</p>
            <a href="{{ route('import.template', 'marks') }}" class="btn btn-outline-primary btn-sm mb-3"><i class="bi bi-download"></i> Download Template</a>
            <form action="{{ route('bulk.import-marks') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="row g-2">
                    <div class="col-6">
                        <select name="exam_id" class="form-select form-select-sm" required>
                            <option value="">Exam</option>
                            @foreach(\App\Models\Exam::orderByDesc('starts_on')->get() as $e)
                                <option value="{{ $e->id }}">{{ $e->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-6">
                        <select name="subject_id" class="form-select form-select-sm" required>
                            <option value="">Subject</option>
                            @foreach(\App\Models\Subject::orderBy('name')->get() as $s)
                                <option value="{{ $s->id }}">{{ $s->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-8"><input type="file" name="csv" class="form-control form-control-sm" accept=".csv" required></div>
                    <div class="col-4"><button class="btn btn-primary btn-sm w-100"><i class="bi bi-upload"></i> Import</button></div>
                </div>
            </form>
        </div>
    </div>

    {{-- Bulk ID Cards --}}
    <div class="col-md-6">
        <div class="sf-card p-4 h-100">
            <div class="d-flex align-items-center gap-2 mb-3">
                <div class="stat-tile-5 rounded-3 p-2"><i class="bi bi-credit-card"></i></div>
                <h5 class="fw-bold mb-0">Bulk ID Card Generation</h5>
            </div>
            <p class="text-muted fs-8">Generate PDF ID cards for all students in a class or section.</p>
            <form action="{{ route('bulk.id-cards') }}" method="POST">
                @csrf
                <div class="row g-2">
                    <div class="col-6">
                        <select name="class_id" class="form-select form-select-sm">
                            <option value="">All Classes</option>
                            @foreach(\App\Models\SchoolClass::orderBy('name')->get() as $c)
                                <option value="{{ $c->id }}">{{ $c->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-6">
                        <select name="section_id" class="form-select form-select-sm">
                            <option value="">All Sections</option>
                            @foreach(\App\Models\Section::orderBy('name')->get() as $s)
                                <option value="{{ $s->id }}">{{ $s->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12"><button class="btn btn-info btn-sm"><i class="bi bi-download"></i> Generate PDF</button></div>
                </div>
            </form>
        </div>
    </div>

    {{-- Bulk Status Update --}}
    <div class="col-md-6">
        <div class="sf-card p-4 h-100">
            <div class="d-flex align-items-center gap-2 mb-3">
                <div class="stat-tile-3 rounded-3 p-2"><i class="bi bi-arrow-repeat"></i></div>
                <h5 class="fw-bold mb-0">Update Student Status</h5>
            </div>
            <p class="text-muted fs-8">Update status for selected students (inactive, transferred, graduated).</p>
            <form action="{{ route('bulk.status-update') }}" method="POST">
                @csrf
                @method('PATCH')
                <div class="row g-2">
                    <div class="col-8">
                        <select name="student_ids[]" class="form-select form-select-sm" multiple size="4" required>
                            @foreach(\App\Models\Student::orderBy('name')->get() as $s)
                                <option value="{{ $s->id }}">{{ $s->name }} ({{ $s->student_id }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-4">
                        <select name="status" class="form-select form-select-sm mb-2" required>
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                            <option value="transferred">Transferred</option>
                            <option value="graduated">Graduated</option>
                        </select>
                        <button class="btn btn-warning btn-sm w-100" onclick="return confirm('Update selected students?')"><i class="bi bi-arrow-repeat"></i> Update</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
