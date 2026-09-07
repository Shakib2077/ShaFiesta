@extends('layouts.app')

@section('title', 'Add Staff Member')
@section('content')
<div class="page-head">
    <div><h1 class="page-title">Add Staff Member</h1><div class="page-sub">Create a non-teaching staff record</div></div>
    <a href="{{ route('staff.index') }}" class="btn btn-light border"><i class="bi bi-arrow-left me-1"></i>Back to Staff</a>
</div>
<div class="sf-card"><div class="card-body">
    <form method="POST" action="{{ route('staff.store') }}" enctype="multipart/form-data" class="row">
        <div class="col-lg-9">@include('staff.form')</div>
    </form>
</div></div>
@endsection
