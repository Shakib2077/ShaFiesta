@extends('layouts.app')

@section('title', 'Edit Academic Year')
@section('content')
<div class="page-head">
    <div>
        <h1 class="page-title">Edit Academic Year</h1>
        <div class="page-sub">{{ $academicYear->name }}</div>
    </div>
</div>
<div class="row">
    <div class="col-lg-8">
        <div class="sf-card"><div class="card-body">
            <form method="POST" action="{{ route('academic-years.update', $academicYear) }}">
                @method('PUT')
                @include('academics.academic-years.form', ['year' => $academicYear])
            </form>
        </div></div>
    </div>
</div>
@endsection
