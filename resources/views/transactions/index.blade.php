@extends('layouts.app')

@section('title', 'Transactions')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Transactions 💸</h1>
        <p class="page-subtitle">View and manage your payment orders.</p>
    </div>
</div>

<div class="card-glass">
    <div class="card-header-glass">
        <i class="ri-list-check"></i> Transaction History
    </div>
    <div class="card-body-glass">
        <table class="table table-glass table-hover w-100" id="transactionsTable">
            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>Customer Mobile</th>
                    <th>Amount</th>
                    <th>Method</th>
                    <th>Status</th>
                    <th>Gateway Txn / UTR</th>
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
    $('#transactionsTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: "{{ route('transactions.data') }}",
        columns: [
            { data: 'order_id', name: 'order_id', render: function(data) {
                return '<code style="color:#a5b4fc; font-size:0.8rem;">' + data + '</code>';
            }},
            { data: 'customer_mobile', name: 'customer_mobile' },
            { data: 'amount_fmt', name: 'amount', orderable: true, searchable: false, render: function(data) {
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
        order: [[6, 'desc']],
        pageLength: 25,
        language: {
            search: "_INPUT_",
            searchPlaceholder: "Search orders...",
            lengthMenu: "_MENU_ entries"
        }
    });
});
</script>
@endpush
