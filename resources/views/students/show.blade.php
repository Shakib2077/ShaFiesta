@extends('layouts.app')
@section('title', $student->name)

@section('content')
<div class="page-head">
    <div>
        <h1 class="page-title">Student 360° Profile</h1>
        <div class="page-sub">{{ $student->student_id }} · {{ $student->full_class_name ?: 'Not placed yet' }}</div>
    </div>
    <div class="toolbar">
        <a href="{{ route('students.index') }}" class="btn btn-light border"><i class="bi bi-arrow-left me-1"></i>Directory</a>
        <a href="{{ route('students.edit', $student) }}" class="btn btn-soft-primary"><i class="bi bi-pencil me-1"></i>Edit</a>
        <a href="{{ route('students.id-card', $student) }}" target="_blank" class="btn btn-soft-info"><i class="bi bi-credit-card-2-front me-1"></i>ID Card</a>
        @if($examSummaries->count())
            <a href="{{ route('results.report-card', ['student' => $student->id, 'exam_id' => $examSummaries->first()['exam']->id]) }}" target="_blank" class="btn btn-primary"><i class="bi bi-file-pdf me-1"></i>Report Card</a>
        @endif
    </div>
</div>

<div class="row g-4">
    {{-- ═══════════════ LEFT COLUMN — Identity + Quick Actions ═══════════════ --}}
    <div class="col-lg-3">
        {{-- Identity Card --}}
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
                    <div><span class="k" style="width:100px;flex-basis:100px">Class</span><span class="v">{{ $student->schoolClass?->name ?: '—' }}</span></div>
                    <div><span class="k" style="width:100px;flex-basis:100px">Section</span><span class="v">{{ $student->section?->name ?: '—' }}</span></div>
                    <div><span class="k" style="width:100px;flex-basis:100px">Roll</span><span class="v">{{ $student->roll ?: '—' }}</span></div>
                    <div><span class="k" style="width:100px;flex-basis:100px">Session</span><span class="v">{{ $student->academicYear?->name ?: '—' }}</span></div>
                    <div><span class="k" style="width:100px;flex-basis:100px">Blood</span><span class="v">{{ $student->blood_group ?: '—' }}</span></div>
                    <div><span class="k" style="width:100px;flex-basis:100px">Admitted</span><span class="v">{{ school_date($student->admission_date) }}</span></div>
                </div>
            </div>
        </div>

        {{-- Quick Actions --}}
        <div class="sf-card mt-3">
            <div class="card-header py-2 fs-7"><i class="bi bi-lightning me-2 text-warning"></i>Quick Actions</div>
            <div class="card-body p-2">
                <div class="d-grid gap-1">
                    <a href="{{ route('students.edit', $student) }}" class="btn btn-light border text-start fs-8"><i class="bi bi-pencil-square me-2 text-primary"></i>Edit Student</a>
                    <a href="{{ route('students.id-card', $student) }}" target="_blank" class="btn btn-light border text-start fs-8"><i class="bi bi-printer me-2 text-info"></i>Print ID Card</a>
                    <a href="{{ route('students.id-card.pdf', $student) }}" class="btn btn-light border text-start fs-8"><i class="bi bi-file-earmark-pdf me-2 text-danger"></i>Download ID Card (PDF)</a>
                    @if($examSummaries->count())
                        <a href="{{ route('results.report-card', ['student' => $student->id, 'exam_id' => $examSummaries->first()['exam']->id]) }}" target="_blank" class="btn btn-light border text-start fs-8"><i class="bi bi-journal-text me-2 text-success"></i>Report Card (PDF)</a>
                    @endif
                    <a href="{{ route('exams.entry') }}" class="btn btn-light border text-start fs-8"><i class="bi bi-pencil me-2 text-warning"></i>Enter Result</a>
                </div>
            </div>
        </div>

        {{-- Quick Status --}}
        <div class="sf-card mt-3">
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

        {{-- Performance Summary Cards --}}
        <div class="sf-card mt-3">
            <div class="card-header py-2 fs-7"><i class="bi bi-speedometer2 me-2 text-success"></i>Performance</div>
            <div class="card-body p-2">
                @php
                    $totalDays = $attAll->total ?? 0;
                    $presentAll = ($attAll->present ?? 0) + ($attAll->late ?? 0);
                    $attPctAll = $totalDays ? round($presentAll / $totalDays * 100, 1) : 0;
                    $avgGpa = $gpaHistory->count() ? round($gpaHistory->avg('gpa'), 2) : 0;
                    $avgPct = $gpaHistory->count() ? round($gpaHistory->avg('pct'), 1) : 0;
                @endphp
                <div class="d-flex align-items-center gap-2 p-2 border-bottom">
                    <span class="badge text-bg-success" style="width:60px">{{ $attPctAll }}%</span>
                    <span class="fs-8">Attendance (All-time)</span>
                </div>
                <div class="d-flex align-items-center gap-2 p-2 border-bottom">
                    <span class="badge text-bg-primary" style="width:60px">{{ $avgGpa }}</span>
                    <span class="fs-8">Average GPA</span>
                </div>
                <div class="d-flex align-items-center gap-2 p-2">
                    <span class="badge text-bg-info" style="width:60px">{{ $totalDue > 0 ? '৳'.number_format($totalDue) : 'Clear' }}</span>
                    <span class="fs-8">Fee Balance</span>
                </div>
            </div>
        </div>
    </div>

    {{-- ═══════════════ RIGHT COLUMN — Tabs ═══════════════ --}}
    <div class="col-lg-9">
        <div class="sf-card">
            <div class="card-header pb-0 border-0 pt-3 px-3">
                <ul class="nav sf-tabs" id="studentTabs" role="tablist">
                    @foreach([
                        ['id' => 'overview', 'label' => 'Overview', 'icon' => 'bi-person-vcard'],
                        ['id' => 'attendance', 'label' => 'Attendance', 'icon' => 'bi-clipboard-check'],
                        ['id' => 'results', 'label' => 'Results', 'icon' => 'bi-trophy'],
                        ['id' => 'fees', 'label' => 'Fees', 'icon' => 'bi-cash-coin'],
                        ['id' => 'library', 'label' => 'Library', 'icon' => 'bi-book'],
                        ['id' => 'transport', 'label' => 'Transport', 'icon' => 'bi-bus-front'],
                        ['id' => 'achievements', 'label' => 'Achievements', 'icon' => 'bi-award'],
                        ['id' => 'documents', 'label' => 'Documents', 'icon' => 'bi-folder2-open'],
                        ['id' => 'promotion', 'label' => 'Promotion', 'icon' => 'bi-arrow-up-right-circle'],
                        ['id' => 'activity', 'label' => 'Activity', 'icon' => 'bi-activity'],
                    ] as $tab)
                        <li class="nav-item"><button class="nav-link {{ $loop->first ? 'active' : '' }}" data-bs-toggle="tab" data-bs-target="#tab-{{ $tab['id'] }}" type="button"><i class="bi {{ $tab['icon'] }} me-1"></i><span class="d-none d-md-inline">{{ $tab['label'] }}</span></button></li>
                    @endforeach
                </ul>
            </div>
            <div class="card-body">
                <div class="tab-content">

                    {{-- ═══ OVERVIEW ═══ --}}
                    <div class="tab-pane fade show active" id="tab-overview">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <h6 class="fw-bold fs-8 text-uppercase ls-1 text-soft mb-2"><i class="bi bi-person-lines-fill me-1"></i>Contact & Demographics</h6>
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
                                <h6 class="fw-bold fs-8 text-uppercase ls-1 text-soft mb-2"><i class="bi bi-mortarboard me-1"></i>Admission Info</h6>
                                <div class="info-list">
                                    <div><span class="k">Admission no.</span><span class="v">{{ $student->admission_number }}</span></div>
                                    <div><span class="k">Admission date</span><span class="v">{{ school_date($student->admission_date) }}</span></div>
                                    <div><span class="k">Previous school</span><span class="v">{{ $student->previous_school ?: '—' }}</span></div>
                                    <div><span class="k">Documents</span><span class="v">{{ $student->documents->count() }} file(s)</span></div>
                                    <div><span class="k">Activities</span><span class="v">{{ $student->activities->count() }} event(s)</span></div>
                                    <div><span class="k">Achievements</span><span class="v">{{ $student->achievements->count() }}</span></div>
                                </div>
                                <div class="alert alert-light border fs-8 mt-3 mb-0 py-2">
                                    <i class="bi bi-shield-check text-success me-1"></i>
                                    QR-enabled ID card available — scan to open this secure profile.
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- ═══ ATTENDANCE ═══ --}}
                    <div class="tab-pane fade" id="tab-attendance">
                        @php
                            $totalDays30 = $attSummary->total ?? 0;
                            $presentDays30 = ($attSummary->present ?? 0) + ($attSummary->late ?? 0);
                            $attPct30 = $totalDays30 ? round($presentDays30 / $totalDays30 * 100, 1) : 0;
                        @endphp
                        <div class="row g-3 mb-3">
                            <div class="col-6 col-md-3"><div class="summary-pill"><span class="sp-ic stat-tile-1"><i class="bi bi-calendar-check"></i></span><div><div class="sp-v">{{ $totalDays }}</div><div class="sp-l">Total Days</div></div></div></div>
                            <div class="col-6 col-md-3"><div class="summary-pill"><span class="sp-ic stat-tile-6"><i class="bi bi-check-circle"></i></span><div><div class="sp-v">{{ $attPctAll }}%</div><div class="sp-l">All-time</div></div></div></div>
                            <div class="col-6 col-md-3"><div class="summary-pill"><span class="sp-ic stat-tile-4"><i class="bi bi-emoji-smile"></i></span><div><div class="sp-v">{{ $attPct30 }}%</div><div class="sp-l">Last 30 days</div></div></div></div>
                            <div class="col-6 col-md-3"><div class="summary-pill"><span class="sp-ic stat-tile-5"><i class="bi bi-x-circle"></i></span><div><div class="sp-v">{{ $attAll->absent ?? 0 }}</div><div class="sp-l">Total Absent</div></div></div></div>
                        </div>
                        @if($attPctAll > 0 && $attPctAll < 75)
                            <div class="alert alert-warning py-2 fs-7"><i class="bi bi-exclamation-triangle me-1"></i>Below attendance threshold — flagged "Needs Attention".</div>
                        @endif
                        @if($attMonthly->count())
                            <div class="sf-card mb-3"><div class="card-header py-2 fs-7"><i class="bi bi-graph-up me-1"></i>Monthly Attendance Trend</div><div class="card-body"><div class="chart-box-sm"><canvas id="attChart"></canvas></div></div></div>
                        @endif
                        <a href="{{ route('attendance.reports.student', ['student_id' => $student->id]) }}" class="btn btn-sm btn-soft-primary">Full Attendance Report</a>
                        @include('partials.attendance-legend')
                    </div>

                    {{-- ═══ RESULTS ═══ --}}
                    <div class="tab-pane fade" id="tab-results">
                        @if($gpaHistory->count())
                            <div class="sf-card mb-3"><div class="card-header py-2 fs-7"><i class="bi bi-graph-up me-1"></i>GPA Trend</div><div class="card-body"><div class="chart-box-sm"><canvas id="gpaChart"></canvas></div></div></div>
                        @endif
                        @if($subjectPerf->count())
                            <div class="sf-card mb-3"><div class="card-header py-2 fs-7"><i class="bi bi-bar-chart me-1"></i>Subject Performance</div><div class="card-body"><div class="chart-box-sm"><canvas id="subjChart"></canvas></div></div></div>
                        @endif
                        @if($examSummaries->isEmpty())
                            <div class="empty-state py-4"><i class="bi bi-trophy"></i><div class="es-title">No exam results yet</div>Results appear after marks are entered.</div>
                        @else
                            @foreach($examSummaries as $summary)
                                <div class="mb-4">
                                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-2">
                                        <h6 class="fw-bold mb-0"><i class="bi bi-award text-warning me-1"></i>{{ $summary['exam']->name }}</h6>
                                        <div class="toolbar">
                                            <span class="badge text-bg-light border">Total: <b>{{ $summary['total'] }}/{{ $summary['possible'] }}</b></span>
                                            <span class="badge text-bg-{{ $summary['grade'] === 'F' ? 'danger' : 'success' }}">{{ $summary['grade'] }}</span>
                                            <span class="badge text-bg-primary">GPA: {{ number_format(\App\Support\Grade::point($summary['percentage']), 1) }}</span>
                                        </div>
                                    </div>
                                    <div class="table-responsive">
                                        <table class="table table-sm sf-table border rounded-3">
                                            <thead><tr><th>Subject</th><th class="text-center">Obtained</th><th class="text-center">Full</th><th class="text-center">%</th><th class="text-center">Grade</th></tr></thead>
                                            <tbody>
                                                @foreach($summary['marks'] as $m)
                                                    @php $mp = $m->subject->full_marks ? round($m->obtained_marks / $m->subject->full_marks * 100, 1) : 0; @endphp
                                                    <tr>
                                                        <td>{{ $m->subject->name }}</td>
                                                        <td class="text-center fw-semibold">{{ $m->obtained_marks }}</td>
                                                        <td class="text-center text-soft">{{ $m->subject->full_marks }}</td>
                                                        <td class="text-center">{{ $mp }}%</td>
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

                    {{-- ═══ FEES ═══ --}}
                    <div class="tab-pane fade" id="tab-fees">
                        <div class="row g-3 mb-3">
                            <div class="col-md-3"><div class="summary-pill"><span class="sp-ic stat-tile-6"><i class="bi bi-wallet2"></i></span><div><div class="sp-v fs-6">৳{{ number_format($totalPaid) }}</div><div class="sp-l">Paid</div></div></div></div>
                            <div class="col-md-3"><div class="summary-pill"><span class="sp-ic stat-tile-5"><i class="bi bi-hourglass-split"></i></span><div><div class="sp-v fs-6">৳{{ number_format($totalDue) }}</div><div class="sp-l">Due</div></div></div></div>
                            <div class="col-md-3"><div class="summary-pill"><span class="sp-ic stat-tile-4"><i class="bi bi-percent"></i></span><div><div class="sp-v fs-6">৳{{ number_format($totalDiscount) }}</div><div class="sp-l">Discount</div></div></div></div>
                            <div class="col-md-3"><div class="summary-pill"><span class="sp-ic stat-tile-1"><i class="bi bi-receipt"></i></span><div><div class="sp-v fs-6">{{ $feeAssignments->count() }}</div><div class="sp-l">Invoices</div></div></div></div>
                        </div>
                        @if($feeAssignments->isEmpty() && $invoices->isEmpty())
                            <div class="empty-state py-4"><i class="bi bi-cash-coin"></i><div class="es-title">No fee records yet</div></div>
                        @else
                            @if($feeAssignments->count())
                                <h6 class="fw-bold fs-8 text-uppercase ls-1 text-soft mb-2">Fee Assignments</h6>
                                <div class="table-responsive mb-3">
                                    <table class="table sf-table">
                                        <thead><tr><th>Fee Type</th><th>Amount</th><th>Discount</th><th>Paid</th><th>Due</th><th>Status</th></tr></thead>
                                        <tbody>
                                            @foreach($feeAssignments as $fa)
                                                <tr>
                                                    <td>{{ $fa->feeStructure?->name ?? '—' }}</td>
                                                    <td>৳{{ number_format($fa->amount, 2) }}</td>
                                                    <td>৳{{ number_format($fa->discount, 2) }}</td>
                                                    <td class="text-success fw-semibold">৳{{ number_format($fa->paid, 2) }}</td>
                                                    <td class="{{ $fa->due > 0 ? 'text-danger fw-semibold' : '' }}">৳{{ number_format($fa->due, 2) }}</td>
                                                    <td><span class="badge text-bg-{{ $fa->status_badge }}">{{ ucfirst($fa->status) }}</span></td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @endif
                            @if($invoices->count())
                                <h6 class="fw-bold fs-8 text-uppercase ls-1 text-soft mb-2">Legacy Invoices</h6>
                                <div class="table-responsive">
                                    <table class="table sf-table">
                                        <thead><tr><th>Invoice</th><th>Title</th><th>Amount</th><th>Paid</th><th>Status</th></tr></thead>
                                        <tbody>
                                            @foreach($invoices as $invoice)
                                                <tr>
                                                    <td><span class="badge text-bg-light border">{{ $invoice->invoice_no }}</span></td>
                                                    <td>{{ $invoice->title }}</td>
                                                    <td>৳{{ number_format($invoice->amount, 2) }}</td>
                                                    <td class="text-success">৳{{ number_format($invoice->paid_amount, 2) }}</td>
                                                    <td><span class="badge text-bg-{{ $invoice->status_badge }}">{{ ucfirst($invoice->status) }}</span></td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @endif
                        @endif
                    </div>

                    {{-- ═══ LIBRARY ═══ --}}
                    <div class="tab-pane fade" id="tab-library">
                        @if($student->bookIssues->isEmpty())
                            <div class="empty-state py-4"><i class="bi bi-book"></i><div class="es-title">No library records</div><p class="fs-8 text-soft">Books issued to this student will appear here.</p></div>
                        @else
                            <div class="table-responsive">
                                <table class="table sf-table">
                                    <thead><tr><th>Book</th><th>Issue Date</th><th>Due Date</th><th>Return Date</th><th>Status</th></tr></thead>
                                    <tbody>
                                        @foreach($student->bookIssues as $issue)
                                            <tr>
                                                <td class="fw-semibold">{{ $issue->book?->title ?? '—' }}</td>
                                                <td>{{ $issue->issue_date?->format('d M Y') }}</td>
                                                <td>{{ $issue->due_date?->format('d M Y') }}</td>
                                                <td>{{ $issue->return_date?->format('d M Y') ?? '—' }}</td>
                                                <td><span class="badge text-bg-{{ $issue->status_badge }}">{{ $issue->return_date ? 'Returned' : ($issue->isOverdue() ? 'Overdue' : 'Issued') }}</span></td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @endif
                    </div>

                    {{-- ═══ TRANSPORT ═══ --}}
                    <div class="tab-pane fade" id="tab-transport">
                        @if($bus)
                            <div class="sf-card">
                                <div class="card-body">
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <h6 class="fw-bold fs-8 text-uppercase ls-1 text-soft mb-2">Bus Information</h6>
                                            <div class="info-list">
                                                <div><span class="k">Bus Number</span><span class="v">{{ $bus->bus_number }}</span></div>
                                                <div><span class="k">Driver</span><span class="v">{{ $bus->driver_name }}</span></div>
                                                <div><span class="k">Phone</span><span class="v">{{ $bus->driver_phone ?: '—' }}</span></div>
                                                <div><span class="k">Route</span><span class="v">{{ $bus->route }}</span></div>
                                                <div><span class="k">Monthly Fee</span><span class="v">৳{{ number_format($bus->monthly_fee) }}</span></div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <h6 class="fw-bold fs-8 text-uppercase ls-1 text-soft mb-2">Pickup Points</h6>
                                            <div class="fs-8 text-soft">{{ $bus->pickup_points ?: 'Not specified' }}</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @else
                            <div class="empty-state py-4"><i class="bi bi-bus-front"></i><div class="es-title">No transport assigned</div><p class="fs-8 text-soft">Assign this student to a bus from the Transport module.</p></div>
                        @endif
                    </div>

                    {{-- ═══ ACHIEVEMENTS & CERTIFICATES ═══ --}}
                    <div class="tab-pane fade" id="tab-achievements">
                        <div class="row g-4">
                            <div class="col-lg-6">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <h6 class="fw-bold fs-8 text-uppercase ls-1 text-soft mb-0"><i class="bi bi-award me-1"></i>Achievements</h6>
                                    <button class="btn btn-sm btn-soft-primary" data-bs-toggle="collapse" data-bs-target="#addAchievement"><i class="bi bi-plus"></i> Add</button>
                                </div>
                                <div class="collapse mb-3" id="addAchievement">
                                    <div class="sf-card p-3">
                                        <form method="POST" action="{{ route('students.achievements.store', $student) }}">
                                            @csrf
                                            <div class="row g-2">
                                                <div class="col-8"><input name="title" class="form-control form-control-sm" placeholder="Achievement title" required></div>
                                                <div class="col-4"><select name="type" class="form-select form-select-sm">@foreach(\App\Models\Achievement::TYPES as $k=>$v)<option value="{{ $k }}">{{ $v }}</option>@endforeach</select></div>
                                                <div class="col-12"><textarea name="description" class="form-control form-control-sm" rows="2" placeholder="Description (optional)"></textarea></div>
                                                <div class="col-6"><input type="date" name="date" class="form-control form-control-sm"></div>
                                                <div class="col-6"><input name="issued_by" class="form-control form-control-sm" placeholder="Issued by"></div>
                                                <div class="col-12"><button class="btn btn-sm btn-primary">Save Achievement</button></div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                                @forelse($student->achievements as $ach)
                                    <div class="border rounded-3 p-3 mb-2 d-flex justify-content-between align-items-start">
                                        <div>
                                            <span class="badge text-bg-primary mb-1">{{ \App\Models\Achievement::TYPES[$ach->type] ?? $ach->type }}</span>
                                            <div class="fw-semibold">{{ $ach->title }}</div>
                                            @if($ach->description)<div class="fs-8 text-soft">{{ $ach->description }}</div>@endif
                                            <div class="fs-8 text-soft">{{ $ach->date?->format('d M Y') }} {{ $ach->issued_by ? '· '.$ach->issued_by : '' }}</div>
                                        </div>
                                        <form method="POST" action="{{ route('students.achievements.destroy', [$student, $ach]) }}" class="d-inline">@csrf @method('DELETE')<button class="btn btn-sm btn-soft-danger"><i class="bi bi-x"></i></button></form>
                                    </div>
                                @empty
                                    <div class="text-center text-soft fs-8 py-3">No achievements recorded yet.</div>
                                @endforelse
                            </div>
                            <div class="col-lg-6">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <h6 class="fw-bold fs-8 text-uppercase ls-1 text-soft mb-0"><i class="bi bi-patch-check me-1"></i>Certificates</h6>
                                    <button class="btn btn-sm btn-soft-primary" data-bs-toggle="collapse" data-bs-target="#addCertificate"><i class="bi bi-plus"></i> Add</button>
                                </div>
                                <div class="collapse mb-3" id="addCertificate">
                                    <div class="sf-card p-3">
                                        <form method="POST" action="{{ route('students.certificates.store', $student) }}" enctype="multipart/form-data">
                                            @csrf
                                            <div class="row g-2">
                                                <div class="col-8"><input name="title" class="form-control form-control-sm" placeholder="Certificate title" required></div>
                                                <div class="col-4"><select name="type" class="form-select form-select-sm">@foreach(\App\Models\Certificate::TYPES as $k=>$v)<option value="{{ $k }}">{{ $v }}</option>@endforeach</select></div>
                                                <div class="col-12"><textarea name="description" class="form-control form-control-sm" rows="2" placeholder="Description (optional)"></textarea></div>
                                                <div class="col-4"><input type="date" name="issued_date" class="form-control form-control-sm"></div>
                                                <div class="col-4"><input name="issued_by" class="form-control form-control-sm" placeholder="Issued by"></div>
                                                <div class="col-4"><input type="file" name="attachment" class="form-control form-control-sm"></div>
                                                <div class="col-12"><button class="btn btn-sm btn-primary">Save Certificate</button></div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                                @forelse($student->certificates as $cert)
                                    <div class="border rounded-3 p-3 mb-2 d-flex justify-content-between align-items-start">
                                        <div>
                                            <span class="badge text-bg-success mb-1">{{ \App\Models\Certificate::TYPES[$cert->type] ?? $cert->type }}</span>
                                            <div class="fw-semibold">{{ $cert->title }}</div>
                                            @if($cert->description)<div class="fs-8 text-soft">{{ $cert->description }}</div>@endif
                                            <div class="fs-8 text-soft">{{ $cert->issued_date?->format('d M Y') }} {{ $cert->issued_by ? '· '.$cert->issued_by : '' }}</div>
                                            @if($cert->attachment_url)<a href="{{ $cert->attachment_url }}" target="_blank" class="fs-8"><i class="bi bi-paperclip me-1"></i>View attachment</a>@endif
                                        </div>
                                        <form method="POST" action="{{ route('students.certificates.destroy', [$student, $cert]) }}" class="d-inline">@csrf @method('DELETE')<button class="btn btn-sm btn-soft-danger"><i class="bi bi-x"></i></button></form>
                                    </div>
                                @empty
                                    <div class="text-center text-soft fs-8 py-3">No certificates recorded yet.</div>
                                @endforelse
                            </div>
                        </div>
                    </div>

                    {{-- ═══ DOCUMENTS ═══ --}}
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

                    {{-- ═══ PROMOTION / JOURNEY ═══ --}}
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
                                                <span class="tl-dot" style="{{ $loop->last ? 'background:#10b981;box-shadow:0 0 0 2px #bbf7d0' : '' }}"></span>
                                                <div class="tl-time">{{ $step->created_at->format('d M Y') }}</div>
                                                <div class="tl-text">
                                                    <b>{{ $step->schoolClass?->name ?: '—' }}</b>
                                                    <span class="text-soft">· {{ $step->section?->name }}</span>
                                                    @if($step->roll)<span class="badge text-bg-light border">Roll {{ $step->roll }}</span>@endif
                                                    <span class="badge text-bg-primary ms-1">{{ ucfirst($step->status) }}</span>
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
                                    <div class="empty-state py-4"><i class="bi bi-arrow-up-circle"></i><div class="es-title">No promotions yet</div></div>
                                @else
                                    @foreach($promotions as $p)
                                        <div class="border rounded-3 p-3 mb-2">
                                            <div class="d-flex align-items-center gap-2 flex-wrap">
                                                <span class="badge text-bg-light border">{{ $p->fromClass?->name }} <span class="text-soft">{{ $p->fromSection?->name }}</span></span>
                                                <i class="bi bi-arrow-right text-primary"></i>
                                                <span class="badge text-bg-success">{{ $p->toClass?->name }} <span class="text-soft">{{ $p->toSection?->name }}</span></span>
                                            </div>
                                            <div class="fs-8 text-soft mt-2">{{ $p->created_at->format('d M Y') }} · {{ $p->academicYear?->name }} {{ $p->note ? '· '.$p->note : '' }}</div>
                                        </div>
                                    @endforeach
                                @endif
                            </div>
                        </div>
                    </div>

                    {{-- ═══ ACTIVITY ═══ --}}
                    <div class="tab-pane fade" id="tab-activity">
                        @if($student->activities->isEmpty())
                            <div class="empty-state py-4"><i class="bi bi-activity"></i><div class="es-title">No recorded activity yet</div></div>
                        @else
                            <div class="sf-timeline" style="max-height:520px;overflow-y:auto">
                                @foreach($student->activities as $activity)
                                    <div class="tl-item">
                                        <span class="tl-dot" style="background:{{ match($activity->type){'promotion'=>'#10b981','admission'=>'#4f46e5','document'=>'#f59e0b','transfer'=>'#0ea5e9','achievement'=>'#c026d3','certificate'=>'#0891b2',default=>'#8b5cf6'} }};box-shadow:0 0 0 2px #e0e7ff"></span>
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

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Attendance monthly chart
    var attData = @json($attMonthly);
    var attCtx = document.getElementById('attChart');
    if (attCtx && attData.length) {
        new Chart(attCtx, {
            type: 'line',
            data: {
                labels: attData.map(d => d.month),
                datasets: [{
                    label: 'Attendance %',
                    data: attData.map(d => d.total > 0 ? Math.round(d.present / d.total * 100) : 0),
                    borderColor: '#10b981',
                    backgroundColor: 'rgba(16,185,129,.1)',
                    fill: true, tension: .4
                }]
            },
            options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, max: 100 } } }
        });
    }

    // GPA trend chart
    var gpaData = @json($gpaHistory);
    var gpaCtx = document.getElementById('gpaChart');
    if (gpaCtx && gpaData.length) {
        new Chart(gpaCtx, {
            type: 'line',
            data: {
                labels: gpaData.map(d => d.exam),
                datasets: [{
                    label: 'GPA',
                    data: gpaData.map(d => d.gpa),
                    borderColor: '#4f46e5',
                    backgroundColor: 'rgba(79,70,229,.1)',
                    fill: true, tension: .4, pointRadius: 5
                }]
            },
            options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, max: 5 } } }
        });
    }

    // Subject performance chart
    var subjData = @json($subjectPerf);
    var subjCtx = document.getElementById('subjChart');
    if (subjCtx && subjData.length) {
        new Chart(subjCtx, {
            type: 'bar',
            data: {
                labels: subjData.map(d => d.subject?.name || '—'),
                datasets: [
                    { label: 'Average', data: subjData.map(d => d.avg), backgroundColor: 'rgba(79,70,229,.7)', borderRadius: 4 },
                    { label: 'Highest', data: subjData.map(d => d.max), backgroundColor: 'rgba(16,185,129,.5)', borderRadius: 4 }
                ]
            },
            options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'top' } }, scales: { y: { beginAtZero: true } } }
        });
    }
});
</script>
@endpush
