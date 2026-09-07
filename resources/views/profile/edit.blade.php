@extends('layouts.app')

@section('title', 'My Profile')

@section('content')
<div class="page-head">
    <div>
        <h1 class="page-title">My Profile</h1>
        <div class="page-sub">Manage your administrator account and security settings</div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-4">
        @include('profile.partials.photo-card')
        <div class="sf-card mt-4">
            <div class="card-body p-4 text-center">
                <div class="text-soft fs-7">Signed in as</div>
                <div class="fw-bold mb-1">{{ $user->email }}</div>
                <span class="badge text-bg-success"><i class="bi bi-shield-check me-1"></i>Administrator</span>
                <hr>
                <div class="text-start fs-8 text-soft">
                    <div class="d-flex justify-content-between mb-1"><span>Account status</span><b class="text-success">Active</b></div>
                    <div class="d-flex justify-content-between mb-1"><span>Member since</span><b class="text-dark">{{ $user->created_at?->format('M Y') }}</b></div>
                    <div class="d-flex justify-content-between"><span>Role</span><b class="text-dark">Super Admin</b></div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="sf-card">
            <div class="card-header pb-0 border-0">
                <ul class="nav sf-tabs" id="profileTab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#tab-info" type="button"><i class="bi bi-person me-1"></i>Profile Information</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-password" type="button" id="pwd-tab"><i class="bi bi-shield-lock me-1"></i>Change Password</button>
                    </li>
                </ul>
            </div>
            <div class="card-body">
                <div class="tab-content pt-2" id="profileTabContent">
                    <div class="tab-pane fade show active" id="tab-info">
                        @include('profile.partials.update-profile-information-form')
                    </div>
                    <div class="tab-pane fade" id="tab-password">
                        @include('profile.partials.update-password-form')
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(function () {
        if (window.location.hash === '#password') {
            $('#pwd-tab').tab('show');
        }
    });
</script>
@endpush
