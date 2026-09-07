@extends('layouts.app')

@section('title', 'Add Event')
@section('content')
<div class="page-head"><div><h1 class="page-title">Add Event</h1><div class="page-sub">Schedule a school activity</div></div></div>
<div class="row"><div class="col-lg-8">
    <div class="sf-card"><div class="card-body">
        <form method="POST" action="{{ route('events.store') }}">@include('events.form')</form>
    </div></div>
</div></div>
@endsection
