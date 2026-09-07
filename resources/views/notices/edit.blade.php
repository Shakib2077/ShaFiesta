@extends('layouts.app')

@section('title', 'Edit Notice')
@section('content')
<div class="page-head"><div><h1 class="page-title">Edit Notice</h1><div class="page-sub">{{ $notice->title }}</div></div></div>
<div class="row"><div class="col-lg-9">
    <div class="sf-card"><div class="card-body">
        <form method="POST" action="{{ route('notices.update', $notice) }}">
            @method('PUT')
            @include('notices.form', ['notice' => $notice])
        </form>
    </div></div>
</div></div>
@endsection
