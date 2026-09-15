@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Dashboard 📊</h1>
        <p class="page-subtitle">Welcome back, {{ $user->name }}! Here's your payment overview.</p>
    </div>
    <div class="d-flex gap-2">
        <span class="badge badge-pill" style="background:rgba(99,102,241,0.15); color:#a5b4fc; border:1px solid rgba(99,102,241,0.2); font-size:0.78rem; padding:6px 14px;">
            <i class="ri-time-line"></i> {{ now()->format('d M Y, h:i A') }}
        </span>
    </div>
</div>

<!-- Today's Stats -->
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card success">
            <div class="stat-icon success"><i class="ri-checkbox-circle-line"></i></div>
            <div class="stat-value">₹{{ number_format($stats['today_success_amount'], 2) }}</div>
            <div class="stat-label">Today's Success Amount</div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card primary">
            <div class="stat-icon primary"><i class="ri-exchange-line"></i></div>
            <div class="stat-value">{{ number_format($stats['today_success_count']) }}</div>
            <div class="stat-label">Today's Successful Txns</div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card warning">
            <div class="stat-icon warning"><i class="ri-time-line"></i></div>
            <div class="stat-value">₹{{ number_format($stats['today_pending_amount'], 2) }}</div>
            <div class="stat-label">Today's Pending Amount</div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card danger">
            <div class="stat-icon danger"><i class="ri-close-circle-line"></i></div>
            <div class="stat-value">₹{{ number_format($stats['today_failed_amount'], 2) }}</div>
            <div class="stat-label">Today's Failed Amount</div>
        </div>
    </div>
</div>

<!-- Overall Stats -->
<div class="row g-3 mb-4">
    @if($user->isAdmin())
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card primary">
            <div class="stat-icon primary"><i class="ri-group-line"></i></div>
            <div class="stat-value">{{ number_format($stats['total_users']) }}</div>
            <div class="stat-label">Total Users</div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card success">
            <div class="stat-icon success"><i class="ri-money-rupee-circle-line"></i></div>
            <div class="stat-value">₹{{ number_format($stats['total_success_amount'], 2) }}</div>
            <div class="stat-label">Total Success Amount</div>
        </div>
    </div>
    @endif
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card primary">
            <div class="stat-icon primary"><i class="ri-file-list-3-line"></i></div>
            <div class="stat-value">{{ number_format($stats['total_orders']) }}</div>
            <div class="stat-label">Total Orders</div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card warning">
            <div class="stat-icon warning"><i class="ri-loader-4-line"></i></div>
            <div class="stat-value">{{ number_format($stats['total_pending']) }}</div>
            <div class="stat-label">Pending Orders</div>
        </div>
    </div>
</div>

<!-- Connected Gateways -->
<div class="row g-3 mb-4">
    <div class="col-12">
        <div class="card-glass">
            <div class="card-header-glass">
                <i class="ri-plug-line"></i> Connected Payment Gateways
            </div>
            <div class="card-body-glass">
                <div class="d-flex flex-wrap gap-2">
                    @php
                        $gateways = [
                            'PhonePe'    => [$user->phonepe_connected,    'ri-smartphone-line',       '#6366f1'],
                            'BharatPe'   => [$user->bharatpe_connected,   'ri-bank-card-line',        '#06b6d4'],
                            'Google Pay' => [$user->googlepay_connected,  'ri-google-line',           '#10b981'],
                            'Paytm'      => [$user->paytm_connected,      'ri-secure-payment-line',   '#3b82f6'],
                            'HDFC'       => [$user->hdfc_connected,       'ri-building-2-line',       '#f59e0b'],
                            'SBI'        => [$user->sbi_connected,        'ri-bank-line',             '#8b5cf6'],
                            'Mobikwik'   => [$user->mobikwik_connected,   'ri-wallet-3-line',         '#ec4899'],
                            'Freecharge' => [$user->freecharge_connected, 'ri-flashlight-line',       '#ef4444'],
                        ];
                    @endphp
                    @foreach($gateways as $name => [$status, $icon, $color])
                        @php $active = in_array($status, ['Yes', 'yes', '1']); @endphp
                        <div style="
                            display: flex; align-items: center; gap: 8px;
                            background: {{ $active ? 'rgba(16,185,129,0.12)' : 'rgba(255,255,255,0.04)' }};
                            border: 1px solid {{ $active ? 'rgba(16,185,129,0.25)' : 'rgba(255,255,255,0.08)' }};
                            border-radius: 10px; padding: 10px 16px;
                        ">
                            <i class="{{ $icon }}" style="color: {{ $active ? '#34d399' : 'rgba(255,255,255,0.3)' }};"></i>
                            <span style="font-size:0.85rem; font-weight:500; color: {{ $active ? '#d1fae5' : 'rgba(255,255,255,0.4)' }};">
                                {{ $name }}
                            </span>
                            @if($active)
                                <span style="background:#10b981; border-radius:50%; width:7px; height:7px; display:inline-block;"></span>
                            @else
                                <span style="background:rgba(255,255,255,0.2); border-radius:50%; width:7px; height:7px; display:inline-block;"></span>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Transactions -->
<div class="card-glass">
    <div class="card-header-glass d-flex align-items-center justify-content-between">
        <span><i class="ri-history-line"></i> Recent Transactions</span>
        <a href="{{ route('transactions.index') }}" class="btn-glass" style="font-size:0.78rem; padding:5px 12px;">
            View All <i class="ri-arrow-right-line"></i>
        </a>
    </div>
    <div class="card-body-glass p-0">
        <div style="overflow-x:auto;">
            <table class="table table-glass table-hover mb-0">
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Mobile</th>
                        <th>Amount</th>
                        <th>Method</th>
                        <th>Status</th>
                        <th>UTR</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentOrders as $order)
                    <tr>
                        <td><code style="color:#a5b4fc; font-size:0.78rem;">{{ $order->order_id }}</code></td>
                        <td>{{ $order->customer_mobile }}</td>
                        <td style="font-weight:600; color:white;">₹{{ number_format($order->amount, 2) }}</td>
                        <td>
                            <span style="background:rgba(99,102,241,0.15); color:#a5b4fc; padding:3px 10px; border-radius:6px; font-size:0.75rem;">
                                {{ ucfirst($order->method ?? 'N/A') }}
                            </span>
                        </td>
                        <td>
                            @if($order->status === 'SUCCESS')
                                <span class="badge badge-success badge-pill">✓ Success</span>
                            @elseif($order->status === 'PENDING')
                                <span class="badge badge-pending badge-pill">⏳ Pending</span>
                            @else
                                <span class="badge badge-failed badge-pill">✗ Failed</span>
                            @endif
                        </td>
                        <td style="font-size:0.78rem; color:var(--text-muted);">{{ $order->utr ?? '—' }}</td>
                        <td style="font-size:0.78rem; color:var(--text-muted);">
                            {{ $order->create_date ? $order->create_date->format('d M, H:i') : '—' }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" style="text-align:center; color:var(--text-muted); padding:40px;">
                            <i class="ri-inbox-line" style="font-size:2rem; display:block; margin-bottom:8px;"></i>
                            No transactions yet
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
