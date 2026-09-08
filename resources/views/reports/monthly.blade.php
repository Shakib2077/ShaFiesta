@extends('layouts.app')
@section('title', 'Monthly School Report')
@section('content')
<div class="page-head">
    <h1 class="page-title">Monthly School Report</h1>
    <p class="page-sub">Generate a comprehensive management summary for any month</p>
</div>
<div class="sf-card p-4" style="max-width:600px">
    <form action="{{ route('reports.monthly.generate') }}" method="GET">
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label fw-semibold">Month</label>
                <select name="month" class="form-select" required>
                    @foreach(range(1, 12) as $m)
                        <option value="{{ $m }}" {{ $m === $currentMonth ? 'selected' : '' }}>{{ Carbon\Carbon::create()->month($m)->format('F') }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Year</label>
                <select name="year" class="form-select" required>
                    @for($y = now()->year - 3; $y <= now()->year + 1; $y++)
                        <option value="{{ $y }}" {{ $y === $currentYear ? 'selected' : '' }}>{{ $y }}</option>
                    @endfor
                </select>
            </div>
            <div class="col-12">
                <label class="form-label fw-semibold">Academic Year</label>
                <select name="academic_year_id" class="form-select">
                    <option value="">Current / Latest</option>
                    @foreach($academicYears as $year)
                        <option value="{{ $year->id }}">{{ $year->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="mt-4 d-flex gap-2">
            <button type="submit" class="btn btn-primary"><i class="bi bi-file-earmark-bar-graph"></i> Generate Report</button>
        </div>
    </form>
</div>
@endsection
