@extends('layouts.app')

@section('title', 'Invoice '.$invoice->invoice_no)
@section('content')
<div class="page-head no-print">
    <div>
        <h1 class="page-title">Fee Invoice</h1>
        <div class="page-sub">{{ $invoice->invoice_no }}</div>
    </div>
    <div class="toolbar">
        <a href="{{ route('finance.invoices') }}" class="btn btn-light border"><i class="bi bi-arrow-left me-1"></i>Collection</a>
        <a href="{{ route('finance.invoices.pdf', $invoice) }}" class="btn btn-soft-primary"><i class="bi bi-file-earmark-pdf me-1"></i>Download PDF</a>
        <button onclick="window.print()" class="btn btn-primary"><i class="bi bi-printer me-1"></i>Print</button>
    </div>
</div>

<div class="row justify-content-center py-3">
    <div class="col-lg-8">
        <div class="sf-card print-area p-4">
            {{-- Header --}}
            <div class="d-flex justify-content-between align-items-start flex-wrap gap-3 pb-3 border-bottom">
                <div class="d-flex align-items-center gap-3">
                    @if($logo = school_logo_url())
                        <img src="{{ $logo }}" style="max-height:64px;max-width:64px" alt="">
                    @else
                        <span class="brand-logo" style="width:56px;height:56px"><i class="bi-mortarboard-fill"></i></span>
                    @endif
                    <div>
                        <h4 class="fw-bold mb-0">{{ school_setting('school_name') }}</h4>
                        <div class="text-soft fs-8">{{ school_setting('address') }} · {{ school_setting('phone') }} · {{ school_setting('email') }}</div>
                    </div>
                </div>
                <div class="text-lg-end">
                    <div class="text-uppercase ls-1 fs-8 text-soft fw-bold">Invoice</div>
                    <div class="fw-bold fs-4 text-primary">{{ $invoice->invoice_no }}</div>
                    <div class="text-soft fs-8">Issued {{ school_date($invoice->created_at) }}</div>
                </div>
            </div>

            {{-- Bill to --}}
            <div class="row mt-4 g-3">
                <div class="col-md-6">
                    <div class="text-uppercase fs-8 text-soft fw-bold mb-1">Billed To</div>
                    <div class="fw-bold text-dark">{{ $invoice->student->name }}</div>
                    <div class="fs-8 text-soft">{{ $invoice->student->student_id }} · {{ $invoice->student->admission_number }}</div>
                    <div class="fs-8 text-soft">{{ $invoice->student->full_class_name }} · Roll {{ $invoice->student->roll ?: '—' }}</div>
                </div>
                <div class="col-md-6 text-md-end">
                    <div class="text-uppercase fs-8 text-soft fw-bold mb-1">Details</div>
                    <div class="fs-8">Academic year: <b class="text-dark">{{ $invoice->academicYear?->name ?: current_academic_year()?->name }}</b></div>
                    <div class="fs-8">Due date: <b class="text-dark">{{ school_date($invoice->due_date) }}</b></div>
                    <div class="fs-8">Status: <span class="badge text-bg-{{ $invoice->status_badge }}">{{ ucfirst($invoice->status) }}</span></div>
                </div>
            </div>

            {{-- Lines --}}
            <table class="table mt-4 mb-0 align-middle" style="border:1px solid #e7ecf5">
                <thead><tr class="text-uppercase fs-8" style="background:#f8fafc">
                    <th class="py-2 px-3">Description</th><th class="py-2 px-3 text-end">Amount ({{ school_currency() }})</th>
                </tr></thead>
                <tbody>
                    <tr><td class="px-3 py-3"><div class="fw-semibold text-dark">{{ $invoice->title }}</div>@if($invoice->note)<div class="fs-8 text-soft">{{ $invoice->note }}</div>@endif</td>
                        <td class="px-3 py-3 text-end fw-bold">{{ number_format((float) $invoice->amount, 2) }}</td></tr>
                </tbody>
            </table>

            <div class="row mt-4">
                <div class="col-md-6">
                    @if($invoice->payments->count())
                        <h6 class="fw-bold fs-7">Payment History</h6>
                        <table class="table table-sm fs-8">
                            <thead><tr><th>Date</th><th>Method</th><th class="text-end">Amount</th></tr></thead>
                            <tbody>
                                @foreach($invoice->payments as $p)
                                    <tr><td>{{ school_date($p->paid_on) }}</td><td>{{ ucfirst($p->method) }}</td><td class="text-end">{{ number_format((float) $p->amount, 2) }}</td></tr>
                                @endforeach
                            </tbody>
                        </table>
                    @endif
                </div>
                <div class="col-md-6">
                    <div class="ms-md-auto" style="max-width:260px">
                        <div class="d-flex justify-content-between py-1"><span class="text-soft">Subtotal</span><b>{{ number_format((float) $invoice->amount, 2) }}</b></div>
                        <div class="d-flex justify-content-between py-1 text-success"><span class="text-soft">Paid</span><b>− {{ number_format((float) $invoice->paid_amount, 2) }}</b></div>
                        <div class="d-flex justify-content-between py-2 border-top fw-bold fs-5 {{ $invoice->due_amount > 0 ? 'text-danger' : 'text-success' }}">
                            <span>Balance Due</span><span>{{ number_format((float) $invoice->due_amount, 2) }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <hr class="my-4">
            <div class="d-flex justify-content-between align-items-end flex-wrap gap-3">
                <div class="fs-8 text-soft" style="max-width:380px">{{ school_setting('invoice_footer') }}</div>
                <div class="text-center">
                    <div class="text-soft fs-8 fw-bold mb-0">{{ school_setting('signature_name') }}</div>
                    <hr class="mb-1" style="width:180px">
                    <div class="text-soft fs-8">Authorized Signature</div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
