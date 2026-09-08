@extends('layouts.app')
@section('title', 'Contact Messages')

@section('content')
<div class="page-head">
    <div>
        <h1 class="page-title">Contact Messages</h1>
        <p class="page-sub">Messages submitted through the public contact form</p>
    </div>
</div>

<div class="row g-3 mb-4">
    @foreach(['all' => 'All', 'new' => 'New', 'read' => 'Read', 'replied' => 'Replied'] as $key => $label)
    <div class="col">
        <a href="{{ route('admin.messages.index', $key !== 'all' ? ['status' => $key] : []) }}"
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
                    <tr><th>Name</th><th>Email</th><th>Subject</th><th>Status</th><th>Date</th><th class="text-end">Actions</th></tr>
                </thead>
                <tbody>
                    @forelse($messages as $msg)
                    <tr>
                        <td><strong>{{ $msg->name }}</strong></td>
                        <td>{{ $msg->email }}</td>
                        <td>{{ $msg->subject ?? '-' }}</td>
                        <td>
                            @php $mc = ['new'=>'primary','read'=>'info','replied'=>'success','archived'=>'secondary']; @endphp
                            <span class="badge text-bg-{{ $mc[$msg->status] ?? 'secondary' }}">{{ ucfirst($msg->status) }}</span>
                        </td>
                        <td>{{ $msg->created_at->format('M d, Y') }}</td>
                        <td class="text-end">
                            <a href="{{ route('admin.messages.show', $msg) }}" class="btn btn-sm btn-soft-primary"><i class="bi bi-eye"></i></a>
                            <form method="POST" action="{{ route('admin.messages.destroy', $msg) }}" class="d-inline" onsubmit="return confirm('Delete?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-soft-danger"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="text-center empty-state">No messages found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="card-footer">{{ $messages->links() }}</div>
</div>
@endsection
