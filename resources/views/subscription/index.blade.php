@extends('layouts.app')

@section('title', 'Subscription')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Subscription & Billing 💳</h1>
        <p class="page-subtitle">Manage your payment gateway subscription plans.</p>
    </div>
</div>

<div class="row mb-4">
    <div class="col-12">
        <div class="card-glass text-center" style="padding:40px 20px;">
            <h5 class="text-muted mb-2 text-uppercase">Current Status</h5>
            
            @if(!$user->expiry)
                <h2 class="text-success" style="font-weight:800; font-size:2.5rem;">Lifetime Plan</h2>
                <p class="text-muted">You have lifetime access to the platform.</p>
            @elseif($user->expiry->isFuture())
                <h2 class="text-primary" style="font-weight:800; font-size:2.5rem; color:#a5b4fc !important;">
                    Active ({{ now()->diffInDays($user->expiry) }} days left)
                </h2>
                <p class="text-muted">Your subscription expires on <strong>{{ $user->expiry->format('d M Y') }}</strong></p>
            @else
                <h2 class="text-danger" style="font-weight:800; font-size:2.5rem;">Expired</h2>
                <p class="text-muted">Your subscription expired on <strong>{{ $user->expiry->format('d M Y') }}</strong>. Please renew immediately to prevent API interruption.</p>
            @endif
        </div>
    </div>
</div>

<div class="row">
    <!-- Monthly Plan -->
    <div class="col-md-6 mb-4">
        <div class="card-glass h-100" style="border: 2px solid transparent; transition: all 0.3s; position:relative;">
            <div class="card-body-glass text-center p-4">
                <h4 class="text-white mb-2">Monthly Plan</h4>
                <div class="my-3">
                    <span style="font-size:3rem; font-weight:800; color:#fff;">₹999</span>
                    <span class="text-muted">/ month</span>
                </div>
                <ul class="text-start text-muted mb-4" style="list-style:none; padding:0; font-size:0.95rem; line-height:2;">
                    <li><i class="ri-check-line text-success me-2"></i> All Payment Gateways Access</li>
                    <li><i class="ri-check-line text-success me-2"></i> Unlimited Transactions</li>
                    <li><i class="ri-check-line text-success me-2"></i> UPI & Bank Payouts</li>
                    <li><i class="ri-check-line text-success me-2"></i> Standard Support</li>
                </ul>
                <form action="{{ route('subscription.renew') }}" method="POST">
                    @csrf
                    <input type="hidden" name="plan" value="monthly">
                    <button class="btn-glass w-100 py-2 text-white">Renew Monthly</button>
                </form>
            </div>
        </div>
    </div>

    <!-- Yearly Plan -->
    <div class="col-md-6 mb-4">
        <div class="card-glass h-100" style="border: 2px solid var(--primary); transition: all 0.3s; position:relative; background:rgba(99,102,241,0.05);">
            <div style="position:absolute; top:-12px; right:20px; background:var(--primary); color:white; padding:4px 12px; border-radius:20px; font-size:0.75rem; font-weight:bold; box-shadow:0 4px 10px rgba(99,102,241,0.3);">
                RECOMMENDED
            </div>
            <div class="card-body-glass text-center p-4">
                <h4 class="text-white mb-2">Yearly Plan</h4>
                <div class="my-3">
                    <span style="font-size:3rem; font-weight:800; color:#fff;">₹9,999</span>
                    <span class="text-muted">/ year</span>
                </div>
                <ul class="text-start text-muted mb-4" style="list-style:none; padding:0; font-size:0.95rem; line-height:2;">
                    <li><i class="ri-check-line text-success me-2"></i> All Payment Gateways Access</li>
                    <li><i class="ri-check-line text-success me-2"></i> Unlimited Transactions</li>
                    <li><i class="ri-check-line text-success me-2"></i> UPI & Bank Payouts</li>
                    <li><i class="ri-check-line text-success me-2"></i> <strong class="text-white">Priority 24/7 Support</strong></li>
                    <li><i class="ri-check-line text-success me-2"></i> <strong class="text-white">Save ₹1,989</strong></li>
                </ul>
                <form action="{{ route('subscription.renew') }}" method="POST">
                    @csrf
                    <input type="hidden" name="plan" value="yearly">
                    <button class="btn-primary-g w-100 py-2">Renew Yearly</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
