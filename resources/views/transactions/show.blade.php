@extends('layouts.app')

@section('title', 'Order Details')

@section('content')
<div class="page-header d-flex justify-content-between align-items-center">
    <div>
        <h1 class="page-title">Order #{{ $order->order_id }}</h1>
        <p class="page-subtitle">Transaction Details</p>
    </div>
    <a href="{{ route('transactions.index') }}" class="btn-glass">
        <i class="ri-arrow-left-line"></i> Back to Transactions
    </a>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card-glass h-100">
            <div class="card-header-glass d-flex justify-content-between align-items-center">
                <span><i class="ri-file-info-line"></i> Order Information</span>
                @if($order->status === 'SUCCESS')
                    <span class="badge badge-success badge-pill">✓ SUCCESS</span>
                @elseif($order->status === 'PENDING')
                    <span class="badge badge-pending badge-pill">⏳ PENDING</span>
                @else
                    <span class="badge badge-failed badge-pill">✗ FAILED</span>
                @endif
            </div>
            <div class="card-body-glass">
                <div class="row g-4">
                    <div class="col-md-6">
                        <label class="text-muted" style="font-size:0.8rem; font-weight:600; letter-spacing:0.05em; text-transform:uppercase;">Amount</label>
                        <div style="font-size:1.5rem; font-weight:800; color:white;">₹{{ number_format($order->amount, 2) }}</div>
                    </div>
                    <div class="col-md-6">
                        <label class="text-muted" style="font-size:0.8rem; font-weight:600; letter-spacing:0.05em; text-transform:uppercase;">Date & Time</label>
                        <div style="font-size:1.1rem; color:var(--text);">{{ $order->create_date ? $order->create_date->format('d M Y, h:i A') : 'N/A' }}</div>
                    </div>
                    <div class="col-md-6">
                        <label class="text-muted" style="font-size:0.8rem; font-weight:600; letter-spacing:0.05em; text-transform:uppercase;">Customer Name</label>
                        <div style="font-size:1.1rem; color:var(--text);">{{ $order->customer_name ?? '—' }}</div>
                    </div>
                    <div class="col-md-6">
                        <label class="text-muted" style="font-size:0.8rem; font-weight:600; letter-spacing:0.05em; text-transform:uppercase;">Customer Mobile</label>
                        <div style="font-size:1.1rem; color:var(--text);">{{ $order->customer_mobile ?? '—' }}</div>
                    </div>
                    <div class="col-12">
                        <hr style="border-color:var(--border);">
                    </div>
                    <div class="col-md-6">
                        <label class="text-muted" style="font-size:0.8rem; font-weight:600; letter-spacing:0.05em; text-transform:uppercase;">Payment Gateway</label>
                        <div>
                            <span style="background:rgba(99,102,241,0.15); color:#a5b4fc; padding:4px 12px; border-radius:6px; font-size:0.85rem; font-weight:500;">
                                {{ ucfirst($order->method ?? 'N/A') }}
                            </span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="text-muted" style="font-size:0.8rem; font-weight:600; letter-spacing:0.05em; text-transform:uppercase;">Gateway Transaction ID</label>
                        <div style="font-size:1rem; color:var(--text); word-break:break-all;">{{ $order->gateway_txn ?? '—' }}</div>
                    </div>
                    <div class="col-md-6">
                        <label class="text-muted" style="font-size:0.8rem; font-weight:600; letter-spacing:0.05em; text-transform:uppercase;">Bank UTR</label>
                        <div style="font-size:1rem; color:var(--text); word-break:break-all; font-family:monospace; color:#34d399;">{{ $order->utr ?? '—' }}</div>
                    </div>
                    <div class="col-md-6">
                        <label class="text-muted" style="font-size:0.8rem; font-weight:600; letter-spacing:0.05em; text-transform:uppercase;">System Transaction ID</label>
                        <div style="font-size:1rem; color:var(--text); word-break:break-all;">{{ $order->byteTransactionId ?? '—' }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4">
        <div class="card-glass mb-4">
            <div class="card-header-glass">
                <i class="ri-link-line"></i> Integration Details
            </div>
            <div class="card-body-glass">
                <div class="mb-3">
                    <label class="text-muted" style="font-size:0.75rem; font-weight:600; text-transform:uppercase;">Redirect URL</label>
                    <div style="background:rgba(0,0,0,0.2); padding:8px 12px; border-radius:6px; border:1px solid var(--border); font-size:0.85rem; word-break:break-all;">
                        {{ $order->redirect_url ?? 'N/A' }}
                    </div>
                </div>
                <div class="mb-3">
                    <label class="text-muted" style="font-size:0.75rem; font-weight:600; text-transform:uppercase;">Remark 1</label>
                    <div style="font-size:0.9rem;">{{ $order->remark1 ?? '—' }}</div>
                </div>
                <div>
                    <label class="text-muted" style="font-size:0.75rem; font-weight:600; text-transform:uppercase;">Remark 2</label>
                    <div style="font-size:0.9rem;">{{ $order->remark2 ?? '—' }}</div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
