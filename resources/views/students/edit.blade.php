@extends('layouts.app')

@section('title', 'Edit Student')
@section('content')
<div class="page-head">
    <div><h1 class="page-title">Edit Student</h1><div class="page-sub">{{ $student->name }} · {{ $student->student_id }}</div></div>
    <a href="{{ route('students.show', $student) }}" class="btn btn-light border"><i class="bi bi-arrow-left me-1"></i>Back to Profile</a>
</div>
<div class="sf-card"><div class="card-body">
    <form method="POST" action="{{ route('students.update', $student) }}" enctype="multipart/form-data" class="row">
        @method('PUT')
        <div class="col-lg-10">@include('students.form', ['student' => $student])</div>
    </form>
</div></div>
@endsection
