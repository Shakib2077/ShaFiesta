@extends('layouts.app')

@section('title', $staff->name)
@section('content')

<div class="page-head">
    <div>
        <h1 class="page-title">{{ $staff->name }}</h1>
        <div class="page-sub">{{ $staff->staff_id }} · {{ $staff->designation }}</div>
    </div>
    <div class="toolbar">
        <a href="{{ route('staff.index') }}" class="btn btn-light border"><i class="bi bi-arrow-left me-1"></i>Back</a>
        <a href="{{ route('staff.edit', $staff) }}" class="btn btn-soft-primary"><i class="bi bi-pencil me-1"></i>Edit</a>
        <span class="badge text-bg-{{ $staff->status_badge }} fs-7 px-3 py-2">{{ ucfirst($staff->status) }}</span>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-4">
        <div class="sf-card">
            <div class="card-body text-center p-4">
                <x-person-avatar :model="$staff" size="xl" />
                <h4 class="fw-bold mb-0 mt-2">{{ $staff->name }}</h4>
                <div class="text-soft">{{ $staff->designation }}</div>
                <div class="mt-2"><span class="badge text-bg-light border">{{ $staff->staff_id }}</span></div>
                <hr>
                <div class="info-list text-start">
                    <div><span class="k">Email</span><span class="v">{{ $staff->email ?: '—' }}</span></div>
                    <div><span class="k">Phone</span><span class="v">{{ $staff->phone ?: '—' }}</span></div>
                    <div><span class="k">Gender</span><span class="v">{{ ucfirst($staff->gender) }}</span></div>
                    <div><span class="k">Joining date</span><span class="v">{{ school_date($staff->joining_date) }}</span></div>
                    <div><span class="k">Address</span><span class="v">{{ $staff->address ?: '—' }}</span></div>
                </div>
            </div>
        </div>
        <div class="sf-card mt-4">
            <div class="card-header"><i class="bi bi-cash-coin me-2 text-primary"></i>Salary Information</div>
            <div class="card-body py-2">
                <div class="d-flex justify-content-between py-2 border-bottom"><span class="text-soft">Monthly salary</span><b class="text-dark">{{ money($staff->salary) }}</b></div>
                <div class="d-flex justify-content-between py-2"><span class="text-soft">Annual (est.)</span><b class="text-dark">{{ money($staff->salary * 12) }}</b></div>
            </div>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="sf-card">
            <div class="card-header"><i class="bi bi-folder2-open me-2 text-primary"></i>Documents</div>
            <div class="card-body">
                @include('partials.document-uploader', ['owner' => $staff, 'uploadRoute' => 'staff.documents.store', 'destroyRoute' => 'staff.documents.destroy'])
            </div>
        </div>
    </div>
</div>
@endsection
