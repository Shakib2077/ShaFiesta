<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'DejaVu Sans', 'Noto Sans Bengali', sans-serif; font-size: 11px; color: #1e293b; }
        .page { width: 210mm; min-height: 297mm; padding: 12mm; page-break-after: always; }
        .page:last-child { page-break-after: auto; }

        .header { display: flex; align-items: center; gap: 12px; border-bottom: 3px solid #4f46e5; padding-bottom: 10px; margin-bottom: 14px; }
        .logo { width: 50px; height: 50px; border-radius: 12px; object-fit: cover; }
        .school-info h1 { font-size: 15px; color: #4f46e5; font-weight: 800; }
        .school-info p { font-size: 8px; color: #64748b; }
        .school-info h2 { font-size: 11px; font-weight: 700; margin-top: 2px; }

        .student-box { display: flex; gap: 14px; margin-bottom: 10px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px; padding: 10px 14px; }
        .student-photo { width: 55px; height: 65px; border-radius: 8px; object-fit: cover; border: 2px solid #e2e8f0; }
        .student-photo-empty { width: 55px; height: 65px; border-radius: 8px; border: 2px dashed #cbd5e1; background: #f1f5f9; display: flex; align-items: center; justify-content: center; color: #94a3b8; font-size: 8px; }
        .info-grid { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 3px 16px; flex: 1; font-size: 9px; }
        .info-grid .label { color: #64748b; }
        .info-grid .value { font-weight: 700; }

        table { width: 100%; border-collapse: collapse; margin-bottom: 10px; }
        th { background: #4f46e5; color: #fff; padding: 5px 7px; font-size: 8px; text-transform: uppercase; text-align: left; }
        td { padding: 4px 7px; border-bottom: 1px solid #e2e8f0; font-size: 9px; }
        tr:nth-child(even) td { background: #f8fafc; }
        tfoot td { font-weight: 700; border-top: 2px solid #4f46e5; background: #eef2ff !important; }

        .summary-row { display: flex; gap: 8px; margin-bottom: 12px; }
        .summary-item { background: #f1f5f9; border-radius: 6px; padding: 6px 10px; text-align: center; flex: 1; }
        .summary-item .s-label { font-size: 7px; color: #64748b; text-transform: uppercase; }
        .summary-item .s-value { font-size: 14px; font-weight: 800; color: #4f46e5; }

        .footer { display: flex; justify-content: space-between; align-items: flex-end; border-top: 1px solid #e2e8f0; padding-top: 8px; margin-top: 10px; }
        .signature .line { width: 120px; border-top: 1px solid #1e293b; margin-top: 35px; padding-top: 3px; font-size: 8px; text-align: center; }
        .grading-note { background: #f8fafc; border-radius: 6px; padding: 5px 10px; font-size: 7.5px; color: #64748b; margin-bottom: 10px; }
    </style>
</head>
<body>
@php $i = 0; @endphp
@foreach($students as $student)
    @php
        $i++;
        $studentMarks = $allMarks->get($student->id, collect());
        $totalObtained = $studentMarks->sum('obtained_marks');
        $totalFull = $studentMarks->sum(fn($r) => $r->subject->full_marks);
        $pct = $totalFull > 0 ? round($totalObtained / $totalFull * 100, 2) : 0;
        $gpa = \App\Support\Grade::point($pct);
        $grade = \App\Support\Grade::letter($pct);
        $position = $rankMap[$student->id] ?? '-';
    @endphp
    <div class="page">
        <div class="header">
            @if(school_logo_url())<img src="{{ school_logo_url() }}" class="logo" alt="">@endif
            <div class="school-info">
                <h1>{{ school_setting('school_name') ?? 'SHAFIESTA' }}</h1>
                <p>{{ school_setting('address') }} · {{ school_setting('phone') }}</p>
                <h2>Report Card — {{ $exam->name }}</h2>
            </div>
        </div>

        <div class="student-box">
            @if($student->photo_url)
                <img src="{{ $student->photo_url }}" class="student-photo" alt="">
            @else
                <div class="student-photo-empty">No Photo</div>
            @endif
            <div class="info-grid">
                <div><span class="label">Name:</span> <span class="value">{{ $student->name }}</span></div>
                <div><span class="label">Student ID:</span> <span class="value">{{ $student->student_id }}</span></div>
                <div><span class="label">Admission No:</span> <span class="value">{{ $student->admission_number }}</span></div>
                <div><span class="label">Class:</span> <span class="value">{{ $student->schoolClass?->name }}</span></div>
                <div><span class="label">Section:</span> <span class="value">{{ $student->section?->name }}</span></div>
                <div><span class="label">Roll:</span> <span class="value">{{ $student->roll }}</span></div>
                <div><span class="label">Session:</span> <span class="value">{{ $exam->academicYear?->name }}</span></div>
                <div><span class="label">Position:</span> <span class="value">{{ $position }} of {{ $totalStudents }}</span></div>
            </div>
        </div>

        <table>
            <thead><tr><th>Subject</th><th style="text-align:center">Full</th><th style="text-align:center">Obtained</th><th style="text-align:center">Grade</th><th style="text-align:center">GPA</th></tr></thead>
            <tbody>
                @foreach($studentMarks as $m)
                    @php $mp = $m->subject->full_marks > 0 ? $m->obtained_marks / $m->subject->full_marks * 100 : 0; @endphp
                    <tr>
                        <td>{{ $m->subject->name }}</td>
                        <td style="text-align:center">{{ $m->subject->full_marks }}</td>
                        <td style="text-align:center;font-weight:700">{{ $m->obtained_marks }}</td>
                        <td style="text-align:center"><span style="background:#4f46e5;color:#fff;padding:1px 6px;border-radius:3px;font-size:8px">{{ $m->grade ?? \App\Support\Grade::letter($mp) }}</span></td>
                        <td style="text-align:center">{{ number_format(\App\Support\Grade::point($mp), 1) }}</td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot><tr><td>Total</td><td style="text-align:center">{{ $totalFull }}</td><td style="text-align:center">{{ $totalObtained }}</td><td style="text-align:center"><span style="background:#4f46e5;color:#fff;padding:1px 6px;border-radius:3px;font-size:8px">{{ $grade }}</span></td><td style="text-align:center">{{ number_format($gpa, 1) }}</td></tr></tfoot>
        </table>

        <div class="summary-row">
            <div class="summary-item"><div class="s-label">Total</div><div class="s-value">{{ $totalObtained }}/{{ $totalFull }}</div></div>
            <div class="summary-item"><div class="s-label">Percentage</div><div class="s-value">{{ number_format($pct, 1) }}%</div></div>
            <div class="summary-item"><div class="s-label">GPA</div><div class="s-value">{{ number_format($gpa, 1) }}</div></div>
            <div class="summary-item"><div class="s-label">Grade</div><div class="s-value">{{ $grade }}</div></div>
        </div>

        <div class="grading-note">
            <strong>Grading:</strong> A+ (80+, GPA 5.0) · A (70-79, 4.0) · A- (60-69, 3.5) · B (50-59, 3.0) · C (40-49, 2.0) · D (33-39, 1.0) · F (&lt;33, 0.0)
        </div>

        <div class="footer">
            <div class="signature"><div class="line">Class Teacher</div></div>
            <div class="signature"><div class="line">{{ school_setting('principal_name') ?? 'Principal' }}</div></div>
        </div>

        <div style="text-align:center;margin-top:10px;font-size:7px;color:#94a3b8">
            Generated by {{ school_setting('school_name') ?? 'SHAFIESTA' }} · {{ now()->format('d M Y') }}
        </div>
    </div>
@endforeach
</body>
</html>
