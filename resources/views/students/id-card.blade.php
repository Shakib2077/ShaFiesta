@extends('layouts.app')

@section('title', 'ID Card · '.$student->name)
@section('content')
<div class="page-head no-print">
    <div>
        <h1 class="page-title">Student ID Card</h1>
        <div class="page-sub">{{ $student->name }} · {{ $student->student_id }}</div>
    </div>
    <div class="toolbar">
        <a href="{{ route('students.show', $student) }}" class="btn btn-light border"><i class="bi bi-arrow-left me-1"></i>Profile</a>
        <a href="{{ route('students.id-card.pdf', $student) }}" class="btn btn-soft-primary"><i class="bi bi-file-earmark-pdf me-1"></i>Download PDF</a>
        <button onclick="window.print()" class="btn btn-primary"><i class="bi bi-printer me-1"></i>Print Card</button>
    </div>
</div>

<div class="text-center mb-4 no-print">
    <span class="text-soft fs-8"><i class="bi bi-qr-code me-1"></i>The QR code opens this student's secure profile page (admin-only access).</span>
</div>

<div class="print-area d-flex justify-content-center py-4">
    <div class="idcard print-area">
        <div class="idc-top">
            @if($logo = school_logo_url())
                <img src="{{ $logo }}" alt="">
            @else
                <span class="no-logo"><i class="bi bi-mortarboard-fill"></i></span>
            @endif
            <div>
                <div class="idc-school">{{ school_setting('school_name') }}</div>
                <div class="idc-motto">{{ school_setting('motto') }}</div>
            </div>
        </div>
        <div class="idc-body">
            @if($student->photo && is_file(public_path('storage/'.$student->photo)))
                <img src="{{ asset('storage/'.$student->photo) }}" class="idc-photo" alt="">
            @else
                <div class="idc-photo-empty">Photo</div>
            @endif
            <div class="idc-rows">
                <div class="row-line"><span class="rl-k">Name</span><span class="rl-v">{{ $student->name }}</span></div>
                <div class="row-line"><span class="rl-k">Student ID</span><span class="rl-v">{{ $student->student_id }}</span></div>
                <div class="row-line"><span class="rl-k">Admission</span><span class="rl-v">{{ $student->admission_number }}</span></div>
                <div class="row-line"><span class="rl-k">Class</span><span class="rl-v">{{ $student->full_class_name }}</span></div>
                <div class="row-line"><span class="rl-k">Roll</span><span class="rl-v">{{ $student->roll ?: '—' }}</span></div>
                <div class="row-line"><span class="rl-k">Session</span><span class="rl-v">{{ $student->academicYear?->name ?: (current_academic_year()?->name ?: '—') }}</span></div>
            </div>
        </div>
        <div class="idc-footer">
            <div class="idc-qr">
                <img src="{{ $qr }}" alt="QR">
            </div>
            <div>
                <div class="idc-year">{{ school_setting('established_year') }}</div>
                <div class="idc-valid">
                    <div>{{ school_setting('address') }}</div>
                    <div>Valid academic session · This card is the property of the school.</div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
