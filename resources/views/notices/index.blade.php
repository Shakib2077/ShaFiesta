@extends('layouts.app')

@section('title', 'Notices')
@section('content')

<div class="page-head">
    <div>
        <h1 class="page-title">Notices</h1>
        <div class="page-sub">Announcements to the school community</div>
    </div>
    <a href="{{ route('notices.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Create Notice</a>
</div>

<div class="filter-bar">
    <form method="GET" class="row g-2 align-items-end">
        <div class="col-md-4"><x-select name="audience" label="Audience" :options="['all'=>'Everyone','students'=>'Students','teachers'=>'Teachers','staff'=>'Staff','parents'=>'Parents']" value="{{ request('audience') }}" placeholder="All audiences" /></div>
        <div class="col-md-5"><label class="form-label">Search</label><input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Notice title"></div>
        <div class="col-md-3 d-flex gap-2"><button class="btn btn-soft-primary px-3"><i class="bi bi-search"></i></button>
            @if(request()->hasAny(['audience','q']))<a href="{{ route('notices.index') }}" class="btn btn-light px-3">Reset</a>@endif
        </div>
    </form>
</div>

<div class="row g-3">
    @forelse($notices as $notice)
        <div class="col-md-6">
            <div class="sf-card h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start gap-2">
                        <span class="badge text-bg-light border"><i class="bi bi-megaphone me-1 text-primary"></i>{{ $notice->audience_label }}</span>
                        <div class="toolbar">
                            <a href="{{ route('notices.edit', $notice) }}" class="btn btn-sm btn-light border"><i class="bi bi-pencil"></i></a>
                            <form method="POST" action="{{ route('notices.destroy', $notice) }}" data-confirm="Delete this notice?">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-soft-danger"><i class="bi bi-trash3"></i></button>
                            </form>
                        </div>
                    </div>
                    <h5 class="fw-bold mt-2 mb-1">{{ $notice->title }}</h5>
                    <p class="text-muted fs-8 mb-2" style="white-space:pre-line">{{ \Illuminate\Support\Str::limit($notice->body, 200) }}</p>
                    <div class="d-flex justify-content-between text-soft fs-8 border-top pt-2">
                        <span><i class="bi bi-calendar3 me-1"></i>{{ school_date($notice->publish_date ?: $notice->created_at) }}</span>
                        <span>
                            @if($notice->is_published)<span class="badge text-bg-success">Published</span>@else<span class="badge text-bg-secondary">Draft</span>@endif
                        </span>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12"><div class="sf-card"><div class="empty-state py-5"><i class="bi bi-megaphone"></i><div class="es-title">No notices yet</div>Create announcements that carry the school branding.</div></div></div>
    @endforelse
</div>
<div class="mt-3">{{ $notices->links() }}</div>
@endsection
