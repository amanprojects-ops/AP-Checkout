@extends('layouts.app')

@section('title', 'Bank Payout')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Bank Payout 🏦</h1>
        <p class="page-subtitle">Transfer funds directly to any bank account via NEFT/IMPS/RTGS.</p>
    </div>
</div>

<div class="row">
    <div class="col-lg-6">
        <div class="card-glass mb-4">
            <div class="card-header-glass">
                <i class="ri-bank-card-line"></i> Initiate Bank Transfer
            </div>
            <div class="card-body-glass">
                <form method="POST" action="{{ route('payout.bank.process') }}">
                    @csrf
                    
                    <div class="form-group mb-3">
                        <label class="form-label text-muted small text-uppercase">Account Number *</label>
                        <input type="text" name="account_no" class="form-control" value="{{ old('account_no') }}" required placeholder="e.g. 123456789012"
                            style="background:rgba(255,255,255,0.05); color:white; border-color:var(--border);">
                        @error('account_no') <span class="text-danger small">{{ $message }}</span> @enderror
                    </div>

                    <div class="form-group mb-3">
                        <label class="form-label text-muted small text-uppercase">IFSC Code *</label>
                        <input type="text" name="ifsc" class="form-control" value="{{ old('ifsc') }}" required placeholder="e.g. SBIN0001234"
                            style="background:rgba(255,255,255,0.05); color:white; border-color:var(--border); text-transform:uppercase;"
                            maxlength="11">
                        @error('ifsc') <span class="text-danger small">{{ $message }}</span> @enderror
                    </div>

                    <div class="form-group mb-3">
                        <label class="form-label text-muted small text-uppercase">Beneficiary Name *</label>
                        <input type="text" name="name" class="form-control" value="{{ old('name') }}" required placeholder="Account Holder Name"
                            style="background:rgba(255,255,255,0.05); color:white; border-color:var(--border);">
                        @error('name') <span class="text-danger small">{{ $message }}</span> @enderror
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label text-muted small text-uppercase">Amount (₹) *</label>
                            <input type="number" step="0.01" name="amount" class="form-control" value="{{ old('amount') }}" required placeholder="100.00"
                                style="background:rgba(255,255,255,0.05); color:white; border-color:var(--border); font-size:1.25rem; font-weight:700;">
                            @error('amount') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted small text-uppercase">Transfer Mode *</label>
                            <select name="transfer_mode" class="form-select" required style="background:rgba(255,255,255,0.05); color:white; border-color:var(--border);">
                                <option value="IMPS" {{ old('transfer_mode') == 'IMPS' ? 'selected' : '' }}>IMPS (Instant)</option>
                                <option value="NEFT" {{ old('transfer_mode') == 'NEFT' ? 'selected' : '' }}>NEFT (Standard)</option>
                                <option value="RTGS" {{ old('transfer_mode') == 'RTGS' ? 'selected' : '' }}>RTGS (Large Amount)</option>
                            </select>
                            @error('transfer_mode') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <button type="submit" class="btn-primary-g w-100 py-2" style="font-size:1.1rem;">
                        <i class="ri-arrow-right-line"></i> Send Bank Payout
                    </button>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-lg-6">
        <div class="card-glass">
            <div class="card-header-glass">
                <i class="ri-information-line"></i> Bank Transfer Info
            </div>
            <div class="card-body-glass text-muted" style="font-size:0.85rem; line-height:1.6;">
                <p>1. <strong>IMPS</strong>: Instant transfer, maximum limit ₹5,00,000 per transaction. Available 24x7.</p>
                <p>2. <strong>NEFT</strong>: Settled in batches, usually takes 2-4 hours. Available 24x7.</p>
                <p>3. <strong>RTGS</strong>: Real-time settlement for transactions above ₹2,00,000.</p>
                <p class="mb-0 text-warning"><i class="ri-alert-line"></i> Ensure Account Number and IFSC are accurate. Transfers cannot be reversed.</p>
            </div>
        </div>
    </div>
</div>
@endsection
