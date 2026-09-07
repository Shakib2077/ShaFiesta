@extends('layouts.app')

@section('title', 'Edit Section')
@section('content')
<div class="page-head"><div><h1 class="page-title">Edit Section</h1><div class="page-sub">{{ $section->schoolClass?->name }} — {{ $section->name }}</div></div></div>
<div class="row"><div class="col-lg-8">
    <div class="sf-card"><div class="card-body">
        <form method="POST" action="{{ route('sections.update', $section) }}">
            @method('PUT')
            @include('academics.sections.form', ['section' => $section])
        </form>
    </div></div>
</div></div>
@endsection
