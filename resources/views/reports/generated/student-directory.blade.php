@extends('layouts.app')
@section('title', $title)
@section('content')
<div class="page-head"><div><h1 class="page-title">{{ $title }}</h1><p class="page-sub">{{ $students->count() }} students</p></div><div class="toolbar"><a href="{{ route('reports.center') }}" class="btn btn-soft-primary"><i class="bi bi-arrow-left me-1"></i> Back</a><button onclick="window.print()" class="btn btn-soft-info"><i class="bi bi-printer me-1"></i> Print</button></div></div>
<div class="sf-card"><div class="card-body p-0"><div class="table-responsive"><table class="table sf-table mb-0">
    <thead><tr><th>#</th><th>Student ID</th><th>Name</th><th>Class</th><th>Section</th><th>Roll</th><th>Gender</th><th>Status</th></tr></thead>
    <tbody>@foreach($students as $i=>$s)<tr><td>{{ $i+1 }}</td><td>{{ $s->student_id }}</td><td class="fw-semibold">{{ $s->name }}</td><td>{{ $s->schoolClass?->name }}</td><td>{{ $s->section?->name }}</td><td>{{ $s->roll }}</td><td>{{ ucfirst($s->gender) }}</td><td><span class="badge text-bg-{{ $s->status_badge }}">{{ ucfirst($s->status) }}</span></td></tr>@endforeach
    </tbody></table></div></div></div>
@endsection
