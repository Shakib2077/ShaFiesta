@extends('layouts.app')

@section('title', 'Add Book')
@section('content')
<div class="page-head">
    <div><h1 class="page-title">Add Book</h1><div class="page-sub">Add a new title to the library catalog</div></div>
    <a href="{{ route('library.index') }}" class="btn btn-light border"><i class="bi bi-arrow-left me-1"></i>Catalog</a>
</div>
<div class="row"><div class="col-lg-8">
    <div class="sf-card"><div class="card-body">
        <form method="POST" action="{{ route('library.store') }}">@include('library.form')</form>
    </div></div>
</div></div>
@endsection
