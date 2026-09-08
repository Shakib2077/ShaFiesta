<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Verification — {{ $studentId }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.2/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { background: #f1f5f9; min-height: 100vh; display: flex; align-items: center; justify-content: center; }
        .verify-card { max-width: 420px; width: 100%; background: #fff; border-radius: 16px; box-shadow: 0 4px 24px rgba(0,0,0,.08); overflow: hidden; }
    </style>
</head>
<body>
<div class="verify-card">
    <div class="p-4 text-center" style="background:linear-gradient(135deg,#1e3a5f,#2563eb)">
        <h5 class="text-white mb-0 fw-bold">{{ school_setting('school_name', 'SHAFIESTA') }}</h5>
        <small class="text-white-50">Student ID Verification</small>
    </div>
    <div class="p-4 text-center">
        @if($student)
            <div class="mb-3">
                @if($student->photo)
                    <img src="{{ asset('storage/'.$student->photo) }}" style="width:80px;height:80px;border-radius:50%;object-fit:cover;border:3px solid #16a34a">
                @else
                    <div style="width:80px;height:80px;border-radius:50%;background:#dcfce7;display:flex;align-items:center;justify-content:center;margin:0 auto;font-size:2rem;color:#16a34a"><i class="bi bi-person-fill"></i></div>
                @endif
            </div>
            <h5 class="text-success fw-bold mb-1"><i class="bi bi-check-circle-fill"></i> Verified Student</h5>
            <p class="text-muted mb-3">Student ID: <code>{{ $student->student_id }}</code></p>
            <div class="text-start" style="background:#f8fafc;border-radius:10px;padding:16px;font-size:.9rem;line-height:1.8">
                <div><strong>Name:</strong> {{ $student->name }}</div>
                <div><strong>Admission No:</strong> {{ $student->admission_number }}</div>
                <div><strong>Class:</strong> {{ $student->schoolClass?->name ?? '-' }} {{ $student->section ? '- '.$student->section->name : '' }}</div>
                <div><strong>Roll:</strong> {{ $student->roll ?? '-' }}</div>
                <div><strong>Academic Year:</strong> {{ $student->academicYear?->name ?? '-' }}</div>
                <div><strong>Status:</strong> <span class="badge text-bg-success">{{ ucfirst($student->status) }}</span></div>
            </div>
        @else
            <div style="width:80px;height:80px;border-radius:50%;background:#fee2e2;display:flex;align-items:center;justify-content:center;margin:0 auto 16px;font-size:2rem;color:#dc2626"><i class="bi bi-x-circle-fill"></i></div>
            <h5 class="text-danger fw-bold mb-2">Student Not Found</h5>
            <p class="text-muted">No student with ID <code>{{ $studentId }}</code> was found.</p>
        @endif
    </div>
    <div class="text-center pb-3"><small class="text-muted">Powered by <strong>SHAFIESTA</strong></small></div>
</div>
</body>
</html>
