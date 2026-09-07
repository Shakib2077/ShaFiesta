@extends('layouts.app')

@section('title', 'Add Class')
@section('content')
<div class="page-head"><div><h1 class="page-title">Add Class</h1><div class="page-sub">Create a new class level</div></div></div>
<div class="row"><div class="col-lg-8">
    <div class="sf-card"><div class="card-body">
        <form method="POST" action="{{ route('classes.store') }}">@include('academics.classes.form')</form>
    </div></div>
</div></div>
@endsection
