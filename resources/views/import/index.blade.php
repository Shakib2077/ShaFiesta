@extends('layouts.app')
@section('title', 'Import Center')

@section('content')
<div class="page-head"><div><h1 class="page-title">Import Center</h1><p class="page-sub">Bulk import data from CSV files with validation</p></div></div>

@if(session('success'))
    <div class="alert alert-success py-2 fs-7 alert-auto"><i class="bi bi-check-circle me-1"></i> {{ session('success') }}</div>
@endif
@if(session('error'))
    <div class="alert alert-danger py-2 fs-7 alert-auto"><i class="bi bi-x-circle me-1"></i> {{ session('error') }}</div>
@endif
@if(session('importErrors') && count(session('importErrors')))
    <div class="alert alert-warning py-2 fs-7"><i class="bi bi-exclamation-triangle me-1"></i> {{ count(session('importErrors')) }} row(s) failed: <ul class="mb-0 mt-1">@foreach(session('importErrors') as $e)<li class="fs-8">{{ $e }}</li>@endforeach</ul></div>
@endif

<div class="row g-4">
    @php
        $types = [
            ['type' => 'students', 'icon' => 'bi-people', 'color' => 'primary', 'title' => 'Students', 'desc' => 'Import student records with class assignment'],
            ['type' => 'teachers', 'icon' => 'bi-person-badge', 'color' => 'success', 'title' => 'Teachers', 'desc' => 'Import teacher records with designations'],
            ['type' => 'staff', 'icon' => 'bi-person-lines-fill', 'color' => 'info', 'title' => 'Staff', 'desc' => 'Import non-teaching staff records'],
            ['type' => 'marks', 'icon' => 'bi-pencil-square', 'color' => 'warning', 'title' => 'Marks', 'desc' => 'Bulk import exam marks by student ID'],
            ['type' => 'fees', 'icon' => 'bi-cash-stack', 'color' => 'danger', 'title' => 'Fees', 'desc' => 'Import fee assignments for students'],
        ];
    @endphp
    @foreach($types as $t)
        <div class="col-md-4">
            <div class="sf-card h-100">
                <div class="card-body text-center p-4">
                    <div class="stat-tile-{{ $t['color'] == 'primary' ? '1' : ($t['color'] == 'success' ? '6' : ($t['color'] == 'info' ? '2' : ($t['color'] == 'warning' ? '4' : '5'))) }} rounded-4 p-3 d-inline-flex mb-3" style="font-size:1.8rem">
                        <i class="bi {{ $t['icon'] }}"></i>
                    </div>
                    <h5 class="fw-bold">{{ $t['title'] }}</h5>
                    <p class="fs-8 text-soft mb-3">{{ $t['desc'] }}</p>
                    <div class="d-grid gap-2">
                        <a href="{{ route('import.template', $t['type']) }}" class="btn btn-sm btn-soft-primary"><i class="bi bi-download me-1"></i> Download Template</a>
                        <form method="POST" action="{{ route('import.preview') }}" enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" name="import_type" value="{{ $t['type'] }}">
                            <input type="file" name="file" accept=".csv,.txt" class="form-control form-control-sm mb-2" required onchange="this.form.submit()">
                            <button type="submit" class="btn btn-sm btn-primary w-100"><i class="bi bi-upload me-1"></i> Upload & Preview</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
</div>
@endsection
