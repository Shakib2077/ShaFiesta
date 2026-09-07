@extends('layouts.app')

@section('title', 'Edit Book')
@section('content')
<div class="page-head">
    <div><h1 class="page-title">Edit Book</h1><div class="page-sub">{{ $book->title }}</div></div>
    <a href="{{ route('library.index') }}" class="btn btn-light border"><i class="bi bi-arrow-left me-1"></i>Catalog</a>
</div>
<div class="row"><div class="col-lg-8">
    <div class="sf-card"><div class="card-body">
        <form method="POST" action="{{ route('library.update', $book) }}">
            @method('PUT')
            @include('library.form', ['book' => $book])
        </form>
    </div></div>
</div></div>
@endsection
