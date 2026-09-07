@extends('layouts.app')

@section('title', 'Create Notice')
@section('content')
<div class="page-head">
    <div><h1 class="page-title">Create Notice</h1><div class="page-sub">The notice carries {{ school_setting('school_name') }} branding automatically</div></div>
    <a href="{{ route('notices.index') }}" class="btn btn-light border"><i class="bi bi-arrow-left me-1"></i>All Notices</a>
</div>
<div class="row"><div class="col-lg-9">
    <div class="sf-card"><div class="card-body">
        <form method="POST" action="{{ route('notices.store') }}">@include('notices.form')</form>
    </div></div>
</div>
<div class="col-lg-3">
    <div class="sf-card">
        <div class="card-header fs-7">Preview header</div>
        <div class="card-body p-3">
            <div class="border rounded-3 p-3 text-center">
                @if($logo = school_logo_url())<img src="{{ $logo }}" style="height:38px" alt="">@else<i class="bi-mortarboard-fill text-primary fs-3"></i>@endif
                <div class="fw-bold mt-1">{{ school_setting('school_name') }}</div>
                <div class="fs-8 text-soft">{{ school_setting('motto') }}</div>
            </div>
        </div>
    </div>
</div>
</div>
@endsection
