@extends('layouts.app')

@section('title', 'Manage Merchants')

@section('content')
<div class="page-header d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="page-title">Merchant Management 🏪</h1>
        <p class="page-subtitle">Monitor registered merchants, payment gateways, and wallet balances.</p>
    </div>
    <a href="{{ route('admin.users.create') }}" class="btn-primary-g">
        <i class="ri-user-add-line"></i> Add New Merchant
    </a>
</div>

<!-- Metrics Overview -->
<div class="row g-3 mb-4">
    <div class="col-xl-3 col-sm-6">
        <div class="card-glass p-3">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <span class="text-muted small text-uppercase fw-bold">Promoted Merchants</span>
                    <h3 class="mt-2 mb-0 text-white fw-bold">{{ number_format($totalMerchants) }}</h3>
                </div>
                <div class="rounded-circle p-3" style="background: rgba(99, 102, 241, 0.15); color: #818cf8;">
                    <i class="ri-store-3-line ri-2x"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-sm-6">
        <div class="card-glass p-3">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <span class="text-muted small text-uppercase fw-bold">Total Clients</span>
                    <h3 class="mt-2 mb-0 text-white fw-bold">{{ number_format($totalUsers) }}</h3>
                </div>
                <div class="rounded-circle p-3" style="background: rgba(16, 185, 129, 0.15); color: #34d399;">
                    <i class="ri-team-line ri-2x"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-sm-6">
        <div class="card-glass p-3">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <span class="text-muted small text-uppercase fw-bold">Gateways Active</span>
                    <h3 class="mt-2 mb-0 text-white fw-bold">{{ number_format($connectedGatewaysCount) }}</h3>
                </div>
                <div class="rounded-circle p-3" style="background: rgba(245, 158, 11, 0.15); color: #fbbf24;">
                    <i class="ri-links-line ri-2x"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-sm-6">
        <div class="card-glass p-3">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <span class="text-muted small text-uppercase fw-bold">Total Merchant Balances</span>
                    <h3 class="mt-2 mb-0 text-success fw-bold">₹{{ number_format($totalWalletBalance, 2) }}</h3>
                </div>
                <div class="rounded-circle p-3" style="background: rgba(59, 130, 246, 0.15); color: #60a5fa;">
                    <i class="ri-wallet-3-line ri-2x"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Filters -->
<div class="card-glass mb-4">
    <div class="card-body-glass py-3">
        <div class="row g-3 align-items-center">
            <div class="col-md-3">
                <label class="form-label text-muted small text-uppercase">Role Filter</label>
                <select class="form-select" id="roleFilter">
                    <option value="">All Roles</option>
                    <option value="Merchant">Merchant</option>
                    <option value="User">User</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label text-muted small text-uppercase">Gateway Connected</label>
                <select class="form-select" id="gatewayFilter">
                    <option value="">All Gateways</option>
                    <option value="phonepe">PhonePe</option>
                    <option value="paytm">Paytm</option>
                    <option value="googlepay">GooglePay</option>
                    <option value="bharatpe">BharatPe</option>
                    <option value="hdfc">HDFC</option>
                    <option value="sbi">SBI</option>
                </select>
            </div>
            <div class="col-md-6 d-flex align-items-end justify-content-end">
                <button class="btn-glass" id="resetFilters">
                    <i class="ri-refresh-line"></i> Reset Filters
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Merchants Table -->
<div class="card-glass">
    <div class="card-header-glass">
        <i class="ri-store-2-line"></i> Merchant Directory
    </div>
    <div class="card-body-glass">
        <div class="table-responsive">
            <table class="table table-glass table-hover w-100" id="merchantsTable">
                <thead>
                    <tr>
                        <th>Merchant / Business</th>
                        <th>Contact</th>
                        <th>Wallet Balance</th>
                        <th>Gateways</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- DataTable handles population -->
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    const table = $('#merchantsTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: "{{ route('admin.merchants.index') }}",
            data: function (d) {
                d.role = $('#roleFilter').val();
                d.gateway = $('#gatewayFilter').val();
            }
        },
        columns: [
            { data: 'merchant_info', name: 'company' },
            { data: 'contact_info', name: 'mobile' },
            { data: 'wallet_formatted', name: 'wallet_balance' },
            { data: 'gateways', name: 'gateways', orderable: false, searchable: false },
            { data: 'role', name: 'role' },
            { data: 'status', name: 'acc_ban', orderable: false },
            { data: 'action', name: 'action', orderable: false, searchable: false }
        ],
        order: [[2, 'desc']],
        pageLength: 25,
        language: {
            search: "_INPUT_",
            searchPlaceholder: "Search merchant, company, mobile...",
            lengthMenu: "_MENU_ entries"
        }
    });

    $('#roleFilter, #gatewayFilter').on('change', function() {
        table.ajax.reload();
    });

    $('#resetFilters').on('click', function() {
        $('#roleFilter').val('');
        $('#gatewayFilter').val('');
        table.search('');
        table.ajax.reload();
    });
});
</script>
@endpush
