<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>ID Card</title>
    <style>
        * { font-family: DejaVu Sans, sans-serif; }
        body { margin: 0; padding: 0; }
        .card {
            width: 100%;
            border: 1.6px solid #1e3a8a;
            border-radius: 14px;
            overflow: hidden;
        }
        .top { background: #1e3a8a; color: #fff; padding: 10px 14px; }
        .top table { width: 100%; }
        .logo { width: 42px; height: 42px; border-radius: 8px; }
        .logo-placeholder { width: 42px; height: 42px; border-radius: 8px; background: #fff; color:#1e3a8a; text-align:center; font-weight:800; line-height:42px; }
        .school-name { font-size: 16px; font-weight: 800; }
        .motto { font-size: 9px; color: #c7d2fe; }
        .body { padding: 12px 14px; }
        .photo { width: 80px; height: 96px; object-fit: cover; border: 1.5px solid #e2e8f0; border-radius: 8px; }
        .rows { width: 100%; }
        .rl { padding: 3px 0; border-bottom: 1px dotted #cbd5e1; font-size: 11px; }
        .k { color: #64748b; width: 78px; font-size: 9.5px; }
        .v { font-weight: 700; color: #0f172a; }
        .footer { padding: 0 14px 10px; }
        .qr img { width: 62px; }
    </style>
</head>
<body>
<div class="card">
    <div class="top">
        <table cellpadding="0" cellspacing="0"><tr>
            <td style="width:52px">
                @if($logo = school_logo_url())
                    <img class="logo" src="{{ public_path('storage/'.school_setting('school_logo')) }}" alt="">
                @else
                    <div class="logo-placeholder">SF</div>
                @endif
            </td>
            <td>
                <div class="school-name">{{ school_setting('school_name') }}</div>
                <div class="motto">{{ school_setting('motto') }} · Est. {{ school_setting('established_year') }}</div>
            </td>
        </tr></table>
    </div>
    <div class="body">
        <table cellpadding="0" cellspacing="0"><tr>
            <td style="width:96px">
                @if($student->photo && is_file(public_path('storage/'.$student->photo)))
                    <img class="photo" src="{{ public_path('storage/'.$student->photo) }}" alt="">
                @else
                    <div style="width:80px;height:96px;border:1.5px dashed #cbd5e1;color:#94a3b8;font-size:9px;text-align:center;line-height:96px">Photo</div>
                @endif
            </td>
            <td>
                <table class="rows" cellpadding="0" cellspacing="0">
                    <tr class="rl"><td class="k">Name</td><td class="v">{{ $student->name }}</td></tr>
                    <tr class="rl"><td class="k">Student ID</td><td class="v">{{ $student->student_id }}</td></tr>
                    <tr class="rl"><td class="k">Admission</td><td class="v">{{ $student->admission_number }}</td></tr>
                    <tr class="rl"><td class="k">Class</td><td class="v">{{ $student->full_class_name }}</td></tr>
                    <tr class="rl"><td class="k">Roll</td><td class="v">{{ $student->roll ?: '—' }}</td></tr>
                    <tr class="rl"><td class="k">Session</td><td class="v">{{ $student->academicYear?->name ?: (current_academic_year()?->name ?: '—') }}</td></tr>
                </table>
            </td>
        </tr></table>
    </div>
    <div class="footer">
        <table cellpadding="0" cellspacing="0"><tr>
            <td class="qr"><img src="{{ $qr }}" alt=""></td>
            <td style="font-size:8.5px;color:#64748b;text-align:right">
                {{ school_setting('address') }}<br>
                {{ school_setting('phone') }} · {{ school_setting('email') }}<br>
                This card is the property of {{ school_setting('school_name') }}.
            </td>
        </tr></table>
    </div>
</div>
</body>
</html>
