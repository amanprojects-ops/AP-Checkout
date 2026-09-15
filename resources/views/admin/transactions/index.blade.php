@extends('layouts.app')

@section('title', 'All Transactions (Admin)')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">All System Transactions 👑</h1>
        <p class="page-subtitle">Admin view of all orders across the platform.</p>
    </div>
</div>

<div class="card-glass mb-4">
    <div class="card-body-glass py-3">
        <div class="row g-3 align-items-center">
            <div class="col-md-3">
                <label class="form-label text-muted small text-uppercase">Status Filter</label>
                <select class="form-select" id="statusFilter" style="background:var(--bg-card); color:var(--text); border-color:var(--border);">
                    <option value="">All Statuses</option>
                    <option value="SUCCESS">Success</option>
                    <option value="PENDING">Pending</option>
                    <option value="FAILED">Failed</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label text-muted small text-uppercase">Gateway</label>
                <select class="form-select" id="gatewayFilter" style="background:var(--bg-card); color:var(--text); border-color:var(--border);">
                    <option value="">All Gateways</option>
                    <option value="phonepe">PhonePe</option>
                    <option value="bharatpe">BharatPe</option>
                    <option value="googlepay">Google Pay</option>
                    <option value="paytm">Paytm</option>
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

<div class="card-glass">
    <div class="card-header-glass d-flex justify-content-between align-items-center">
        <span><i class="ri-global-line"></i> Platform Transactions</span>
        <button class="btn-primary-g" onclick="$('#adminTransactionsTable').DataTable().ajax.reload()">
            <i class="ri-refresh-line"></i> Refresh
        </button>
    </div>
    <div class="card-body-glass">
        <table class="table table-glass table-hover w-100" id="adminTransactionsTable">
            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>User / Merchant</th>
                    <th>Mobile</th>
                    <th>Amount</th>
                    <th>Method</th>
                    <th>Status</th>
                    <th>UTR</th>
                    <th>Date</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <!-- DataTables will populate this -->
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    const table = $('#adminTransactionsTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: "{{ route('admin.transactions.data') }}",
            data: function (d) {
                d.status = $('#statusFilter').val();
                d.gateway = $('#gatewayFilter').val();
            }
        },
        columns: [
            { data: 'order_id', name: 'order_id', render: function(data) {
                return '<code style="color:#a5b4fc; font-size:0.8rem;">' + data + '</code>';
            }},
            { data: 'user_name', name: 'user.name', render: function(data, type, row) {
                return '<div style="font-weight:600;">' + (data ? data : 'Unknown') + '</div>' + 
                       '<div style="font-size:0.75rem; color:var(--text-muted);">' + (row.user_mobile ? row.user_mobile : '') + '</div>';
            }},
            { data: 'customer_mobile', name: 'customer_mobile' },
            { data: 'amount_fmt', name: 'amount', render: function(data) {
                return '<span style="font-weight:600; color:white;">' + data + '</span>';
            }},
            { data: 'method', name: 'method', render: function(data) {
                return '<span style="background:rgba(99,102,241,0.15); color:#a5b4fc; padding:3px 10px; border-radius:6px; font-size:0.75rem;">' + (data ? data.toUpperCase() : 'N/A') + '</span>';
            }},
            { data: 'status_badge', name: 'status', orderable: false, searchable: false },
            { data: 'utr', name: 'utr', render: function(data, type, row) {
                return (data ? data : (row.gateway_txn ? row.gateway_txn : '—'));
            }},
            { data: 'create_date', name: 'create_date', render: function(data) {
                if(!data) return '—';
                const d = new Date(data);
                return d.toLocaleDateString('en-GB') + ' ' + d.toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'});
            }},
            { data: 'id', name: 'id', orderable: false, searchable: false, render: function(data) {
                return '<a href="/transactions/' + data + '" class="btn-glass" style="padding:4px 10px; font-size:0.75rem;"><i class="ri-eye-line"></i></a>';
            }}
        ],
        order: [[7, 'desc']],
        pageLength: 50,
        language: {
            search: "_INPUT_",
            searchPlaceholder: "Search orders, mobile, UTR...",
            lengthMenu: "_MENU_ entries"
        }
    });

    $('#statusFilter, #gatewayFilter').on('change', function() {
        table.ajax.reload();
    });

    $('#resetFilters').on('click', function() {
        $('#statusFilter').val('');
        $('#gatewayFilter').val('');
        table.search('');
        table.ajax.reload();
    });
});
</script>
@endpush
