@extends('layouts.app')

@section('title', 'UPI Payout')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">UPI Payout 💸</h1>
        <p class="page-subtitle">Send money instantly to any UPI ID.</p>
    </div>
</div>

<div class="row">
    <div class="col-lg-6">
        <div class="card-glass mb-4">
            <div class="card-header-glass">
                <i class="ri-send-plane-line"></i> Initiate UPI Payout
            </div>
            <div class="card-body-glass">
                <form method="POST" action="{{ route('payout.upi.process') }}">
                    @csrf
                    
                    <div class="form-group mb-3">
                        <label class="form-label text-muted small text-uppercase">Beneficiary UPI ID *</label>
                        <input type="text" name="upi_id" class="form-control" value="{{ old('upi_id') }}" required placeholder="e.g. 9876543210@ybl"
                            style="background:rgba(255,255,255,0.05); color:white; border-color:var(--border);">
                        @error('upi_id') <span class="text-danger small">{{ $message }}</span> @enderror
                    </div>

                    <div class="form-group mb-3">
                        <label class="form-label text-muted small text-uppercase">Beneficiary Name *</label>
                        <input type="text" name="name" class="form-control" value="{{ old('name') }}" required placeholder="Account Holder Name"
                            style="background:rgba(255,255,255,0.05); color:white; border-color:var(--border);">
                        @error('name') <span class="text-danger small">{{ $message }}</span> @enderror
                    </div>

                    <div class="form-group mb-3">
                        <label class="form-label text-muted small text-uppercase">Amount (₹) *</label>
                        <input type="number" step="0.01" name="amount" class="form-control" value="{{ old('amount') }}" required placeholder="100.00"
                            style="background:rgba(255,255,255,0.05); color:white; border-color:var(--border); font-size:1.25rem; font-weight:700;">
                        @error('amount') <span class="text-danger small">{{ $message }}</span> @enderror
                    </div>

                    <div class="form-group mb-4">
                        <label class="form-label text-muted small text-uppercase">Remark (Optional)</label>
                        <input type="text" name="remark" class="form-control" value="{{ old('remark') }}" placeholder="e.g. Refund for Order #123"
                            style="background:rgba(255,255,255,0.05); color:white; border-color:var(--border);">
                        @error('remark') <span class="text-danger small">{{ $message }}</span> @enderror
                    </div>

                    <button type="submit" class="btn-primary-g w-100 py-2" style="font-size:1.1rem;">
                        <i class="ri-arrow-right-line"></i> Send Payout
                    </button>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-lg-6">
        <div class="card-glass">
            <div class="card-header-glass">
                <i class="ri-information-line"></i> Payout Guidelines
            </div>
            <div class="card-body-glass text-muted" style="font-size:0.85rem; line-height:1.6;">
                <p>1. UPI payouts are processed instantly 24x7.</p>
                <p>2. Maximum limit per UPI payout is ₹1,00,000 as per NPCI guidelines.</p>
                <p>3. Ensure the UPI ID is correct. Transactions to invalid UPI IDs will fail, but successful transactions cannot be reversed.</p>
                <p class="mb-0 text-warning"><i class="ri-alert-line"></i> Standard payout charges apply.</p>
            </div>
        </div>
    </div>
</div>
@endsection
