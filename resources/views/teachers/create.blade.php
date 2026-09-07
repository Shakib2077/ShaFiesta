@extends('layouts.app')

@section('title', 'Add Teacher')
@section('content')
<div class="page-head">
    <div><h1 class="page-title">Add Teacher</h1><div class="page-sub">Create a new faculty record</div></div>
    <a href="{{ route('teachers.index') }}" class="btn btn-light border"><i class="bi bi-arrow-left me-1"></i>Back to Teachers</a>
</div>
<div class="sf-card"><div class="card-body">
    <form method="POST" action="{{ route('teachers.store') }}" enctype="multipart/form-data" class="row">
        <div class="col-lg-9">@include('teachers.form')</div>
    </form>
</div></div>
@endsection
