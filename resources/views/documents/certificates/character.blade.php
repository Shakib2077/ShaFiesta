@extends('layouts.app')
@section('title', 'Certificate Preview — ' . $certificate->certificate_number)
@section('content')
<div class="page-head d-flex justify-content-between align-items-center">
    <div><h1 class="page-title">Certificate Preview</h1><p class="page-sub">{{ $certificate->certificate_number }} — {{ $certificate->certificate_type }}</p></div>
    <div class="d-flex gap-2">
        <a href="{{ route('documents.certificate.pdf', $certificate) }}" class="btn btn-primary btn-sm"><i class="bi bi-download"></i> Download PDF</a>
        <button onclick="window.print()" class="btn btn-outline-secondary btn-sm"><i class="bi bi-printer"></i> Print</button>
        <a href="{{ route('documents.certificates') }}" class="btn btn-outline-secondary btn-sm">Back</a>
    </div>
</div>
<div class="sf-card p-4">
    @php
        $info = school_info();
        $logo = school_logo_url();
    @endphp
    <div class="d-flex justify-content-center">
        <div style="max-width:700px;width:100%;border:3px double #1e3a5f;padding:50px;text-align:center;position:relative;background:#fff">
            <div style="position:absolute;top:15px;left:15px;right:15px;bottom:15px;border:1px solid #c9a96e;pointer-events:none"></div>
            <div style="font-size:10px;color:#999;position:absolute;top:25px;right:30px">No: {{ $certificate->certificate_number }}</div>
            @if($logo)<img src="{{ $logo }}" style="height:70px;margin-bottom:15px">@endif
            <h1 style="font-size:26px;color:#1e3a5f;margin:5px 0;letter-spacing:2px;font-family:Georgia,serif">{{ $info['school_name'] ?? 'SHAFIESTA' }}</h1>
            <p style="font-size:14px;color:#c9a96e;font-style:italic;margin:5px 0 15px">{{ $info['school_address'] ?? '' }}</p>
            <h2 style="font-size:20px;color:#1e3a5f;text-transform:uppercase;letter-spacing:3px;margin-bottom:20px">{{ \App\Models\Certificate::CERTIFICATE_TYPES[$certificate->certificate_type] ?? 'Certificate' }}</h2>
            <div style="text-align:justify;font-size:14px;line-height:2;max-width:550px;margin:0 auto 40px;color:#333">
                This is to certify that <strong style="color:#1e3a5f">{{ $certificate->issued_to }}</strong>
                {{ $certificate->student && $certificate->student->schoolClass ? 'was a student of '.$certificate->student->schoolClass->name.($certificate->student->section ? ' - '.$certificate->student->section->name : '') : '' }}.
                <br><br>
                {{ $certificate->reason ? $certificate->reason.'.' : 'This certificate is issued for official purposes.' }}
                <br><br>
                We wish him/her all the best for future endeavors.
            </div>
            <div style="display:flex;justify-content:space-between;align-items:flex-end;padding:0 30px;margin-top:60px">
                <div style="font-size:12px;color:#666">Date: {{ $certificate->issued_date?->format('d/m/Y') ?? now()->format('d/m/Y') }}</div>
                <div style="text-align:center;font-size:12px;color:#666">
                    @if($info['report_card_signature'])<img src="{{ asset('storage/'.$info['report_card_signature']) }}" style="height:40px"><br>@endif
                    <strong>{{ $certificate->issued_by ?? $info['principal_name'] ?? 'Principal' }}</strong><br>{{ $info['school_name'] ?? '' }}
                </div>
            </div>
        </div>
    </div>
</div>
<style>@media print{.sf-sidebar,.sf-topbar,.page-head,.sf-footer{display:none!important}.sf-main{margin:0!important;padding:0!important}}</style>
@endsection
