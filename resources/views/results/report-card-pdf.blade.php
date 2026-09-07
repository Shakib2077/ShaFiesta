<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'DejaVu Sans', 'Noto Sans Bengali', sans-serif; font-size: 11px; color: #1e293b; }
        .page { width: 210mm; min-height: 297mm; padding: 12mm; margin: 0 auto; }

        /* Header */
        .header { display: flex; align-items: center; gap: 12px; border-bottom: 3px solid #4f46e5; padding-bottom: 10px; margin-bottom: 14px; }
        .logo { width: 55px; height: 55px; border-radius: 12px; object-fit: cover; }
        .school-info { flex: 1; }
        .school-info h1 { font-size: 16px; color: #4f46e5; font-weight: 800; }
        .school-info p { font-size: 9px; color: #64748b; line-height: 1.4; }
        .school-info h2 { font-size: 12px; font-weight: 700; margin-top: 3px; }

        /* Student info */
        .student-box { display: flex; gap: 14px; margin-bottom: 14px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px; padding: 10px 14px; }
        .student-photo { width: 65px; height: 75px; border-radius: 8px; object-fit: cover; border: 2px solid #e2e8f0; }
        .student-photo-empty { width: 65px; height: 75px; border-radius: 8px; border: 2px dashed #cbd5e1; background: #f1f5f9; display: flex; align-items: center; justify-content: center; color: #94a3b8; font-size: 8px; }
        .info-grid { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 4px 20px; flex: 1; font-size: 10px; }
        .info-grid .label { color: #64748b; font-weight: 600; }
        .info-grid .value { font-weight: 700; }

        /* Table */
        table { width: 100%; border-collapse: collapse; margin-bottom: 12px; }
        th { background: #4f46e5; color: #fff; padding: 6px 8px; font-size: 9px; text-transform: uppercase; letter-spacing: .5px; text-align: left; }
        td { padding: 5px 8px; border-bottom: 1px solid #e2e8f0; font-size: 10px; }
        tr:nth-child(even) td { background: #f8fafc; }
        tfoot td { font-weight: 700; border-top: 2px solid #4f46e5; background: #eef2ff !important; }

        /* Summary */
        .summary-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 8px; margin-bottom: 14px; }
        .summary-item { background: #f1f5f9; border-radius: 8px; padding: 8px 10px; text-align: center; }
        .summary-item .s-label { font-size: 8px; color: #64748b; text-transform: uppercase; font-weight: 600; }
        .summary-item .s-value { font-size: 16px; font-weight: 800; color: #4f46e5; }

        /* Footer */
        .footer { margin-top: 20px; display: flex; justify-content: space-between; align-items: flex-end; border-top: 1px solid #e2e8f0; padding-top: 10px; }
        .signature { text-align: center; }
        .signature .line { width: 140px; border-top: 1px solid #1e293b; margin-top: 40px; padding-top: 4px; font-size: 9px; }
    </style>
</head>
<body>
<div class="page">
    <div class="header">
        @if(school_logo_url())<img src="{{ school_logo_url() }}" class="logo" alt="">@endif
        <div class="school-info">
            <h1>{{ school_setting('school_name') ?? 'SHAFIESTA' }}</h1>
            <p>{{ school_setting('address') }}<br>{{ school_setting('phone') }} · {{ school_setting('email') }}</p>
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
            <div><span class="label">Exam:</span> <span class="value">{{ $exam->name }}</span></div>
            <div><span class="label">Session:</span> <span class="value">{{ $exam->academicYear?->name }}</span></div>
            <div><span class="label">Position:</span> <span class="value">{{ $position }} of {{ $totalStudents }}</span></div>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>Subject</th>
                <th style="text-align:center">Full Marks</th>
                <th style="text-align:center">Obtained</th>
                <th style="text-align:center">Grade</th>
                <th style="text-align:center">GPA</th>
            </tr>
        </thead>
        <tbody>
            @foreach($marks as $m)
                @php
                    $pct = $m->subject->full_marks > 0 ? $m->obtained_marks / $m->subject->full_marks * 100 : 0;
                @endphp
                <tr>
                    <td>{{ $m->subject->name }}</td>
                    <td style="text-align:center">{{ $m->subject->full_marks }}</td>
                    <td style="text-align:center;font-weight:700">{{ $m->obtained_marks }}</td>
                    <td style="text-align:center"><span style="background:#4f46e5;color:#fff;padding:1px 8px;border-radius:4px;font-size:9px">{{ $m->grade ?? \App\Support\Grade::letter($pct) }}</span></td>
                    <td style="text-align:center">{{ number_format(\App\Support\Grade::point($pct), 1) }}</td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <td>Total</td>
                <td style="text-align:center">{{ $totalFull }}</td>
                <td style="text-align:center">{{ $totalObtained }}</td>
                <td style="text-align:center"><span style="background:#4f46e5;color:#fff;padding:1px 8px;border-radius:4px;font-size:9px">{{ $grade }}</span></td>
                <td style="text-align:center">{{ number_format($gpa, 1) }}</td>
            </tr>
        </tfoot>
    </table>

    <div class="summary-grid">
        <div class="summary-item">
            <div class="s-label">Total Marks</div>
            <div class="s-value">{{ $totalObtained }}/{{ $totalFull }}</div>
        </div>
        <div class="summary-item">
            <div class="s-label">Percentage</div>
            <div class="s-value">{{ number_format($percentage, 1) }}%</div>
        </div>
        <div class="summary-item">
            <div class="s-label">GPA</div>
            <div class="s-value">{{ number_format($gpa, 1) }}</div>
        </div>
        <div class="summary-item">
            <div class="s-label">Attendance</div>
            <div class="s-value">{{ $totalDays }} days</div>
        </div>
    </div>

    <div style="background:#f8fafc;border-radius:8px;padding:8px 12px;font-size:9px;color:#64748b;margin-bottom:14px">
        <strong>Grading Scale:</strong> A+ (80-100, GPA 5.0) · A (70-79, GPA 4.0) · A- (60-69, GPA 3.5) · B (50-59, GPA 3.0) · C (40-49, GPA 2.0) · D (33-39, GPA 1.0) · F (Below 33, GPA 0.0)
    </div>

    <div class="footer">
        <div class="signature">
            <div class="line">Class Teacher's Signature</div>
        </div>
        <div class="signature">
            <div class="line">{{ school_setting('principal_name') ?? 'Principal' }}<br><span style="font-size:8px;color:#64748b">Principal's Signature</span></div>
        </div>
    </div>

    <div style="text-align:center;margin-top:12px;font-size:8px;color:#94a3b8">
        Generated by {{ school_setting('school_name') ?? 'SHAFIESTA' }} · {{ now()->format('d M Y, h:i A') }}
    </div>
</div>
</body>
</html>
