@extends('layouts.app')
@section('title', 'Manage News')

@section('content')
<div class="page-head">
    <div>
        <h1 class="page-title">News Management</h1>
        <p class="page-sub">Create and manage news articles for the public website</p>
    </div>
    <div class="toolbar">
        <a href="{{ route('admin.news.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Add News</a>
    </div>
</div>

<div class="sf-card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span>All News Articles</span>
        <form method="GET" class="d-flex gap-2">
            <input type="text" name="search" class="form-control form-control-sm" placeholder="Search..." value="{{ request('search') }}" style="width:200px;">
            <select name="status" class="form-select form-select-sm" style="width:130px;">
                <option value="">All Status</option>
                <option value="published" {{ request('status') === 'published' ? 'selected' : '' }}>Published</option>
                <option value="draft" {{ request('status') === 'draft' ? 'selected' : '' }}>Draft</option>
            </select>
            <button class="btn btn-sm btn-light"><i class="bi bi-search"></i></button>
        </form>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table sf-table mb-0">
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Category</th>
                        <th>Status</th>
                        <th>Published</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($news as $article)
                    <tr>
                        <td><strong>{{ $article->title }}</strong></td>
                        <td><span class="badge text-bg-light">{{ ucfirst($article->category) }}</span></td>
                        <td>
                            @if($article->is_published)
                                <span class="badge text-bg-success">Published</span>
                            @else
                                <span class="badge text-bg-secondary">Draft</span>
                            @endif
                        </td>
                        <td>{{ $article->published_at?->format('M d, Y') ?? '-' }}</td>
                        <td class="text-end">
                            <a href="{{ route('admin.news.edit', $article) }}" class="btn btn-sm btn-soft-primary"><i class="bi bi-pencil"></i></a>
                            <form method="POST" action="{{ route('admin.news.destroy', $article) }}" class="d-inline" onsubmit="return confirm('Delete this article?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-soft-danger"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="text-center empty-state">No news articles found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="card-footer">{{ $news->links() }}</div>
</div>
@endsection
