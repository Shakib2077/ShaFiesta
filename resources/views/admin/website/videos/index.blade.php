@extends('layouts.app')
@section('title', 'Videos Management')

@section('content')
<div class="page-head">
    <div>
        <h1 class="page-title">Videos Management</h1>
        <p class="page-sub">Manage YouTube videos for the public website</p>
    </div>
    <a href="{{ route('admin.videos.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Add Video</a>
</div>

<div class="sf-card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table sf-table mb-0">
                <thead>
                    <tr><th>Title</th><th>Category</th><th>Status</th><th class="text-end">Actions</th></tr>
                </thead>
                <tbody>
                    @forelse($videos as $video)
                    <tr>
                        <td><strong>{{ $video->title }}</strong><br><small class="text-muted">{{ Str::limit($video->youtube_url, 50) }}</small></td>
                        <td><span class="badge text-bg-light">{{ ucfirst($video->category) }}</span></td>
                        <td><span class="badge {{ $video->is_published ? 'text-bg-success' : 'text-bg-secondary' }}">{{ $video->is_published ? 'Published' : 'Draft' }}</span></td>
                        <td class="text-end">
                            <form method="POST" action="{{ route('admin.videos.destroy', $video) }}" class="d-inline" onsubmit="return confirm('Delete?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-soft-danger"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="4" class="text-center empty-state">No videos found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="card-footer">{{ $videos->links() }}</div>
</div>
@endsection
