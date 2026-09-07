@extends('layouts.app')

@section('title', 'Library')
@section('content')

<div class="page-head">
    <div>
        <h1 class="page-title">Library Catalog</h1>
        <div class="page-sub">Books, copies and lending status</div>
    </div>
    <div class="toolbar">
        <a href="{{ route('library.issues') }}" class="btn btn-light border"><i class="bi bi-arrow-left-right me-1"></i>Issue / Returns</a>
        <a href="{{ route('library.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Add Book</a>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-6 col-md-2"><div class="summary-pill"><span class="sp-ic stat-tile-1"><i class="bi bi-journal"></i></span><div><div class="sp-v">{{ $summary['titles'] }}</div><div class="sp-l">Titles</div></div></div></div>
    <div class="col-6 col-md-2"><div class="summary-pill"><span class="sp-ic stat-tile-2"><i class="bi bi-collection"></i></span><div><div class="sp-v">{{ $summary['copies'] }}</div><div class="sp-l">Copies</div></div></div></div>
    <div class="col-6 col-md-2"><div class="summary-pill"><span class="sp-ic stat-tile-6"><i class="bi bi-box-seam"></i></span><div><div class="sp-v">{{ $summary['available'] }}</div><div class="sp-l">Available</div></div></div></div>
    <div class="col-6 col-md-2"><div class="summary-pill"><span class="sp-ic stat-tile-4"><i class="bi bi-arrow-left-right"></i></span><div><div class="sp-v">{{ $summary['issued'] }}</div><div class="sp-l">Issued out</div></div></div></div>
    <div class="col-6 col-md-2"><div class="summary-pill"><span class="sp-ic stat-tile-5"><i class="bi bi-alarm"></i></span><div><div class="sp-v {{ $summary['overdue'] ? 'text-danger' : '' }}">{{ $summary['overdue'] }}</div><div class="sp-l">Overdue</div></div></div></div>
    <div class="col-6 col-md-2"><div class="summary-pill"><span class="sp-ic stat-tile-3"><i class="bi bi-arrow-right-left"></i></span><div><div class="sp-v">{{ $summary['copies'] - $summary['available'] }}</div><div class="sp-l">On loan</div></div></div></div>
</div>

<div class="filter-bar">
    <form method="GET" class="row g-2 align-items-end">
        <div class="col-md-4"><x-select name="category" label="Category" :options="$categories" value="{{ request('category') }}" placeholder="All categories" /></div>
        <div class="col-md-5"><label class="form-label">Search</label><input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Title, author or ISBN"></div>
        <div class="col-md-3 d-flex gap-2"><button class="btn btn-soft-primary px-3"><i class="bi bi-search me-1"></i>Filter</button>
            @if(request()->hasAny(['category','q']))<a href="{{ route('library.index') }}" class="btn btn-light px-3">Reset</a>@endif
        </div>
    </form>
</div>

<div class="row g-3">
    @forelse($books as $book)
        <div class="col-md-6 col-xxl-4">
            <div class="sf-card h-100">
                <div class="card-body">
                    <div class="d-flex align-items-start gap-3">
                        <span class="stat-tile-3 stat-icon" style="margin:0"><i class="bi bi-book-half"></i></span>
                        <div class="flex-grow-1">
                            <h6 class="fw-bold mb-0">{{ \Illuminate\Support\Str::limit($book->title, 42) }}</h6>
                            <div class="text-soft fs-8">{{ $book->author ?: 'Author unknown' }} @if($book->category)<span class="badge text-bg-light border ms-1">{{ $book->category }}</span>@endif</div>
                        </div>
                        <div class="toolbar">
                            <a href="{{ route('library.edit', $book) }}" class="btn btn-sm btn-light border"><i class="bi bi-pencil"></i></a>
                            <form method="POST" action="{{ route('library.destroy', $book) }}" data-confirm="Delete book '{{ $book->title }}'?">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-soft-danger"><i class="bi bi-trash3"></i></button>
                            </form>
                        </div>
                    </div>
                    <div class="d-flex gap-3 mt-3 fs-8 flex-wrap">
                        <span class="text-soft">Copies: <b class="text-dark">{{ $book->quantity }}</b></span>
                        <span class="text-soft">Available: <b class="{{ $book->available ? 'text-success' : 'text-danger' }}">{{ $book->available }}</b></span>
                        <span class="text-soft">On loan: <b class="text-dark">{{ $book->issues_count }}</b></span>
                        <span class="ms-auto text-soft">{{ $book->location ?: '—' }}</span>
                    </div>
                    @if($book->available === 0)
                        <div class="alert alert-warning py-1 px-2 fs-8 mt-2 mb-0"><i class="bi bi-exclamation-triangle me-1"></i>All copies issued</div>
                    @endif
                </div>
            </div>
        </div>
    @empty
        <div class="col-12"><div class="sf-card"><div class="empty-state py-5"><i class="bi bi-journal-x"></i><div class="es-title">No books in the catalog</div>Add your first title or adjust the filters.</div></div></div>
    @endforelse
</div>
<div class="mt-3">{{ $books->links() }}</div>
@endsection
