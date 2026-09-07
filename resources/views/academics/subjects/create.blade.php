@extends('layouts.app')

@section('title', 'Add Subject')
@section('content')
<div class="page-head"><div><h1 class="page-title">Add Subject</h1><div class="page-sub">Define a subject and its marking scheme</div></div></div>
<div class="row"><div class="col-lg-9">
    <div class="sf-card"><div class="card-body">
        <form method="POST" action="{{ route('subjects.store') }}">@include('academics.subjects.form')</form>
    </div></div>
</div></div>
@endsection
