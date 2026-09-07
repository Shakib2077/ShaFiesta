@extends('layouts.app')

@section('title', $student->name)
@section('content')

<div class="page-head">
    <div>
        <h1 class="page-title">Student Profile</h1>
        <div class="page-sub">{{ $student->student_id }} · {{ $student->full_class_name ?: 'Not placed yet' }}</div>
    </div>
    <div class="toolbar">
        <a href="{{ route('students.index') }}" class="btn btn-light border"><i class="bi bi-arrow-left me-1"></i>Directory</a>
        <a href="{{ route('students.edit', $student) }}" class="btn btn-soft-primary"><i class="bi bi-pencil me-1"></i>Edit</a>
        <a href="{{ route('students.id-card', $student) }}" target="_blank" class="btn btn-primary"><i class="bi bi-credit-card-2-front me-1"></i>ID Card</a>
    </div>
</div>

<div class="row g-4">
    {{-- Left column — identity + quick actions --}}
    <div class="col-lg-3">
        <div class="sf-card">
            <div class="card-body text-center p-4">
                <x-person-avatar :model="$student" size="xl" />
                <h4 class="fw-bold mt-3 mb-0">{{ $student->name }}</h4>
                <div class="text-soft fs-7">{{ $student->student_id }}</div>
                <div class="mt-2">
                    <span class="badge text-bg-{{ $student->status_badge }} px-3 py-2">{{ ucfirst($student->status) }}</span>
                </div>
                <hr>
                <div class="info-list text-start fs-7">
                    <div><span class="k" style="width:110px;flex-basis:110px">Class</span><span class="v">{{ $student->schoolClass?->name ?: '—' }}</span></div>
                    <div><span class="k" style="width:110px;flex-basis:110px">Section</span><span class="v">{{ $student->section?->name ?: '—' }}</span></div>
                    <div><span class="k" style="width:110px;flex-basis:110px">Roll</span><span class="v">{{ $student->roll ?: '—' }}</span></div>
                    <div><span class="k" style="width:110px;flex-basis:110px">Session</span><span class="v">{{ $student->academicYear?->name ?: '—' }}</span></div>
                    <div><span class="k" style="width:110px;flex-basis:110px">Blood</span><span class="v">{{ $student->blood_group ?: '—' }}</span></div>
                    <div><span class="k" style="width:110px;flex-basis:110px">Admitted</span><span class="v">{{ school_date($student->admission_date) }}</span></div>
                </div>
            </div>
        </div>

        <div class="sf-card mt-4 p-2">
            <div class="d-grid gap-1 p-2">
                <a href="{{ route('students.id-card', $student) }}" target="_blank" class="btn btn-light border text-start"><i class="bi bi-printer me-2 text-primary"></i>Print ID Card</a>
                <a href="{{ route('students.id-card.pdf', $student) }}" class="btn btn-light border text-start"><i class="bi bi-file-earmark-pdf me-2 text-danger"></i>Download ID Card (PDF)</a>
                <a href="{{ route('students.promote', ['from_class_id' => $student->class_id, 'from_section_id' => $student->section_id]) }}" class="btn btn-light border text-start"><i class="bi bi-arrow-up-circle me-2 text-success"></i>Promote Class</a>
            </div>
        </div>

        <div class="sf-card mt-4">
            <div class="card-header py-2 fs-7"><i class="bi bi-arrow-left-right me-2 text-primary"></i>Quick Status</div>
            <div class="card-body">
                <form method="POST" action="{{ route('students.status', $student) }}">
                    @csrf
                    <select name="status" class="form-select mb-2 fs-7">
                        @foreach(\App\Models\Student::STATUSES as $st)
                            <option value="{{ $st }}" @selected($st === $student->status)>{{ ucfirst($st) }}</option>
                        @endforeach
                    </select>
                    <input type="text" name="note" class="form-control mb-2 fs-7" placeholder="Note (recorded in history)">
                    <button class="btn btn-sm btn-soft-primary w-100">Change Status</button>
                </form>
            </div>
        </div>
    </div>

    {{-- Right column — tabs --}}
    <div class="col-lg-9">
        <div class="sf-card">
            <div class="card-header pb-0 border-0 pt-3 px-3">
                <ul class="nav sf-tabs" id="studentTabs" role="tablist">
                    @foreach([
                        ['id' => 'overview', 'label' => 'Overview', 'icon' => 'bi-person-vcard'],
                        ['id' => 'attendance', 'label' => 'Attendance', 'icon' => 'bi-clipboard-check'],
                        ['id' => 'results', 'label' => 'Results', 'icon' => 'bi-trophy'],
                        ['id' => 'fees', 'label' => 'Fees', 'icon' => 'bi-cash-coin'],
                        ['id' => 'documents', 'label' => 'Documents', 'icon' => 'bi-folder2-open'],
                        ['id' => 'promotion', 'label' => 'Promotion', 'icon' => 'bi-arrow-up-right-circle'],
                        ['id' => 'activity', 'label' => 'Activity', 'icon' => 'bi-activity'],
                    ] as $tab)
                        <li class="nav-item"><button class="nav-link {{ $loop->first ? 'active' : '' }}" data-bs-toggle="tab" data-bs-target="#tab-{{ $tab['id'] }}" type="button"><i class="bi {{ $tab['icon'] }} me-1"></i>{{ $tab['label'] }}</button></li>
                    @endforeach
                </ul>
            </div>
            <div class="card-body">
                <div class="tab-content">
                    {{-- OVERVIEW --}}
                    <div class="tab-pane fade show active" id="tab-overview">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <h6 class="fw-bold fs-8 text-uppercase ls-1 text-soft mb-2">Contact & Demographics</h6>
                                <div class="info-list">
                                    <div><span class="k">Gender</span><span class="v">{{ ucfirst($student->gender) }}</span></div>
                                    <div><span class="k">Date of birth</span><span class="v">{{ school_date($student->dob) }} <span class="text-soft fs-8">({{ $student->age ?: '—' }} yrs)</span></span></div>
                                    <div><span class="k">Religion</span><span class="v">{{ $student->religion ?: '—' }}</span></div>
                                    <div><span class="k">Phone</span><span class="v">{{ $student->phone ?: '—' }}</span></div>
                                    <div><span class="k">Emergency</span><span class="v">{{ $student->emergency_contact ?: '—' }}</span></div>
                                    <div><span class="k">Address</span><span class="v">{{ $student->address ?: '—' }}</span></div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <h6 class="fw-bold fs-8 text-uppercase ls-1 text-soft mb-2">Academics</h6>
                                <div class="info-list">
                                    <div><span class="k">Admission no.</span><span class="v">{{ $student->admission_number }}</span></div>
                                    <div><span class="k">Previous school</span><span class="v">{{ $student->previous_school ?: '—' }}</span></div>
                                    <div><span class="k">Documents</span><span class="v">{{ $student->documents->count() }} file(s)</span></div>
                                    <div><span class="k">Activities</span><span class="v">{{ $student->activities->count() }} event(s)</span></div>
                                </div>
                                <div class="alert alert-light border fs-8 mt-3 mb-0 py-2">
                                    <i class="bi bi-shield-check text-success me-1"></i>
                                    QR-enabled ID card available — scan to open this secure profile (admin access only).
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- ATTENDANCE --}}
                    <div class="tab-pane fade" id="tab-attendance">
                        @php
                            $totalDays = $attSummary->total ?? 0;
                            $presentDays = ($attSummary->present ?? 0) + ($attSummary->late ?? 0);
                            $attPct = $totalDays ? round($presentDays / $totalDays * 100, 1) : 0;
                        @endphp
                        <div class="row g-3 mb-3">
                            <div class="col-6 col-md-3"><div class="summary-pill"><span class="sp-ic stat-tile-1"><i class="bi bi-calendar-check"></i></span><div><div class="sp-v">{{ $totalDays }}</div><div class="sp-l">Days (30)</div></div></div></div>
                            <div class="col-6 col-md-3"><div class="summary-pill"><span class="sp-ic stat-tile-4"><i class="bi bi-emoji-smile"></i></span><div><div class="sp-v">{{ $attPct }}%</div><div class="sp-l">Attendance</div></div></div></div>
                            <div class="col-6 col-md-3"><div class="summary-pill"><span class="sp-ic stat-tile-6"><i class="bi bi-check-circle"></i></span><div><div class="sp-v">{{ $presentDays }}</div><div class="sp-l">Present/Late</div></div></div></div>
                            <div class="col-6 col-md-3"><div class="summary-pill"><span class="sp-ic stat-tile-5"><i class="bi bi-x-circle"></i></span><div><div class="sp-v">{{ $attSummary->absent ?? 0 }}</div><div class="sp-l">Absent</div></div></div></div>
                        </div>
                        @if($attPct > 0 && $attPct < (int) school_setting('attendance_threshold', 75))
                            <div class="alert alert-warning py-2 fs-7"><i class="bi bi-exclamation-triangle me-1"></i>This student is below the attendance threshold — flagged “Needs Attention”.</div>
                        @endif
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="text-soft fs-8">Detailed reports available in the Attendance module.</span>
                            <a href="{{ route('attendance.reports.student', ['student_id' => $student->id]) }}" class="btn btn-sm btn-soft-primary">Full Report</a>
                        </div>
                        @include('partials.attendance-legend')
                    </div>

                    {{-- RESULTS --}}
                    <div class="tab-pane fade" id="tab-results">
                        @if($examSummaries->isEmpty())
                            <div class="empty-state py-4"><i class="bi bi-trophy"></i><div class="es-title">No exam results yet</div>Once marks are entered in the Examination module, results appear here with grades.</div>
                        @else
                            @foreach($examSummaries as $summary)
                                <div class="mb-4">
                                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-2">
                                        <h6 class="fw-bold mb-0"><i class="bi bi-award text-warning me-1"></i>{{ $summary['exam']->name }}</h6>
                                        <div class="toolbar">
                                            <span class="badge text-bg-light border">Total: <b>{{ $summary['total'] }}/{{ $summary['possible'] }}</b></span>
                                            <span class="badge text-bg-{{ $summary['grade'] === 'F' ? 'danger' : 'success' }}">{{ $summary['grade'] }}</span>
                                        </div>
                                    </div>
                                    <div class="table-responsive">
                                        <table class="table table-sm sf-table border rounded-3">
                                            <thead><tr><th>Subject</th><th class="text-center">Obtained</th><th class="text-center">Full</th><th class="text-center">%</th><th class="text-center">Grade</th></tr></thead>
                                            <tbody>
                                                @foreach($summary['marks'] as $m)
                                                    <tr>
                                                        <td>{{ $m->subject->name }}</td>
                                                        <td class="text-center fw-semibold">{{ $m->obtained_marks }}</td>
                                                        <td class="text-center text-soft">{{ $m->subject->full_marks }}</td>
                                                        <td class="text-center">{{ $m->subject->full_marks ? round($m->obtained_marks / $m->subject->full_marks * 100, 1) : 0 }}%</td>
                                                        <td class="text-center"><span class="badge text-bg-{{ $m->grade === 'F' ? 'danger' : 'primary' }}">{{ $m->grade }}</span></td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            @endforeach
                        @endif
                    </div>

                    {{-- FEES --}}
                    <div class="tab-pane fade" id="tab-fees">
                        @php $totalDue = $invoices->sum(fn($i) => $i->due_amount); $totalPaid = $invoices->sum(fn($i) => (float) $i->paid_amount); @endphp
                        <div class="row g-3 mb-3">
                            <div class="col-md-4"><div class="summary-pill"><span class="sp-ic stat-tile-6"><i class="bi bi-wallet2"></i></span><div><div class="sp-v fs-6">{{ money($totalPaid) }}</div><div class="sp-l">Total paid</div></div></div></div>
                            <div class="col-md-4"><div class="summary-pill"><span class="sp-ic stat-tile-5"><i class="bi bi-hourglass-split"></i></span><div><div class="sp-v fs-6">{{ money($totalDue) }}</div><div class="sp-l">Pending balance</div></div></div></div>
                            <div class="col-md-4 d-flex align-items-center"><span class="text-soft fs-8">Invoices managed under <a href="{{ route('finance.invoices', ['q' => $student->name]) }}">Finance → Fee Invoices</a>.</span></div>
                        </div>
                        <div class="table-responsive">
                            <table class="table sf-table">
                                <thead><tr><th>Invoice</th><th>Title</th><th>Amount</th><th>Paid</th><th>Due</th><th>Due date</th><th>Status</th><th class="text-end">Action</th></tr></thead>
                                <tbody>
                                    @forelse($invoices as $invoice)
                                        <tr>
                                            <td><span class="badge text-bg-light border">{{ $invoice->invoice_no }}</span></td>
                                            <td class="fw-semibold text-dark">{{ $invoice->title }}</td>
                                            <td>{{ money($invoice->amount) }}</td>
                                            <td class="text-success fw-semibold">{{ money($invoice->paid_amount) }}</td>
                                            <td class="{{ $invoice->due_amount > 0 ? 'text-danger fw-semibold' : '' }}">{{ money($invoice->due_amount) }}</td>
                                            <td class="text-soft fs-8">{{ school_date($invoice->due_date) }}</td>
                                            <td><span class="badge text-bg-{{ $invoice->status_badge }}">{{ ucfirst($invoice->status) }}</span></td>
                                            <td class="text-end">
                                                <a href="{{ route('finance.invoices.print', $invoice) }}" target="_blank" class="btn btn-sm btn-soft-primary"><i class="bi bi-receipt"></i></a>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr><td colspan="8"><div class="empty-state py-4"><i class="bi bi-receipt"></i><div class="es-title">No fee invoices yet</div></div></td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                    {{-- DOCUMENTS --}}
                    <div class="tab-pane fade" id="tab-documents">
                        @include('partials.document-uploader', [
                            'owner' => $student,
                            'uploadRoute' => 'students.documents.store',
                            'destroyRoute' => 'students.documents.destroy',
                            'categories' => [
                                'birth_certificate' => 'Birth certificate',
                                'previous_result' => 'Previous result',
                                'admission_form' => 'Admission form',
                                'transfer_certificate' => 'Transfer certificate',
                                'photo' => 'Photo',
                                'other' => 'Other document',
                            ],
                        ])
                    </div>

                    {{-- PROMOTION / JOURNEY --}}
                    <div class="tab-pane fade" id="tab-promotion">
                        <div class="row g-4">
                            <div class="col-md-7">
                                <h6 class="fw-bold fs-8 text-uppercase ls-1 text-soft mb-3"><i class="bi bi-signpost-split me-1"></i>Academic Journey</h6>
                                @if($journey->isEmpty())
                                    <div class="empty-state py-4"><i class="bi bi-signpost-split"></i><div class="es-title">Journey starts here</div>Status history is recorded on admission, promotion and transfers.</div>
                                @else
                                    <div class="sf-timeline">
                                        @foreach($journey->unique(fn($h) => $h->class_id.'-'.$h->status) as $step)
                                            <div class="tl-item">
                                                <span class="tl-dot {{ $loop->last ? '' : '' }}" style="{{ $loop->last ? 'background:#10b981;box-shadow:0 0 0 2px #bbf7d0' : '' }}"></span>
                                                <div class="tl-time">{{ $step->created_at->format('d M Y') }}</div>
                                                <div class="tl-text">
                                                    <b>{{ $step->schoolClass?->name ?: '—' }}</b>
                                                    <span class="text-soft">· {{ $step->section?->name }}</span>
                                                    @if($step->roll)<span class="badge text-bg-light border">Roll {{ $step->roll }}</span>@endif
                                                    <span class="badge text-bg-{{ status_dot($step->status) }} ms-1">{{ ucfirst($step->status) }}</span>
                                                    @if($step->note)<div class="fs-8 text-soft mt-1">{{ $step->note }}</div>@endif
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                            <div class="col-md-5">
                                <h6 class="fw-bold fs-8 text-uppercase ls-1 text-soft mb-3"><i class="bi bi-arrow-up-circle me-1"></i>Promotion History</h6>
                                @if($promotions->isEmpty())
                                    <div class="empty-state py-4"><i class="bi bi-arrow-up-circle"></i><div class="es-title">No promotions yet</div>Use bulk promotion at the end of the session.</div>
                                @else
                                    @foreach($promotions as $p)
                                        <div class="border rounded-3 p-3 mb-2">
                                            <div class="d-flex align-items-center gap-2 flex-wrap">
                                                <span class="badge text-bg-light border">{{ $p->fromClass?->name }} <span class="text-soft">{{ $p->fromSection?->name }}</span></span>
                                                <i class="bi bi-arrow-right text-primary"></i>
                                                <span class="badge text-bg-success">{{ $p->toClass?->name }} <span class="text-soft">{{ $p->toSection?->name }}</span></span>
                                            </div>
                                            <div class="fs-8 text-soft mt-2">{{ $p->created_at->format('d M Y') }} · {{ $p->academicYear?->name }} · {{ $p->note }}</div>
                                        </div>
                                    @endforeach
                                @endif
                            </div>
                        </div>
                    </div>

                    {{-- ACTIVITY --}}
                    <div class="tab-pane fade" id="tab-activity">
                        @if($student->activities->isEmpty())
                            <div class="empty-state py-4"><i class="bi bi-activity"></i><div class="es-title">No recorded activity yet</div></div>
                        @else
                            <div class="sf-timeline" style="max-height:520px;overflow-y:auto">
                                @foreach($student->activities as $activity)
                                    <div class="tl-item">
                                        <span class="tl-dot" style="background:{{ match($activity->type){'promotion'=>'#10b981','admission'=>'#4f46e5','document'=>'#f59e0b','transfer'=>'#0ea5e9',default=>'#8b5cf6'} }};box-shadow:0 0 0 2px #e0e7ff"></span>
                                        <div class="tl-time">{{ $activity->created_at->format('d M Y, h:i A') }}</div>
                                        <div class="tl-text">
                                            <b>{{ $activity->title }}</b>
                                            @if($activity->description)<div class="fs-8 text-soft mt-1">{{ $activity->description }}</div>@endif
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
