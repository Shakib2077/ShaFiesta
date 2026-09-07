@extends('layouts.app')

@section('title', 'Add Academic Year')
@section('content')
<div class="page-head">
    <div>
        <h1 class="page-title">Add Academic Year</h1>
        <div class="page-sub">Start a new school session</div>
    </div>
</div>
<div class="row">
    <div class="col-lg-8">
        <div class="sf-card"><div class="card-body">
            <form method="POST" action="{{ route('academic-years.store') }}">
                @include('academics.academic-years.form')
            </form>
        </div></div>
    </div>
    <div class="col-lg-4">
        <div class="alert alert-light border fs-8">
            <i class="bi bi-lightbulb text-warning me-1"></i>
            <b>Tip:</b> keep exactly one session active — all dashboards, attendance and reports default to it.
        </div>
    </div>
</div>
@endsection
