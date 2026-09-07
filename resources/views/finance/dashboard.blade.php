@extends('layouts.app')
@section('title', 'Finance Dashboard')

@section('content')
<div class="page-head">
    <div>
        <h1 class="page-title">Finance Dashboard</h1>
        <p class="page-sub">Financial overview and insights</p>
    </div>
    <div class="toolbar">
        <a href="{{ route('expenses.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i> Add Expense</a>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-sm-6 col-lg-3"><div class="stat-card"><div class="stat-icon stat-tile-6"><i class="bi bi-cash-stack"></i></div><div class="stat-label">Total Collection</div><div class="stat-value">৳{{ number_format($totalCollection, 2) }}</div></div></div>
    <div class="col-sm-6 col-lg-3"><div class="stat-card"><div class="stat-icon stat-tile-5"><i class="bi bi-cart-dash"></i></div><div class="stat-label">Total Expense</div><div class="stat-value">৳{{ number_format($totalExpense, 2) }}</div></div></div>
    <div class="col-sm-6 col-lg-3"><div class="stat-card"><div class="stat-icon stat-tile-3"><i class="bi bi-wallet2"></i></div><div class="stat-label">Net Balance</div><div class="stat-value">৳{{ number_format($totalCollection - $totalExpense, 2) }}</div></div></div>
    <div class="col-sm-6 col-lg-3"><div class="stat-card"><div class="stat-icon stat-tile-4"><i class="bi bi-exclamation-triangle"></i></div><div class="stat-label">Pending Fees</div><div class="stat-value">৳{{ number_format($pendingFees, 2) }}</div></div></div>
</div>

<div class="row g-3 mb-4">
    <div class="col-lg-8">
        <div class="sf-card">
            <div class="card-header"><i class="bi bi-graph-up me-2"></i>Income vs Expense (Last 6 Months)</div>
            <div class="card-body"><div class="chart-box"><canvas id="finChart"></canvas></div></div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="sf-card">
            <div class="card-header"><i class="bi bi-pie-chart me-2"></i>Expense by Category</div>
            <div class="card-body"><div class="chart-box"><canvas id="catChart"></canvas></div></div>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-5">
        <div class="sf-card">
            <div class="card-header"><i class="bi bi-receipt me-2"></i>Recent Expenses</div>
            <div class="card-body p-0">
                @if($recentExpenses->isEmpty())
                    <div class="empty-state py-4"><i class="bi bi-receipt"></i><div class="es-title">No expenses yet</div></div>
                @else
                    <div class="table-responsive"><table class="table sf-table mb-0"><thead><tr><th>Date</th><th>Category</th><th>Title</th><th>Amount</th></tr></thead><tbody>
                        @foreach($recentExpenses as $e)
                            <tr><td>{{ $e->date->format('d M') }}</td><td><span class="badge text-bg-light">{{ Expense::CATEGORIES[$e->category] ?? $e->category }}</span></td><td>{{ $e->title }}</td><td class="fw-bold">৳{{ number_format($e->amount, 2) }}</td></tr>
                        @endforeach
                    </tbody></table></div>
                @endif
            </div>
        </div>
    </div>
    <div class="col-lg-7">
        <div class="sf-card">
            <div class="card-header"><i class="bi bi-calculator me-2"></i>This Month Summary</div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-4"><div class="text-center p-3 bg-success bg-opacity-10 rounded-3"><div class="fw-bold text-success fs-5">৳{{ number_format($monthlyCollection) }}</div><div class="fs-8 text-soft">Collection</div></div></div>
                    <div class="col-4"><div class="text-center p-3 bg-danger bg-opacity-10 rounded-3"><div class="fw-bold text-danger fs-5">৳{{ number_format($monthlyExpense) }}</div><div class="fs-8 text-soft">Expense</div></div></div>
                    <div class="col-4"><div class="text-center p-3 bg-warning bg-opacity-10 rounded-3"><div class="fw-bold text-warning fs-5">৳{{ number_format($monthlySalary) }}</div><div class="fs-8 text-soft">Salary</div></div></div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    new Chart(document.getElementById('finChart'), {
        type: 'line',
        data: {
            labels: @json($chartLabels),
            datasets: [
                { label: 'Collection', data: @json($chartCollection), borderColor: '#10b981', backgroundColor: 'rgba(16,185,129,.1)', fill: true, tension: .4 },
                { label: 'Expense', data: @json($chartExpenses), borderColor: '#ef4444', backgroundColor: 'rgba(239,68,68,.1)', fill: true, tension: .4 }
            ]
        },
        options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'top' } } }
    });
    var catData = @json($byCategory);
    new Chart(document.getElementById('catChart'), {
        type: 'doughnut',
        data: { labels: Object.keys(catData).map(k => k.charAt(0).toUpperCase()+k.slice(1)), datasets: [{ data: Object.values(catData), backgroundColor: ['#4f46e5','#ef4444','#10b981','#f59e0b','#0891b2','#c026d3','#8b5cf6','#64748b'], borderWidth: 0 }] },
        options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'bottom' } } }
    });
});
</script>
@endpush
