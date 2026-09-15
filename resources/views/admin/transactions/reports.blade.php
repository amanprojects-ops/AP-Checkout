@extends('layouts.app')

@section('title', 'Platform Reports')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Platform Reports 📈</h1>
        <p class="page-subtitle">Analyze transaction volume, success rates, and gateway performance.</p>
    </div>
</div>

<!-- Date Filter -->
<div class="card-glass mb-4">
    <div class="card-body-glass py-3">
        <form method="GET" action="{{ route('admin.reports') }}" class="row g-3 align-items-end">
            <div class="col-md-3">
                <label class="form-label text-muted small text-uppercase">Start Date</label>
                <input type="date" name="start_date" class="form-control" value="{{ request('start_date', now()->startOfMonth()->format('Y-m-d')) }}" style="background:var(--bg-card); color:var(--text); border-color:var(--border);">
            </div>
            <div class="col-md-3">
                <label class="form-label text-muted small text-uppercase">End Date</label>
                <input type="date" name="end_date" class="form-control" value="{{ request('end_date', now()->format('Y-m-d')) }}" style="background:var(--bg-card); color:var(--text); border-color:var(--border);">
            </div>
            <div class="col-md-3">
                <label class="form-label text-muted small text-uppercase">Gateway</label>
                <select name="gateway" class="form-select" style="background:var(--bg-card); color:var(--text); border-color:var(--border);">
                    <option value="">All Gateways</option>
                    <option value="phonepe" {{ request('gateway') == 'phonepe' ? 'selected' : '' }}>PhonePe</option>
                    <option value="bharatpe" {{ request('gateway') == 'bharatpe' ? 'selected' : '' }}>BharatPe</option>
                    <option value="googlepay" {{ request('gateway') == 'googlepay' ? 'selected' : '' }}>Google Pay</option>
                    <option value="paytm" {{ request('gateway') == 'paytm' ? 'selected' : '' }}>Paytm</option>
                    <option value="hdfc" {{ request('gateway') == 'hdfc' ? 'selected' : '' }}>HDFC</option>
                </select>
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn-primary-g w-100">
                    <i class="ri-filter-3-line"></i> Generate Report
                </button>
            </div>
        </form>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-lg-8">
        <div class="card-glass h-100">
            <div class="card-header-glass">
                <i class="ri-bar-chart-box-line"></i> Transaction Volume (Last 7 Days)
            </div>
            <div class="card-body-glass" style="height: 350px; display: flex; align-items: center; justify-content: center; background: rgba(0,0,0,0.1);">
                <!-- Placeholder for Chart.js -->
                <div class="text-center text-muted">
                    <i class="ri-pie-chart-2-line" style="font-size: 3rem;"></i>
                    <p class="mt-2">Chart integration coming soon.</p>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4">
        <div class="card-glass h-100">
            <div class="card-header-glass">
                <i class="ri-pie-chart-line"></i> Summary
            </div>
            <div class="card-body-glass">
                <div class="d-flex justify-content-between align-items-center mb-3 p-3" style="background:rgba(16,185,129,0.1); border-radius:10px; border:1px solid rgba(16,185,129,0.2);">
                    <div>
                        <div style="font-size:0.75rem; color:#34d399; text-transform:uppercase; font-weight:600;">Success Volume</div>
                        <div style="font-size:1.4rem; font-weight:800; color:white;">₹{{ number_format($stats['success_amount'] ?? 0, 2) }}</div>
                    </div>
                    <div style="font-size:2rem; color:#34d399;"><i class="ri-checkbox-circle-line"></i></div>
                </div>
                
                <div class="d-flex justify-content-between align-items-center mb-3 p-3" style="background:rgba(239,68,68,0.1); border-radius:10px; border:1px solid rgba(239,68,68,0.2);">
                    <div>
                        <div style="font-size:0.75rem; color:#f87171; text-transform:uppercase; font-weight:600;">Failed Volume</div>
                        <div style="font-size:1.4rem; font-weight:800; color:white;">₹{{ number_format($stats['failed_amount'] ?? 0, 2) }}</div>
                    </div>
                    <div style="font-size:2rem; color:#f87171;"><i class="ri-close-circle-line"></i></div>
                </div>
                
                <div class="d-flex justify-content-between align-items-center p-3" style="background:rgba(245,158,11,0.1); border-radius:10px; border:1px solid rgba(245,158,11,0.2);">
                    <div>
                        <div style="font-size:0.75rem; color:#fbbf24; text-transform:uppercase; font-weight:600;">Pending Volume</div>
                        <div style="font-size:1.4rem; font-weight:800; color:white;">₹{{ number_format($stats['pending_amount'] ?? 0, 2) }}</div>
                    </div>
                    <div style="font-size:2rem; color:#fbbf24;"><i class="ri-time-line"></i></div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
