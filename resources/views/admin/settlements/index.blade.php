@extends('layouts.app')

@section('title', 'Manage Settlements')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Manage Settlements 🏦</h1>
        <p class="page-subtitle">Process pending withdrawal requests from merchants.</p>
    </div>
</div>

<div class="card-glass">
    <div class="card-header-glass">
        <i class="ri-history-line"></i> All Settlements
    </div>
    <div class="card-body-glass p-0">
        <div class="table-responsive">
            <table class="table table-glass mb-0" id="adminSettlementsTable">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Date</th>
                        <th>Merchant</th>
                        <th>Amount</th>
                        <th>Status</th>
                        <th>UTR Number</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($settlements as $st)
                        <tr>
                            <td>#{{ $st->id }}</td>
                            <td>{{ $st->created_at->format('d M Y, h:i A') }}</td>
                            <td>
                                <div><strong>{{ $st->user->name ?? 'Unknown' }}</strong></div>
                                <div class="text-muted small">{{ $st->user->mobile ?? '' }}</div>
                            </td>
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
                            <td>
                                @if($st->status === 0)
                                    <button type="button" class="btn btn-sm btn-glass" data-bs-toggle="modal" data-bs-target="#updateModal{{ $st->id }}">
                                        Process
                                    </button>
                                    
                                    <!-- Modal for Processing -->
                                    <div class="modal fade" id="updateModal{{ $st->id }}" tabindex="-1" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <div class="modal-content" style="background: var(--bg-sidebar); border: 1px solid var(--border);">
                                                <div class="modal-header border-bottom-0">
                                                    <h5 class="modal-title">Process Settlement #{{ $st->id }}</h5>
                                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <form action="{{ route('admin.settlements.update', $st->id) }}" method="POST">
                                                    @csrf
                                                    @method('PUT')
                                                    <div class="modal-body">
                                                        <div class="mb-3 text-center">
                                                            <div class="text-muted small text-uppercase">Requested Amount</div>
                                                            <div style="font-size: 2rem; font-weight: 800; color: white;">₹{{ number_format($st->amount, 2) }}</div>
                                                        </div>
                                                        
                                                        <div class="mb-3">
                                                            <label class="form-label text-muted small text-uppercase">Action</label>
                                                            <select name="status" class="form-select" required style="background:var(--bg-card); color:var(--text); border-color:var(--border);">
                                                                <option value="1">Approve & Mark Success</option>
                                                                <option value="2">Reject & Refund Wallet</option>
                                                            </select>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label class="form-label text-muted small text-uppercase">UTR Number (Optional)</label>
                                                            <input type="text" name="utr_no" class="form-control" placeholder="Enter bank UTR" style="background:var(--bg-card); color:var(--text); border-color:var(--border);">
                                                        </div>
                                                        <div class="mb-3">
                                                            <label class="form-label text-muted small text-uppercase">Remarks / Note</label>
                                                            <input type="text" name="remark" class="form-control" placeholder="e.g. Processed via IMPS" style="background:var(--bg-card); color:var(--text); border-color:var(--border);">
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer border-top-0">
                                                        <button type="button" class="btn btn-glass" data-bs-dismiss="modal">Cancel</button>
                                                        <button type="submit" class="btn-primary-g">Submit Process</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                @else
                                    <span class="text-muted small">Processed</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">No settlements found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        $('#adminSettlementsTable').DataTable({
            order: [[0, 'desc']],
            pageLength: 25,
            dom: '<"row"<"col-md-6"l><"col-md-6"f>>rt<"row"<"col-md-6"i><"col-md-6"p>>',
        });
    });
</script>
@endpush
