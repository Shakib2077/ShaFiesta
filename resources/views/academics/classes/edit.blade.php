@extends('layouts.app')

@section('title', 'Edit Class')
@section('content')
<div class="page-head"><div><h1 class="page-title">Edit Class</h1><div class="page-sub">{{ $schoolClass->name }}</div></div></div>
<div class="row"><div class="col-lg-8">
    <div class="sf-card"><div class="card-body">
        <form method="POST" action="{{ route('classes.update', $schoolClass) }}">
            @method('PUT')
            @include('academics.classes.form', ['schoolClass' => $schoolClass])
        </form>
    </div></div>
</div></div>
@endsection
