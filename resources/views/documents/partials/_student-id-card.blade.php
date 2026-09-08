@php
    $info = school_info();
    $logo = school_logo_url();
    $qrUrl = route('verify.student', $student->student_id);
@endphp
<div class="id-card-wrapper d-flex justify-content-center">
    <div class="id-card" style="width:340px;min-height:210px;border:2px solid var(--bs-primary);border-radius:12px;overflow:hidden;background:#fff;font-family:'Segoe UI',sans-serif;">
        {{-- Header --}}
        <div class="text-center py-2" style="background:var(--bs-primary);color:#fff">
            <div class="d-flex align-items-center justify-content-center gap-2">
                @if($logo)
                    <img src="{{ $logo }}" alt="Logo" style="height:36px;width:36px;object-fit:contain;border-radius:50%;background:#fff;padding:2px">
                @endif
                <div>
                    <div class="fw-bold" style="font-size:.95rem;line-height:1.1">{{ $info['school_name'] ?? 'SHAFIESTA' }}</div>
                    <div style="font-size:.65rem;opacity:.85">{{ $info['school_address'] ?? '' }}</div>
                </div>
            </div>
        </div>
        {{-- Body --}}
        <div class="d-flex p-3 gap-3">
            <div class="text-center">
                @if($student->photo)
                    <img src="{{ $student->photo_url }}" alt="{{ $student->name }}"
                         style="width:72px;height:80px;object-fit:cover;border-radius:6px;border:1px solid #ddd">
                @else
                    <div style="width:72px;height:80px;border-radius:6px;border:1px solid #ddd;background:#f1f5f9;display:flex;align-items:center;justify-content:center;font-size:1.4rem;color:#94a3b8">
                        <i class="bi bi-person-fill"></i>
                    </div>
                @endif
            </div>
            <div class="flex-grow-1" style="font-size:.75rem;line-height:1.6">
                <div class="fw-bold" style="font-size:.9rem">{{ $student->name }}</div>
                <div><span class="text-muted">ID:</span> {{ $student->student_id }}</div>
                <div><span class="text-muted">Adm No:</span> {{ $student->admission_number }}</div>
                <div><span class="text-muted">Class:</span> {{ $student->full_class_name ?? '-' }}</div>
                <div><span class="text-muted">Roll:</span> {{ $student->roll ?? '-' }} | <span class="text-muted">Year:</span> {{ $student->academicYear?->name ?? '-' }}</div>
            </div>
            <div class="text-center">
                {!! (new \chillerlan\QRCode\QRCode)->render($qrUrl) !!}
                <div style="font-size:.55rem;color:#64748b">Scan to verify</div>
            </div>
        </div>
        {{-- Footer --}}
        <div class="text-center py-1" style="font-size:.6rem;color:#94a3b8;border-top:1px solid #e2e8f0">
            {{ $info['school_phone'] ?? '' }} · {{ $info['school_email'] ?? '' }}
        </div>
    </div>
</div>
<style>
    @media print {
        .sf-sidebar, .sf-topbar, .page-head, .sf-footer { display: none !important; }
        .sf-main { margin: 0 !important; padding: 0 !important; }
        .id-card-wrapper { padding: 0; }
    }
</style>
