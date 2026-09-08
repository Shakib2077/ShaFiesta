@extends('layouts.app')

@section('title', 'Schedule Exam')
@section('content')
<div class="page-head"><div><h1 class="page-title">Schedule Exam</h1><div class="page-sub">Add an exam session to the calendar</div></div></div>
<div class="row"><div class="col-lg-8">
    <div class="sf-card"><div class="card-body">
        @include('partials.conflict-warnings')
        <form method="POST" action="{{ route('exams.store') }}">@include('exams.form')</form>
    </div></div>
</div></div>
@endsection
