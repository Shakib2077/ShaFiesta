@extends('layouts.app')

@section('title', 'Settings')
@section('content')

<div class="page-head">
    <div>
        <h1 class="page-title">School Settings</h1>
        <div class="page-sub">Configure branding, identity and academic preferences. Changes appear everywhere instantly.</div>
    </div>
    <span class="badge text-bg-light border fs-8 px-3 py-2"><i class="bi bi-arrow-repeat me-1"></i>Auto-applied across the system</span>
</div>

<div class="row g-4">
    {{-- Side navigation --}}
    <div class="col-lg-3">
        <div class="sf-card p-2">
            <div class="nav flex-column nav-pills sf-tabs gap-1" role="tablist">
                @foreach(settings_groups() as $key => $group)
                    <button class="nav-link text-start {{ $loop->first ? 'active' : '' }}" data-bs-toggle="pill" data-bs-target="#tab-{{ $key }}" type="button">
                        <i class="bi {{ $group['icon'] }} me-2"></i>{{ $group['label'] }}
                    </button>
                @endforeach
                <div class="alert alert-info py-2 px-3 fs-8 border-0 mt-3 mb-1">
                    <i class="bi bi-info-circle me-1"></i>
                    The configured school name, logo and details automatically flow into the dashboard, ID cards, fee invoices, notices and PDF reports.
                </div>
            </div>
        </div>
    </div>

    {{-- Content --}}
    <div class="col-lg-9">
        <div class="tab-content">
            {{-- School Information --}}
            <div class="tab-pane fade show active" id="tab-general">
                <div class="sf-card">
                    <div class="card-header"><i class="bi bi-building me-2 text-primary"></i>School Information</div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('settings.update') }}" class="row g-3">
                            @csrf
                            <div class="col-md-8">
                                <x-input name="school_name" label="School name" value="{{ $settings['school_name'] ?? '' }}" required placeholder="e.g. SHAFIESTA International School" />
                            </div>
                            <div class="col-md-4">
                                <x-input name="established_year" label="Established year" value="{{ $settings['established_year'] ?? '' }}" placeholder="2010" />
                            </div>
                            <div class="col-md-6">
                                <x-input name="principal_name" label="Principal name" value="{{ $settings['principal_name'] ?? '' }}" placeholder="e.g. Prof. Dr. Jane Doe" />
                            </div>
                            <div class="col-md-6">
                                <x-input name="motto" label="School motto" value="{{ $settings['motto'] ?? '' }}" placeholder="Education for Excellence" />
                            </div>
                            <div class="col-md-12">
                                <x-input name="address" label="Address" value="{{ $settings['address'] ?? '' }}" placeholder="Street, City, Country" />
                            </div>
                            <div class="col-md-4">
                                <x-input name="phone" label="Phone" value="{{ $settings['phone'] ?? '' }}" placeholder="+880 ..." />
                            </div>
                            <div class="col-md-4">
                                <x-input name="email" label="Email" type="email" value="{{ $settings['email'] ?? '' }}" placeholder="office@school.edu" />
                            </div>
                            <div class="col-md-4">
                                <x-input name="website" label="Website" value="{{ $settings['website'] ?? '' }}" placeholder="www.school.edu" />
                            </div>
                            <div class="col-md-6">
                                <x-input name="signature_name" label="Report card signature" value="{{ $settings['signature_name'] ?? '' }}" hint="Printed under "Report Card" and official documents." />
                            </div>
                            <div class="col-12">
                                <button class="btn btn-primary px-4"><i class="bi bi-check-lg me-1"></i>Save School Information</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            {{-- Logo & Branding --}}
            <div class="tab-pane fade" id="tab-branding">
                <div class="sf-card">
                    <div class="card-header"><i class="bi bi-image me-2 text-primary"></i>Logo & Branding</div>
                    <div class="card-body">
                        <div class="row g-4 mb-3">
                            <div class="col-md-4">
                                <div class="text-center p-3 bg-body-tertiary rounded-3">
                                    <div class="mb-2 text-soft fs-8 fw-semibold">Current Logo</div>
                                    @if($logo = school_logo_url())
                                        <img src="{{ $logo }}" alt="School logo" style="max-height:90px;max-width:180px">
                                    @else
                                        <span class="brand-logo mx-auto"><i class="bi bi-mortarboard-fill"></i></span>
                                        <div class="text-soft fs-8 mt-2">No logo uploaded</div>
                                    @endif
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="text-center p-3 bg-body-tertiary rounded-3">
                                    <div class="mb-2 text-soft fs-8 fw-semibold">Current Favicon</div>
                                    <img src="{{ school_favicon_url() }}" alt="favicon" style="height:44px;width:44px">
                                </div>
                            </div>
                            <div class="col-md-4 d-flex align-items-center">
                                <div class="alert alert-light border fs-8 mb-0 w-100 py-2">
                                    <i class="bi bi-lightning-charge text-warning me-1"></i>
                                    New uploads replace the old files instantly across the dashboard, ID cards, invoices and notices.
                                </div>
                            </div>
                        </div>

                        <form method="POST" action="{{ route('settings.branding') }}" enctype="multipart/form-data" class="row g-3">
                            @csrf
                            <div class="col-md-6">
                                <label for="school_logo" class="form-label">School logo</label>
                                <input type="file" name="school_logo" id="school_logo" class="form-control" accept="image/*">
                                <div class="form-text">PNG, JPG, WebP or SVG · max 2 MB · square works best</div>
                            </div>
                            <div class="col-md-6">
                                <label for="school_favicon" class="form-label">Favicon</label>
                                <input type="file" name="school_favicon" id="school_favicon" class="form-control" accept="image/*,.ico">
                                <div class="form-text">Small icon shown in the browser tab · max 1 MB</div>
                            </div>
                            <div class="col-md-4">
                                <x-select name="date_format" label="Date format" :options="['d/m/Y' => 'Day / Month / Year (31/12/2026)', 'm/d/Y' => 'Month / Day / Year (12/31/2026)', 'Y-m-d' => 'Year / Month / Day (2026-12-31)']" value="{{ $settings['date_format'] ?? 'd/m/Y' }}" />
                            </div>
                            <div class="col-12">
                                <button class="btn btn-primary px-4"><i class="bi bi-upload me-1"></i>Update Branding</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            {{-- Academic --}}
            <div class="tab-pane fade" id="tab-academic">
                <div class="sf-card">
                    <div class="card-header"><i class="bi bi-calendar3 me-2 text-primary"></i>Academic Year & Attendance</div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('settings.academic') }}" class="row g-3">
                            @csrf
                            <div class="col-md-6">
                                <x-select name="academic_year_id" label="Current academic year" :options="$academicYears->pluck('name', 'id')" value="{{ $settings['academic_year_id'] ?? '' }}" placeholder="— Auto (active year) —" hint="Used as the default for new admissions, invoices and attendance." />
                            </div>
                            <div class="col-md-6">
                                <x-input name="attendance_threshold" label="Attendance alert threshold (%)" type="number" min="1" max="100" value="{{ $settings['attendance_threshold'] ?? 75 }}" hint="Students below this % are flagged “Needs Attention”." />
                            </div>
                            <div class="col-12">
                                <button class="btn btn-primary px-4"><i class="bi bi-check-lg me-1"></i>Save Academic Preferences</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            {{-- Invoice & Finance --}}
            <div class="tab-pane fade" id="tab-invoice">
                <div class="sf-card">
                    <div class="card-header"><i class="bi bi-receipt me-2 text-primary"></i>Invoice & Finance</div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('settings.invoice') }}" class="row g-3">
                            @csrf
                            <div class="col-md-6">
                                <x-select name="currency" label="Currency symbol" :options="['$' => 'USD $', '৳' => 'Taka ৳', '₹' => 'Rupee ₹', '£' => 'Pound £', '€' => 'Euro €', '₦' => 'Naira ₦']" value="{{ $settings['currency'] ?? '$' }}" />
                            </div>
                            <div class="col-md-6">
                                <x-input name="currency_code" label="Currency code" value="{{ $settings['currency_code'] ?? 'USD' }}" maxlength="10" />
                            </div>
                            <div class="col-12">
                                <x-textarea name="invoice_footer" label="Invoice footer note" rows="3" value="{{ $settings['invoice_footer'] ?? '' }}" hint="Shown at the bottom of fee invoices and receipts." />
                            </div>
                            <div class="col-12">
                                <button class="btn btn-primary px-4"><i class="bi bi-check-lg me-1"></i>Save Finance Preferences</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
