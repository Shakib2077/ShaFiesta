@extends('layouts.app')
@section('title', 'Student ID Card — ' . $student->name)
@section('content')
<div class="page-head d-flex justify-content-between align-items-center">
    <div>
        <h1 class="page-title">Student ID Card</h1>
        <p class="page-sub">Preview and print ID card for {{ $student->name }}</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('documents.student-id-card.pdf', $student) }}" class="btn btn-primary btn-sm">
            <i class="bi bi-download"></i> Download PDF
        </a>
        <button onclick="window.print()" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-printer"></i> Print
        </button>
    </div>
</div>
<div class="sf-card p-4">
    @include('documents.partials._student-id-card')
</div>
@endsection
