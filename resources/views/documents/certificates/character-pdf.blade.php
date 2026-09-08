@php $info = school_info(); $logo = school_logo_url(); @endphp
<!DOCTYPE html>
<html><head><meta charset="utf-8">
<style>
body{margin:0;padding:40px;font-family:Georgia,'Times New Roman',serif;background:#fff}
.page{width:100%;min-height:900px;border:3px double #1e3a5f;padding:50px;position:relative;text-align:center}
.border-inner{position:absolute;top:15px;left:15px;right:15px;bottom:15px;border:1px solid #c9a96e;pointer-events:none}
.logo{margin-bottom:15px}.logo img{height:70px;object-fit:contain}
h1{font-size:26px;color:#1e3a5f;margin:5px 0;letter-spacing:2px}
h2{font-size:18px;color:#c9a96e;font-weight:normal;margin:5px 0 20px;font-style:italic}
.subtitle{font-size:20px;color:#1e3a5f;margin-bottom:25px;font-weight:bold;text-transform:uppercase;letter-spacing:3px}
.body{text-align:justify;font-size:14px;line-height:2;color:#333;max-width:550px;margin:0 auto 40px}
.body .name{font-weight:bold;color:#1e3a5f;font-size:16px}
.footer{display:flex;justify-content:space-between;align-items:flex-end;margin-top:80px;padding:0 30px}
.sig{text-align:center;font-size:12px;color:#666}.sig img{height:40px}
.date{font-size:12px;color:#666}
.cert-no{position:absolute;top:25px;right:30px;font-size:10px;color:#999}
.seal{position:absolute;bottom:30px;right:80px;width:60px;height:60px;border-radius:50%;border:2px solid #c9a96e;display:flex;align-items:center;justify-content:center;font-size:8px;color:#c9a96e;text-align:center;line-height:1.2}
</style></head><body>
<div class="page">
<div class="border-inner"></div>
<div class="cert-no">No: {{ $certificate->certificate_number }}</div>
<div class="logo">@if($logo)<img src="{{ $logo }}">@endif</div>
<h1>{{ $info['school_name'] ?? 'SHAFIESTA' }}</h1>
<h2>{{ $info['school_address'] ?? '' }}</h2>
<div class="subtitle">Character Certificate</div>
<div class="body">
    This is to certify that <span class="name">{{ $certificate->issued_to }}</span>
    @if($certificate->student)
        bearing {{ $certificate->student->student_id ? 'ID No. '.$certificate->student->student_id : '' }}
        @if($certificate->student->schoolClass)
            , studying in {{ $certificate->student->schoolClass->name }}{{ $certificate->student->section ? ' - '.$certificate->student->section->name : '' }}
        @endif
    @endif
    , has been a student of this institution.
    <br><br>
    It is further certified that during the period of his/her study at this school, his/her general conduct and character has been
    <strong>satisfactory and good</strong>.
    @if($certificate->reason) <br><br>Remarks: {{ $certificate->reason }} @endif
    <br><br>
    We wish him/her all the best for future endeavors.
</div>
<div class="footer">
    <div class="date">Date: {{ $certificate->issued_date?->format('d/m/Y') ?? now()->format('d/m/Y') }}</div>
    <div class="sig">
        @if($info['report_card_signature'])<img src="{{ public_path('storage/'.$info['report_card_signature']) }}" style="height:40px"><br>@endif
        <strong>{{ $certificate->issued_by ?? $info['principal_name'] ?? 'Principal' }}</strong><br>
        {{ $info['school_name'] ?? '' }}
    </div>
</div>
<div class="seal">SCHOOL<br>SEAL</div>
</div>
</body></html>
