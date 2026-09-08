@extends('layouts.app')

@section('title', 'Edit Exam')
@section('content')
<div class="page-head"><div><h1 class="page-title">Edit Exam</h1><div class="page-sub">{{ $exam->name }}</div></div></div>
<div class="row"><div class="col-lg-8">
    <div class="sf-card"><div class="card-body">
        @include('partials.conflict-warnings')
        <form method="POST" action="{{ route('exams.update', $exam) }}">
            @method('PUT')
            @include('exams.form', ['exam' => $exam])
        </form>
    </div></div>
</div></div>
@endsection
