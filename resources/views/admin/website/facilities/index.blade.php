@extends('layouts.app')
@section('title', 'Facilities Management')

@section('content')
<div class="page-head">
    <div>
        <h1 class="page-title">Facilities Management</h1>
        <p class="page-sub">Manage school facilities for the public website</p>
    </div>
    <a href="{{ route('admin.facilities.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Add Facility</a>
</div>

<div class="sf-card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table sf-table mb-0">
                <thead>
                    <tr><th>Facility</th><th>Icon</th><th>Status</th><th>Order</th><th class="text-end">Actions</th></tr>
                </thead>
                <tbody>
                    @forelse($facilities as $facility)
                    <tr>
                        <td>
                            <strong>{{ $facility->title }}</strong>
                            @if($facility->description)<br><small class="text-muted">{{ Str::limit($facility->description, 80) }}</small>@endif
                        </td>
                        <td><i class="bi bi-{{ $facility->icon ?? 'building' }}"></i></td>
                        <td><span class="badge {{ $facility->is_published ? 'text-bg-success' : 'text-bg-secondary' }}">{{ $facility->is_published ? 'Published' : 'Draft' }}</span></td>
                        <td>{{ $facility->sort_order }}</td>
                        <td class="text-end">
                            <a href="{{ route('admin.facilities.edit', $facility) }}" class="btn btn-sm btn-soft-primary"><i class="bi bi-pencil"></i></a>
                            <form method="POST" action="{{ route('admin.facilities.destroy', $facility) }}" class="d-inline" onsubmit="return confirm('Delete?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-soft-danger"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="text-center empty-state">No facilities found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
