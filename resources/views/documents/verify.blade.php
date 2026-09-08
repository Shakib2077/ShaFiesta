<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document Verification — {{ $number }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.2/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { background: #f1f5f9; min-height: 100vh; display: flex; align-items: center; justify-content: center; }
        .verify-card { max-width: 420px; width: 100%; background: #fff; border-radius: 16px; box-shadow: 0 4px 24px rgba(0,0,0,.08); overflow: hidden; }
        .verify-header { padding: 24px; text-align: center; }
        .verify-body { padding: 24px; text-align: center; }
        .status-icon { width: 80px; height: 80px; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 16px; font-size: 2rem; }
        .verified { background: #dcfce7; color: #16a34a; }
        .not-found { background: #fee2e2; color: #dc2626; }
    </style>
</head>
<body>
<div class="verify-card">
    <div class="verify-header" style="background:linear-gradient(135deg,#1e3a5f,#2563eb)">
        <h5 class="text-white mb-0 fw-bold">{{ school_setting('school_name', 'SHAFIESTA') }}</h5>
        <small class="text-white-50">Document Verification System</small>
    </div>
    <div class="verify-body">
        @if($certificate)
            <div class="status-icon verified"><i class="bi bi-check-circle-fill"></i></div>
            <h5 class="text-success fw-bold mb-2">Verified</h5>
            <p class="text-muted mb-3">This document is authentic and has been verified.</p>
            <div class="text-start" style="background:#f8fafc;border-radius:10px;padding:16px;font-size:.9rem;line-height:1.8">
                <div><strong>Certificate No:</strong> {{ $certificate->certificate_number }}</div>
                <div><strong>Type:</strong> {{ \App\Models\Certificate::CERTIFICATE_TYPES[$certificate->certificate_type] ?? ucfirst($certificate->certificate_type) }}</div>
                <div><strong>Issued To:</strong> {{ $certificate->issued_to }}</div>
                <div><strong>Title:</strong> {{ $certificate->title }}</div>
                <div><strong>Issue Date:</strong> {{ $certificate->issued_date?->format('d M Y') ?? 'N/A' }}</div>
                <div><strong>Issued By:</strong> {{ school_setting('school_name', 'SHAFIESTA') }}</div>
            </div>
        @else
            <div class="status-icon not-found"><i class="bi bi-x-circle-fill"></i></div>
            <h5 class="text-danger fw-bold mb-2">Not Found</h5>
            <p class="text-muted mb-3">No certificate with number <code>{{ $number }}</code> was found in our system.</p>
            <p class="text-muted small">Please verify the QR code or certificate number and try again.</p>
        @endif
    </div>
    <div class="text-center pb-3">
        <small class="text-muted">Powered by <strong>SHAFIESTA</strong> School Management System</small>
    </div>
</div>
</body>
</html>
