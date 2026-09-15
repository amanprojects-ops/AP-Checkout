@extends('layouts.app')

@section('title', 'Manage Users')

@section('content')
<div class="page-header d-flex justify-content-between align-items-center">
    <div>
        <h1 class="page-title">User Management 👥</h1>
        <p class="page-subtitle">View, edit, and manage all registered users and merchants.</p>
    </div>
    <a href="{{ route('admin.users.create') }}" class="btn-primary-g">
        <i class="ri-user-add-line"></i> Add New User
    </a>
</div>

<div class="card-glass mb-4">
    <div class="card-body-glass py-3">
        <div class="row g-3 align-items-center">
            <div class="col-md-3">
                <label class="form-label text-muted small text-uppercase">Role Filter</label>
                <select class="form-select" id="roleFilter" style="background:var(--bg-card); color:var(--text); border-color:var(--border);">
                    <option value="">All Roles</option>
                    <option value="Admin">Admin</option>
                    <option value="User">User</option>
                </select>
            </div>
            <div class="col-md-9 d-flex align-items-end justify-content-end">
                <button class="btn-glass" id="resetFilters">
                    <i class="ri-refresh-line"></i> Reset Filter
                </button>
            </div>
        </div>
    </div>
</div>

<div class="card-glass">
    <div class="card-header-glass">
        <i class="ri-group-line"></i> All Users
    </div>
    <div class="card-body-glass">
        <table class="table table-glass table-hover w-100" id="usersTable">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Mobile</th>
                    <th>Email</th>
                    <th>Company</th>
                    <th>Role</th>
                    <th>Status</th>
                    <th>Joined</th>
                    <th>Actions</th>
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
    const table = $('#usersTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: "{{ route('admin.users.index') }}",
            data: function (d) {
                d.role = $('#roleFilter').val();
            }
        },
        columns: [
            { data: 'name', name: 'name', render: function(data) {
                return '<span style="font-weight:600; color:white;">' + data + '</span>';
            }},
            { data: 'mobile', name: 'mobile' },
            { data: 'email', name: 'email' },
            { data: 'company', name: 'company' },
            { data: 'role', name: 'role', render: function(data) {
                const color = data === 'Admin' ? '#fbbf24' : '#a5b4fc';
                const bg = data === 'Admin' ? 'rgba(245,158,11,0.15)' : 'rgba(99,102,241,0.15)';
                return '<span style="background:'+bg+'; color:'+color+'; padding:3px 10px; border-radius:6px; font-size:0.75rem;">' + data + '</span>';
            }},
            { data: 'status', name: 'status', orderable: false, searchable: false },
            { data: 'created_at', name: 'created_at' },
            { data: 'action', name: 'action', orderable: false, searchable: false }
        ],
        order: [[6, 'desc']],
        pageLength: 25,
        language: {
            search: "_INPUT_",
            searchPlaceholder: "Search name, mobile, email...",
            lengthMenu: "_MENU_ entries"
        }
    });

    $('#roleFilter').on('change', function() {
        table.ajax.reload();
    });

    $('#resetFilters').on('click', function() {
        $('#roleFilter').val('');
        table.search('');
        table.ajax.reload();
    });

    // Delete User
    $('body').on('click', '.delete-user', function() {
        const id = $(this).data('id');
        Swal.fire({
            title: 'Are you sure?',
            text: "This user's data will be permanently deleted!",
            icon: 'warning',
            showCancelButton: true,
            background: '#12122e',
            color: '#fff',
            confirmButtonColor: '#ef4444',
            cancelButtonColor: 'rgba(255,255,255,0.1)',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: '/admin/users/' + id,
                    type: 'DELETE',
                    success: function(response) {
                        if(response.status) {
                            Swal.fire({
                                title: 'Deleted!', 
                                text: response.message, 
                                icon: 'success',
                                background: '#12122e', color: '#fff'
                            });
                            table.ajax.reload();
                        } else {
                            Swal.fire({
                                title: 'Error!', 
                                text: response.message, 
                                icon: 'error',
                                background: '#12122e', color: '#fff'
                            });
                        }
                    },
                    error: function(xhr) {
                        let msg = xhr.responseJSON?.message || 'Something went wrong';
                        Swal.fire({
                            title: 'Error!', 
                            text: msg, 
                            icon: 'error',
                            background: '#12122e', color: '#fff'
                        });
                    }
                });
            }
        });
    });
});
</script>
@endpush
