@extends('layouts.app')
@section('title', 'Reports Center')
@section('content')
<div class="page-head"><div><h1 class="page-title">Reports Center</h1><p class="page-sub">Generate and export comprehensive reports</p></div></div>

<div class="sf-card mb-4"><div class="card-body">
    <form method="GET" action="{{ route('reports.generate') }}" id="reportForm">
        <div class="row g-3 mb-3">
            <div class="col-md-3"><label class="form-label required">Report Type</label>
                <select name="report_type" class="form-select" required id="reportType">
                    <option value="">Select report…</option>
                    <option value="students">Student Directory</option>
                    <option value="attendance">Attendance Report</option>
                    <option value="results">Result Report</option>
                    <option value="fees">Fee Report</option>
                    <option value="expenses">Expense Report</option>
                    <option value="salary">Salary Report</option>
                    <option value="library">Library Report</option>
                    <option value="transport">Transport Report</option>
                    <option value="admissions">Admission Report</option>
                    <option value="promotions">Promotion Report</option>
                </select>
            </div>
            <div class="col-md-3"><label class="form-label">Academic Year</label>
                <select name="academic_year_id" class="form-select"><option value="">All</option>@foreach($academicYears as $ay)<option value="{{ $ay->id }}">{{ $ay->name }}</option>@endforeach</select></div>
            <div class="col-md-3"><label class="form-label">Class</label>
                <select name="class_id" class="form-select" data-depend="rpt-sec" data-source="{{ route('api.sections-of-class', '__VALUE__') }}"><option value="">All</option>@foreach($classes as $c)<option value="{{ $c->id }}">{{ $c->name }}</option>@endforeach</select></div>
            <div class="col-md-3"><label class="form-label">Section</label>
                <select name="section_id" class="form-select" data-target="rpt-sec"><option value="">All</option>@foreach($sections as $s)<option value="{{ $s->id }}">{{ $s->name }}</option>@endforeach</select></div>
            <div class="col-md-3"><label class="form-label">From</label><input type="date" name="from" class="form-control"></div>
            <div class="col-md-3"><label class="form-label">To</label><input type="date" name="to" class="form-control"></div>
            <div class="col-md-6 d-flex align-items-end gap-2">
                <button type="submit" class="btn btn-primary"><i class="bi bi-bar-chart me-1"></i> Generate Report</button>
                <a href="#" class="btn btn-soft-info" onclick="document.getElementById('reportForm').action='{{ route('reports.export-pdf') }}';document.getElementById('reportForm').submit();return false"><i class="bi bi-file-pdf me-1"></i> Export PDF</a>
            </div>
        </div>
    </form>
</div></div>

<div class="row g-3">
    @php $types = [['icon'=>'bi-people','color'=>'primary','label'=>'Students','desc'=>'Directory, enrollment, demographics'],['icon'=>'bi-clipboard-check','color'=>'success','label'=>'Attendance','desc'=>'Daily, class, monthly reports'],['icon'=>'bi-journal-text','color'=>'info','label'=>'Results','desc'=>'Exam results, GPA, merit list'],['icon'=>'bi-cash-stack','color'=>'warning','label'=>'Fees','desc'=>'Collections, pending, overdue'],['icon'=>'bi-receipt','color'=>'danger','label'=>'Expenses','desc'=>'Category-wise expense report'],['icon'=>'bi-wallet2','color'=>'primary','label'=>'Salary','desc'=>'Monthly salary reports'],['icon'=>'bi-book','color'=>'success','label'=>'Library','desc'=>'Issue/return, overdue, fines'],['icon'=>'bi-bus-front','color'=>'info','label'=>'Transport','desc'=>'Bus assignments, fees'],['icon'=>'bi-person-plus','color'=>'warning','label'=>'Admissions','desc'=>'New admissions report'],['icon'=>'bi-arrow-up-circle','color'=>'danger','label'=>'Promotions','desc'=>'Student promotion history']]; @endphp
    @foreach($types as $t)
        <div class="col-sm-6 col-lg-4"><a href="javascript:void(0)" onclick="document.getElementById('reportType').value='{{ strtolower($t['label']) === 'students' ? 'students' : strtolower($t['label']) }}';document.getElementById('reportForm').submit()" class="text-decoration-none">
            <div class="quick-action"><div class="qa-ic bg-{{ $t['color'] }} bg-opacity-10 text-{{ $t['color'] }}"><i class="bi {{ $t['icon'] }}"></i></div><div><div class="qa-t">{{ $t['label'] }} Reports</div><div class="qa-s">{{ $t['desc'] }}</div></div></div>
        </a></div>
    @endforeach
</div>
@endsection
