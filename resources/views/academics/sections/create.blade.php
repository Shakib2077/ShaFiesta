@extends('layouts.app')

@section('title', 'Add Section')
@section('content')
<div class="page-head"><div><h1 class="page-title">Add Section</h1><div class="page-sub">Create a new section inside a class</div></div></div>
<div class="row"><div class="col-lg-8">
    <div class="sf-card"><div class="card-body">
        <form method="POST" action="{{ route('sections.store') }}">@include('academics.sections.form')</form>
    </div></div>
</div></div>
@endsection
