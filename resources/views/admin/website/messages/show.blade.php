@extends('layouts.app')
@section('title', 'Message Details')

@section('content')
<div class="page-head">
    <div>
        <h1 class="page-title">Message from {{ $message->name }}</h1>
        <p class="page-sub">{{ $message->subject ?? 'Contact Message' }}</p>
    </div>
    <a href="{{ route('admin.messages.index') }}" class="btn btn-light"><i class="bi bi-arrow-left"></i> Back</a>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="sf-card">
            <div class="card-header">Message</div>
            <div class="card-body">
                <div class="info-list">
                    <div><div class="k">Name</div><div class="v">{{ $message->name }}</div></div>
                    <div><div class="k">Email</div><div class="v">{{ $message->email }}</div></div>
                    <div><div class="k">Phone</div><div class="v">{{ $message->phone ?? '-' }}</div></div>
                    <div><div class="k">Subject</div><div class="v">{{ $message->subject ?? '-' }}</div></div>
                    <div><div class="k">Date</div><div class="v">{{ $message->created_at->format('M d, Y h:i A') }}</div></div>
                </div>
                <div class="mt-3 p-3" style="background:var(--sf-body-bg);border-radius:10px;">
                    {{ $message->message }}
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="sf-card">
            <div class="card-header">Update Status</div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.messages.update-status', $message) }}">
                    @csrf @method('PATCH')
                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            @foreach(['new','read','replied','archived'] as $s)
                                <option value="{{ $s }}" {{ $message->status === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Admin Reply</label>
                        <textarea name="admin_reply" class="form-control" rows="4">{{ $message->admin_reply }}</textarea>
                    </div>
                    <button type="submit" class="btn btn-primary w-100"><i class="bi bi-check-lg"></i> Update</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
