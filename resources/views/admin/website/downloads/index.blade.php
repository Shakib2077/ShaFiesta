@extends('layouts.app')
@section('title', 'Downloads Management')

@section('content')
<div class="page-head">
    <div>
        <h1 class="page-title">Downloads Management</h1>
        <p class="page-sub">Manage downloadable files for the public website</p>
    </div>
    <a href="{{ route('admin.downloads.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Upload File</a>
</div>

<div class="sf-card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table sf-table mb-0">
                <thead>
                    <tr><th>Title</th><th>Category</th><th>File</th><th>Status</th><th class="text-end">Actions</th></tr>
                </thead>
                <tbody>
                    @forelse($downloads as $file)
                    <tr>
                        <td><strong>{{ $file->title }}</strong></td>
                        <td><span class="badge text-bg-light">{{ ucfirst($file->category) }}</span></td>
                        <td><small class="text-muted">{{ $file->original_name ?? basename($file->file_path) }}</small></td>
                        <td><span class="badge {{ $file->is_published ? 'text-bg-success' : 'text-bg-secondary' }}">{{ $file->is_published ? 'Published' : 'Draft' }}</span></td>
                        <td class="text-end">
                            <form method="POST" action="{{ route('admin.downloads.destroy', $file) }}" class="d-inline" onsubmit="return confirm('Delete?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-soft-danger"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="text-center empty-state">No files uploaded.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="card-footer">{{ $downloads->links() }}</div>
</div>
@endsection
