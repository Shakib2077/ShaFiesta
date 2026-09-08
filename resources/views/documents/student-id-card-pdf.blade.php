@php
    $info = school_info();
    $logo = school_logo_url();
    $qrUrl = route('verify.student', $student->student_id);
@endphp
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<style>
    body { margin: 0; padding: 0; font-family: sans-serif; }
    .card { width: 100%; height: 100%; border: 2px solid #1e40af; border-radius: 10px; overflow: hidden; }
    .header { background: #1e40af; color: #fff; text-align: center; padding: 8px 10px; }
    .header h2 { margin: 0; font-size: 14px; }
    .header p { margin: 2px 0 0; font-size: 9px; opacity: .85; }
    .body { display: flex; padding: 10px; gap: 10px; }
    .photo img { width: 65px; height: 72px; object-fit: cover; border-radius: 5px; border: 1px solid #ccc; }
    .info { flex: 1; font-size: 10px; line-height: 1.7; }
    .info .name { font-size: 13px; font-weight: bold; margin-bottom: 3px; }
    .info span { color: #666; }
    .qr { text-align: center; }
    .qr img { width: 60px; height: 60px; }
    .qr small { display: block; font-size: 7px; color: #999; margin-top: 2px; }
    .footer { text-align: center; font-size: 8px; color: #999; border-top: 1px solid #eee; padding: 3px; }
</style>
</head>
<body>
<div class="card">
    <div class="header">
        @if($logo)
            <img src="{{ $logo }}" style="height:28px;width:28px;object-fit:contain;border-radius:50%;vertical-align:middle;margin-right:5px;background:#fff;padding:1px">
        @endif
        <h2>{{ $info['school_name'] ?? 'SHAFIESTA' }}</h2>
        <p>{{ $info['school_address'] ?? '' }}</p>
    </div>
    <div class="body">
        <div class="photo">
            @if($student->photo)
                <img src="{{ public_path('storage/' . $student->photo) }}" alt="">
            @else
                <div style="width:65px;height:72px;background:#f1f5f9;display:flex;align-items:center;justify-content:center;font-size:24px;color:#94a3b8;">👤</div>
            @endif
        </div>
        <div class="info">
            <div class="name">{{ $student->name }}</div>
            <div><span>ID:</span> {{ $student->student_id }}</div>
            <div><span>Adm No:</span> {{ $student->admission_number }}</div>
            <div><span>Class:</span> {{ $student->schoolClass?->name ?? '-' }} {{ $student->section ? '- ' . $student->section->name : '' }}</div>
            <div><span>Roll:</span> {{ $student->roll ?? '-' }}</div>
            <div><span>Year:</span> {{ $student->academicYear?->name ?? '-' }}</div>
        </div>
        <div class="qr">
            <img src="data:image/png;base64,{{ base64_encode((new \chillerlan\QRCode\QRCode)->render($qrUrl)) }}">
            <small>Scan to verify</small>
        </div>
    </div>
    <div class="footer">
        {{ $info['school_phone'] ?? '' }} · {{ $info['school_email'] ?? '' }}
    </div>
</div>
</body>
</html>
