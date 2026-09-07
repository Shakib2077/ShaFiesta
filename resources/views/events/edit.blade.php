@extends('layouts.app')

@section('title', 'Edit Event')
@section('content')
<div class="page-head"><div><h1 class="page-title">Edit Event</h1><div class="page-sub">{{ $event->title }}</div></div></div>
<div class="row"><div class="col-lg-8">
    <div class="sf-card"><div class="card-body">
        <form method="POST" action="{{ route('events.update', $event) }}">
            @method('PUT')
            @include('events.form', ['event' => $event])
        </form>
    </div></div>
</div></div>
@endsection
