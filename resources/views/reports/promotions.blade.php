@extends('layouts.app')

@section('title', 'Promotion Report')
@section('content')

<div class="page-head">
    <div>
        <h1 class="page-title">Promotion Report</h1>
        <div class="page-sub">Every promotion recorded by the system</div>
    </div>
    <button onclick="window.print()" class="btn btn-primary"><i class="bi bi-printer me-1"></i>Print</button>
</div>

<div class="filter-bar no-print">
    <form method="GET" class="row g-2 align-items-end">
        <div class="col-md-4">
            <x-select name="class_id" label="Promoted to class" :options="$classes->pluck('name','id')" value="{{ request('class_id') }}" placeholder="All target classes" />
        </div>
        <div class="col-md-3 d-flex gap-2"><button class="btn btn-soft-primary px-3"><i class="bi bi-search"></i></button>
            @if(request()->has('class_id'))<a href="{{ route('reports.promotions') }}" class="btn btn-light px-3">Reset</a>@endif
        </div>
    </form>
</div>

<div class="d-none d-print-block mb-3">
    <h4 class="fw-bold mb-0">{{ school_setting('school_name') }}</h4>
    <div class="text-soft">Promotion Report — generated {{ now()->format('d M Y') }}</div>
</div>

<div class="sf-card">
    <div class="table-responsive">
        <table class="table sf-table">
            <thead><tr><th>Student</th><th>From</th><th>To</th><th>Session</th><th>Note</th><th>Promoted on</th></tr></thead>
            <tbody>
                @forelse($promotions as $p)
                    <tr>
                        <td>
                            <a href="{{ route('students.show', $p->student_id) }}" class="person-cell">
                                <x-person-avatar :model="$p->student" />
                                <span class="info"><span class="nm">{{ $p->student?->name }}</span><span class="sm">{{ $p->student?->student_id }}</span></span>
                            </a>
                        </td>
                        <td><span class="badge text-bg-light border">{{ $p->fromClass?->name }} · {{ $p->fromSection?->name }}</span></td>
                        <td><span class="badge text-bg-success">{{ $p->toClass?->name }} · {{ $p->toSection?->name }}</span></td>
                        <td class="text-soft">{{ $p->academicYear?->name ?: '—' }}</td>
                        <td class="fs-8 text-soft">{{ $p->note ?: '—' }}</td>
                        <td class="fs-8 text-soft">{{ $p->created_at->format('d M Y, h:i A') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="6"><div class="empty-state py-4"><i class="bi bi-arrow-up-circle"></i><div class="es-title">No promotions recorded yet</div>Use Students → Promote Students after the final exam.</div></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer py-2 px-3">{{ $promotions->links() }}</div>
</div>
@endsection
