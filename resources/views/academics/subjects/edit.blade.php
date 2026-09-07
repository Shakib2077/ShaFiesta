@extends('layouts.app')

@section('title', 'Edit Subject')
@section('content')
<div class="page-head"><div><h1 class="page-title">Edit Subject</h1><div class="page-sub">{{ $subject->name }}</div></div></div>
<div class="row"><div class="col-lg-9">
    <div class="sf-card"><div class="card-body">
        <form method="POST" action="{{ route('subjects.update', $subject) }}">
            @method('PUT')
            @include('academics.subjects.form', ['subject' => $subject])
        </form>
    </div></div>
</div></div>
@endsection
