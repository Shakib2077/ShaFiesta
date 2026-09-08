@php
    $isEdit = isset($routine);
    $action = $isEdit ? route('routines.update', $routine) : route('routines.store');
@endphp

@extends('layouts.app')
@section('title', $isEdit ? 'Edit Routine Slot' : 'Add Routine Slot')

@section('content')
<div class="page-head">
    <div>
        <h1 class="page-title">{{ $isEdit ? 'Edit' : 'Add' }} Routine Slot</h1>
        <p class="page-sub">{{ $isEdit ? 'Modify this timetable entry' : 'Add a new slot to the weekly timetable' }}</p>
    </div>
    <a href="{{ route('routines.index') }}" class="btn btn-soft-primary"><i class="bi bi-arrow-left me-1"></i> Back</a>
</div>

<div class="sf-card" style="max-width:700px">
    <div class="card-body">
        @include('partials.conflict-warnings')
        <form method="POST" action="{{ $action }}">
            @csrf
            @if($isEdit) @method('PUT') @endif

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label required">Academic Year</label>
                    <select name="academic_year_id" class="form-select" required>
                        <option value="">Select year</option>
                        @foreach($academicYears as $ay)
                            <option value="{{ $ay->id }}" {{ old('academic_year_id', $routine->academic_year_id ?? current_academic_year()?->id) == $ay->id ? 'selected' : '' }}>{{ $ay->name }}</option>
                        @endforeach
                    </select>
                    @error('academic_year_id') <div class="text-danger fs-8">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label required">Day</label>
                    <select name="day" class="form-select" required>
                        <option value="">Select day</option>
                        @foreach($days as $d)
                            <option value="{{ $d }}" {{ old('day', $routine->day ?? $prefill['day'] ?? '') == $d ? 'selected' : '' }}>{{ $d }}</option>
                        @endforeach
                    </select>
                    @error('day') <div class="text-danger fs-8">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label required">Class</label>
                    <select name="class_id" class="form-select" required data-depend="section-form" data-source="{{ route('api.sections-of-class', '__VALUE__') }}">
                        <option value="">Select class</option>
                        @foreach($classes as $c)
                            <option value="{{ $c->id }}" {{ old('class_id', $routine->class_id ?? $prefill['class_id'] ?? '') == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                        @endforeach
                    </select>
                    @error('class_id') <div class="text-danger fs-8">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label required">Section</label>
                    <select name="section_id" class="form-select" required data-target="section-form">
                        <option value="">Select section</option>
                        @foreach($sections as $s)
                            <option value="{{ $s->id }}" {{ old('section_id', $routine->section_id ?? $prefill['section_id'] ?? '') == $s->id ? 'selected' : '' }}>{{ $s->name }}</option>
                        @endforeach
                    </select>
                    @error('section_id') <div class="text-danger fs-8">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label required">Start Time</label>
                    <input type="time" name="start_time" class="form-control" value="{{ old('start_time', $routine->start_time ?? '') }}" required>
                    @error('start_time') <div class="text-danger fs-8">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label required">End Time</label>
                    <input type="time" name="end_time" class="form-control" value="{{ old('end_time', $routine->end_time ?? '') }}" required>
                    @error('end_time') <div class="text-danger fs-8">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label required">Subject</label>
                    <select name="subject_id" class="form-select" required>
                        <option value="">Select subject</option>
                        @foreach($subjects as $s)
                            <option value="{{ $s->id }}" {{ old('subject_id', $routine->subject_id ?? '') == $s->id ? 'selected' : '' }}>{{ $s->name }} ({{ $s->code }})</option>
                        @endforeach
                    </select>
                    @error('subject_id') <div class="text-danger fs-8">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">Teacher</label>
                    <select name="teacher_id" class="form-select">
                        <option value="">Select teacher</option>
                        @foreach($teachers as $t)
                            <option value="{{ $t->id }}" {{ old('teacher_id', $routine->teacher_id ?? '') == $t->id ? 'selected' : '' }}>{{ $t->name }}</option>
                        @endforeach
                    </select>
                    @error('teacher_id') <div class="text-danger fs-8">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">Room</label>
                    <input type="text" name="room" class="form-control" value="{{ old('room', $routine->room ?? '') }}" placeholder="e.g. Room 101">
                    @error('room') <div class="text-danger fs-8">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="d-flex gap-2 mt-4">
                <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i> {{ $isEdit ? 'Update' : 'Save' }} Slot</button>
                <a href="{{ route('routines.index') }}" class="btn btn-light">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
