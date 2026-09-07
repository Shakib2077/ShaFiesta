@extends('layouts.app')

@section('title', 'Edit Staff Member')
@section('content')
<div class="page-head">
    <div><h1 class="page-title">Edit Staff Member</h1><div class="page-sub">{{ $staff->name }} · {{ $staff->staff_id }}</div></div>
    <a href="{{ route('staff.show', $staff) }}" class="btn btn-light border"><i class="bi bi-arrow-left me-1"></i>Back to Profile</a>
</div>
<div class="sf-card"><div class="card-body">
    <form method="POST" action="{{ route('staff.update', $staff) }}" enctype="multipart/form-data" class="row">
        @method('PUT')
        <div class="col-lg-9">@include('staff.form', ['member' => $staff])</div>
    </form>
</div></div>
@endsection
