@php $info = school_info(); $logo = school_logo_url(); @endphp
<!DOCTYPE html>
<html><head><meta charset="utf-8">
<style>
body { margin: 0; padding: 20px 30px; font-family: sans-serif; font-size: 11px; color: #333; }
h1 { text-align: center; font-size: 18px; color: #1e3a5f; margin: 0 0 5px; }
h2 { text-align: center; font-size: 12px; color: #666; margin: 0 0 5px; }
h3 { font-size: 13px; color: #1e3a5f; border-bottom: 2px solid #1e3a5f; padding-bottom: 3px; margin: 15px 0 8px; }
.header { text-align: center; border-bottom: 3px double #1e3a5f; padding-bottom: 10px; margin-bottom: 15px; }
.logo { height: 50px; margin-bottom: 5px; }
.section { margin-bottom: 12px; }
.section-title { font-size: 12px; font-weight: bold; color: #1e3a5f; background: #f1f5f9; padding: 4px 8px; margin-bottom: 6px; }
table { width: 100%; border-collapse: collapse; margin-bottom: 10px; }
th, td { border: 1px solid #e2e8f0; padding: 4px 8px; text-align: left; font-size: 10px; }
th { background: #1e3a5f; color: #fff; font-weight: 600; }
.kpi-grid { display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 10px; }
.kpi-box { flex: 1; min-width: 120px; border: 1px solid #e2e8f0; border-radius: 6px; padding: 8px; text-align: center; }
.kpi-box .value { font-size: 18px; font-weight: bold; color: #1e3a5f; }
.kpi-box .label { font-size: 9px; color: #666; }
.green { color: #16a34a; } .red { color: #dc2626; } .yellow { color: #d97706; }
.footer { text-align: center; font-size: 8px; color: #999; margin-top: 20px; border-top: 1px solid #e2e8f0; padding-top: 5px; }
</style></head><body>
<div class="header">
    @if($logo)<img src="{{ $logo }}" class="logo" style="height:50px"><br>@endif
    <h1>{{ $info['school_name'] ?? 'SHAFIESTA' }}</h1>
    <h2>{{ $info['school_address'] ?? '' }}</h2>
    <h1 style="font-size:16px;border-bottom:2px solid #c9a96e;display:inline-block;padding:0 20px">Monthly School Report — {{ $monthName }}</h1>
</div>

{{-- Student Summary --}}
<div class="section">
    <div class="section-title">📊 Student Summary</div>
    <div class="kpi-grid">
        <div class="kpi-box"><div class="value">{{ $totalStudents }}</div><div class="label">Total Students</div></div>
        <div class="kpi-box"><div class="value green">+{{ $newAdmissions }}</div><div class="label">New Admissions</div></div>
        <div class="kpi-box"><div class="value">{{ $activeStudents }}</div><div class="label">Active</div></div>
        <div class="kpi-box"><div class="value yellow">{{ $transferred }}</div><div class="label">Transferred</div></div>
        <div class="kpi-box"><div class="value">{{ $graduated }}</div><div class="label">Graduated</div></div>
    </div>
</div>

{{-- Attendance --}}
<div class="section">
    <div class="section-title">📋 Attendance</div>
    <div class="kpi-grid">
        <div class="kpi-box"><div class="value" style="color:{{ $attendancePct >= 75 ? '#16a34a' : '#dc2626' }}">{{ $attendancePct }}%</div><div class="label">Overall</div></div>
        <div class="kpi-box"><div class="value green">{{ $presentCount }}</div><div class="label">Present</div></div>
        <div class="kpi-box"><div class="value red">{{ $absentCount }}</div><div class="label">Absent</div></div>
        <div class="kpi-box"><div class="value yellow">{{ $lateCount }}</div><div class="label">Late</div></div>
        <div class="kpi-box"><div class="value">{{ $leaveCount }}</div><div class="label">Leave</div></div>
    </div>
</div>

{{-- Academic --}}
<div class="section">
    <div class="section-title">🏆 Academic Performance</div>
    <div class="kpi-grid">
        <div class="kpi-box"><div class="value">{{ $avgGpa }}%</div><div class="label">Average GPA</div></div>
        <div class="kpi-box"><div class="value green">{{ $passRate }}%</div><div class="label">Pass Rate</div></div>
        <div class="kpi-box"><div class="value red">{{ $failRate }}%</div><div class="label">Fail Rate</div></div>
    </div>
    @if($topClass)
        <p style="margin:5px 0"><strong>Top Class:</strong> {{ $topClass->name }} ({{ $topClass->avg_pct }}%)</p>
    @endif
    @if($topStudents->count())
        <table>
            <thead><tr><th>Rank</th><th>Student</th><th>Class</th><th>Average</th></tr></thead>
            <tbody>
            @foreach($topStudents as $idx => $ts)
                <tr><td>{{ $idx + 1 }}</td><td>{{ $ts['student']->name }}</td><td>{{ $ts['student']->schoolClass?->name ?? '-' }}</td><td><strong>{{ $ts['avg'] }}%</strong></td></tr>
            @endforeach
            </tbody>
        </table>
    @endif
</div>

{{-- Finance --}}
<div class="section">
    <div class="section-title">💰 Finance Summary</div>
    <table>
        <thead><tr><th>Item</th><th>Amount</th></tr></thead>
        <tbody>
            <tr><td>Fee Collection</td><td class="green"><strong>{{ money($feeCollection) }}</strong></td></tr>
            <tr><td>Pending Fees</td><td class="red">{{ money($pendingFees) }}</td></tr>
            <tr><td>Total Expenses</td><td class="yellow">{{ money($totalExpenses) }}</td></tr>
            <tr><td>Salary Expense</td><td>{{ money($salaryExpense) }}</td></tr>
            <tr><td><strong>Net Balance</strong></td><td class="{{ $netBalance >= 0 ? 'green' : 'red' }}"><strong>{{ money($netBalance) }}</strong></td></tr>
        </tbody>
    </table>
</div>

{{-- Library & Transport --}}
<div class="section">
    <div class="section-title">📚 Library & 🚌 Transport</div>
    <div class="kpi-grid">
        <div class="kpi-box"><div class="value">{{ $totalBooks }}</div><div class="label">Total Books</div></div>
        <div class="kpi-box"><div class="value">{{ $booksIssued }}</div><div class="label">Books Issued</div></div>
        <div class="kpi-box"><div class="value red">{{ $overdueBooks }}</div><div class="label">Overdue</div></div>
        <div class="kpi-box"><div class="value">{{ $activeBuses }}</div><div class="label">Active Buses</div></div>
        <div class="kpi-box"><div class="value">{{ $transportStudents }}</div><div class="label">Transport Students</div></div>
    </div>
</div>

{{-- Alerts --}}
@if(count($allAlerts) > 0)
<div class="section">
    <div class="section-title">⚡ Smart Alerts</div>
    <table>
        <thead><tr><th>Priority</th><th>Alert</th></tr></thead>
        <tbody>
        @foreach(collect($allAlerts)->take(10) as $alert)
            <tr>
                <td><span style="color:{{ ($alert['priority'] ?? '') === 'critical' ? '#dc2626' : (($alert['priority'] ?? '') === 'warning' ? '#d97706' : '#0dcaf0') }}">{{ ucfirst($alert['priority'] ?? 'info') }}</span></td>
                <td>{{ $alert['title'] ?? '' }} {{ $alert['body'] ?? '' }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endif

<div class="footer">
    {{ $info['school_name'] ?? 'SHAFIESTA' }} · {{ $info['school_phone'] ?? '' }} · {{ $info['school_email'] ?? '' }}<br>
    Report generated on {{ now()->format('d/m/Y h:i A') }} · Powered by SHAFIESTA School Management System
</div>
</body></html>
