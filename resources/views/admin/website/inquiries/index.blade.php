@extends('layouts.app')
@section('title', 'Admission Inquiries')

@section('content')
<div class="page-head">
    <div>
        <h1 class="page-title">Admission Inquiries</h1>
        <p class="page-sub">Manage admission inquiries from the public website</p>
    </div>
</div>

<div class="row g-3 mb-4">
    @foreach(['all' => 'All', 'new' => 'New', 'contacted' => 'Contacted', 'enrolled' => 'Enrolled', 'closed' => 'Closed'] as $key => $label)
    <div class="col">
        <a href="{{ route('admin.inquiries.index', $key !== 'all' ? ['status' => $key] : []) }}"
           class="summary-pill {{ request('status', 'all') === $key ? 'border-primary' : '' }}">
            <div class="sp-ic stat-tile-{{ $loop->iteration }}"><i class="bi bi-envelope"></i></div>
            <div><div class="sp-v">{{ $counts[$key] ?? 0 }}</div><div class="sp-l">{{ $label }}</div></div>
        </a>
    </div>
    @endforeach
</div>

<div class="sf-card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table sf-table mb-0">
                <thead>
                    <tr><th>Student</th><th>Parent</th><th>Phone</th><th>Class</th><th>Status</th><th>Date</th><th class="text-end">Actions</th></tr>
                </thead>
                <tbody>
                    @forelse($inquiries as $inquiry)
                    <tr>
                        <td><strong>{{ $inquiry->student_name }}</strong></td>
                        <td>{{ $inquiry->parent_name }}</td>
                        <td>{{ $inquiry->phone }}</td>
                        <td><span class="badge text-bg-light">{{ $inquiry->desired_class }}</span></td>
                        <td>
                            @php $colors = ['new'=>'primary','contacted'=>'info','enrolled'=>'success','closed'=>'secondary']; @endphp
                            <span class="badge text-bg-{{ $colors[$inquiry->status] ?? 'secondary' }}">{{ ucfirst($inquiry->status) }}</span>
                        </td>
                        <td>{{ $inquiry->created_at->format('M d, Y') }}</td>
                        <td class="text-end">
                            <a href="{{ route('admin.inquiries.show', $inquiry) }}" class="btn btn-sm btn-soft-primary"><i class="bi bi-eye"></i></a>
                            <form method="POST" action="{{ route('admin.inquiries.destroy', $inquiry) }}" class="d-inline" onsubmit="return confirm('Delete?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-soft-danger"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="text-center empty-state">No inquiries found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="card-footer">{{ $inquiries->links() }}</div>
</div>
@endsection
