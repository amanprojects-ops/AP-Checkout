@extends('layouts.app')

@section('title', 'Settlements')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Settlements 🏦</h1>
        <p class="page-subtitle">Withdraw your collected payments directly to your bank account.</p>
    </div>
</div>

<div class="row g-4 mb-4">
    <!-- Wallet Balance & Request Form -->
    <div class="col-lg-4">
        <div class="card-glass mb-4" style="background: linear-gradient(135deg, rgba(99,102,241,0.1), rgba(139,92,246,0.1)); border: 1px solid rgba(99,102,241,0.3);">
            <div class="card-body-glass text-center py-5">
                <div style="font-size: 0.85rem; color: var(--text-muted); text-transform: uppercase; font-weight: 600; letter-spacing: 1px;">Available Wallet Balance</div>
                <div style="font-size: 2.5rem; font-weight: 800; color: white; margin: 10px 0;">₹{{ number_format($user->wallet_balance, 2) }}</div>
            </div>
        </div>

        <div class="card-glass">
            <div class="card-header-glass">
                <i class="ri-bank-card-line"></i> Request Settlement
            </div>
            <div class="card-body-glass">
                <form action="{{ route('settlements.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label text-muted small text-uppercase">Withdrawal Amount (₹)</label>
                        <input type="number" step="0.01" name="amount" class="form-control" placeholder="Enter amount" min="100" max="{{ (float)$user->wallet_balance }}" required style="background:var(--bg-card); color:var(--text); border-color:var(--border);">
                        <small class="text-muted mt-1 d-block">Minimum withdrawal: ₹100.00</small>
                    </div>
                    <button type="submit" class="btn-primary-g w-100" {{ $user->wallet_balance < 100 ? 'disabled' : '' }}>
                        <i class="ri-send-plane-fill"></i> Submit Request
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Settlement History -->
    <div class="col-lg-8">
        <div class="card-glass h-100">
            <div class="card-header-glass">
                <i class="ri-history-line"></i> Settlement History
            </div>
            <div class="card-body-glass p-0">
                <div class="table-responsive">
                    <table class="table table-glass mb-0">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Amount</th>
                                <th>Status</th>
                                <th>UTR Number</th>
                                <th>Remark</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($settlements as $st)
                                <tr>
                                    <td>{{ $st->created_at->format('d M Y, h:i A') }}</td>
                                    <td class="fw-bold">₹{{ number_format($st->amount, 2) }}</td>
                                    <td>
                                        @if($st->status === 0)
                                            <span class="badge badge-pending badge-pill">Pending</span>
                                        @elseif($st->status === 1)
                                            <span class="badge badge-success badge-pill">Success</span>
                                        @elseif($st->status === 2)
                                            <span class="badge badge-failed badge-pill">Rejected</span>
                                        @endif
                                    </td>
                                    <td>{{ $st->utr_no ?? 'N/A' }}</td>
                                    <td class="text-muted" style="max-width: 200px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                                        {{ $st->remark ?? '-' }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-4 text-muted">No settlements requested yet.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
