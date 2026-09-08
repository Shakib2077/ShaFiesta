@extends('layouts.app')
@section('title', 'Inquiry Details')

@section('content')
<div class="page-head">
    <div>
        <h1 class="page-title">Inquiry — {{ $inquiry->student_name }}</h1>
        <p class="page-sub">Admission inquiry from {{ $inquiry->parent_name }}</p>
    </div>
    <a href="{{ route('admin.inquiries.index') }}" class="btn btn-light"><i class="bi bi-arrow-left"></i> Back</a>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="sf-card">
            <div class="card-header">Inquiry Details</div>
            <div class="card-body">
                <div class="info-list">
                    <div><div class="k">Student Name</div><div class="v">{{ $inquiry->student_name }}</div></div>
                    <div><div class="k">Parent Name</div><div class="v">{{ $inquiry->parent_name }}</div></div>
                    <div><div class="k">Phone</div><div class="v">{{ $inquiry->phone }}</div></div>
                    <div><div class="k">Email</div><div class="v">{{ $inquiry->email ?? '-' }}</div></div>
                    <div><div class="k">Desired Class</div><div class="v">{{ $inquiry->desired_class }}</div></div>
                    <div><div class="k">Previous School</div><div class="v">{{ $inquiry->previous_school ?? '-' }}</div></div>
                    <div><div class="k">Message</div><div class="v">{{ $inquiry->message ?? '-' }}</div></div>
                    <div><div class="k">Submitted</div><div class="v">{{ $inquiry->created_at->format('M d, Y h:i A') }}</div></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="sf-card">
            <div class="card-header">Update Status</div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.inquiries.update-status', $inquiry) }}">
                    @csrf @method('PATCH')
                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            @foreach(['new','contacted','enrolled','closed'] as $s)
                                <option value="{{ $s }}" {{ $inquiry->status === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Admin Notes</label>
                        <textarea name="admin_notes" class="form-control" rows="4">{{ $inquiry->admin_notes }}</textarea>
                    </div>
                    <button type="submit" class="btn btn-primary w-100"><i class="bi bi-check-lg"></i> Update</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
