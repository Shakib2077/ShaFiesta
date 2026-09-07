@extends('layouts.app')

@section('title', 'Admit Student')
@section('content')
<div class="page-head">
    <div><h1 class="page-title">Admit Student</h1><div class="page-sub">Student ID and admission number are generated automatically</div></div>
    <a href="{{ route('students.index') }}" class="btn btn-light border"><i class="bi bi-arrow-left me-1"></i>Back to Students</a>
</div>
<div class="sf-card"><div class="card-body">
    <form method="POST" action="{{ route('students.store') }}" enctype="multipart/form-data" class="row">
        <div class="col-lg-10">@include('students.form')</div>
    </form>
</div></div>
@endsection
