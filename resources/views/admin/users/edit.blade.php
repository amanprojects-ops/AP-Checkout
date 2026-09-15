@extends('layouts.app')

@section('title', 'Edit User')

@section('content')
<div class="page-header d-flex justify-content-between align-items-center">
    <div>
        <h1 class="page-title">Edit User: {{ $editUser->name }} ✏️</h1>
        <p class="page-subtitle">Update account details, roles, and API settings.</p>
    </div>
    <a href="{{ route('admin.users.index') }}" class="btn-glass">
        <i class="ri-arrow-left-line"></i> Back to Users
    </a>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card-glass mb-4">
            <div class="card-header-glass">
                <i class="ri-user-settings-line"></i> User Details
            </div>
            <div class="card-body-glass">
                @if($errors->any())
                    <div class="alert-glass error">
                        <ul class="mb-0 ps-3">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('admin.users.update', $editUser->id) }}">
                    @csrf
                    @method('PUT')
                    
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label text-muted small text-uppercase">Full Name *</label>
                            <input type="text" name="name" class="form-control" value="{{ old('name', $editUser->name) }}" required 
                                style="background:rgba(255,255,255,0.05); color:white; border-color:var(--border);">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted small text-uppercase">Mobile Number *</label>
                            <input type="tel" name="mobile" class="form-control" value="{{ old('mobile', $editUser->mobile) }}" required maxlength="10"
                                oninput="this.value=this.value.replace(/[^0-9]/g,'').slice(0,10)"
                                style="background:rgba(255,255,255,0.05); color:white; border-color:var(--border);">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted small text-uppercase">Email Address *</label>
                            <input type="email" name="email" class="form-control" value="{{ old('email', $editUser->email) }}" required
                                style="background:rgba(255,255,255,0.05); color:white; border-color:var(--border);">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted small text-uppercase">Company / Business Name *</label>
                            <input type="text" name="company" class="form-control" value="{{ old('company', $editUser->company) }}" required
                                style="background:rgba(255,255,255,0.05); color:white; border-color:var(--border);">
                        </div>
                        
                        <div class="col-12 mt-4 mb-2">
                            <h6 class="text-white" style="font-weight:600; font-size:0.9rem;">Account Settings</h6>
                            <hr style="border-color:var(--border); margin-top:8px;">
                        </div>

                        <div class="col-md-3">
                            <label class="form-label text-muted small text-uppercase">Role *</label>
                            <select name="role" class="form-select" required style="background:rgba(255,255,255,0.05); color:white; border-color:var(--border);">
                                <option value="User" {{ old('role', $editUser->role) == 'User' ? 'selected' : '' }}>User</option>
                                <option value="Admin" {{ old('role', $editUser->role) == 'Admin' ? 'selected' : '' }}>Admin</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label text-muted small text-uppercase">Status *</label>
                            <select name="status" class="form-select" required style="background:rgba(255,255,255,0.05); color:white; border-color:var(--border);">
                                <option value="Active" {{ old('status', $editUser->status) == 'Active' ? 'selected' : '' }}>Active</option>
                                <option value="Banned" {{ old('status', $editUser->status) == 'Banned' ? 'selected' : '' }}>Banned</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label text-muted small text-uppercase">API Mode *</label>
                            <select name="user_mode" class="form-select" required style="background:rgba(255,255,255,0.05); color:white; border-color:var(--border);">
                                <option value="Live" {{ old('user_mode', $editUser->user_mode) == 'Live' ? 'selected' : '' }}>Live (Production)</option>
                                <option value="Test" {{ old('user_mode', $editUser->user_mode) == 'Test' ? 'selected' : '' }}>Test (Sandbox)</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label text-muted small text-uppercase">New Password</label>
                            <input type="password" name="password" class="form-control" minlength="8"
                                placeholder="Leave blank to keep"
                                style="background:rgba(255,255,255,0.05); color:white; border-color:var(--border);">
                        </div>
                        
                        <div class="col-12 mt-4">
                            <button type="submit" class="btn-primary-g px-4">
                                <i class="ri-save-line"></i> Update User
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4">
        <div class="card-glass mb-4">
            <div class="card-header-glass">
                <i class="ri-key-2-line"></i> API Credentials
            </div>
            <div class="card-body-glass">
                <div class="mb-3">
                    <label class="text-muted small text-uppercase">User Token (Auth)</label>
                    <div class="input-group mt-1">
                        <input type="text" class="form-control" value="{{ $editUser->user_token }}" readonly style="background:rgba(0,0,0,0.2); color:white; border-color:var(--border); font-size:0.85rem;">
                        <button class="btn btn-outline-secondary" type="button" onclick="navigator.clipboard.writeText('{{ $editUser->user_token }}')" style="border-color:var(--border); color:white;"><i class="ri-clipboard-line"></i></button>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="card-glass">
            <div class="card-header-glass">
                <i class="ri-store-line"></i> Gateway Instance IDs
            </div>
            <div class="card-body-glass">
                <div class="table-responsive">
                    <table class="table table-glass table-sm w-100" style="font-size:0.8rem;">
                        <tbody>
                            <tr>
                                <td class="text-muted">PhonePe</td>
                                <td><code>{{ $editUser->instance_id ?? 'N/A' }}</code></td>
                            </tr>
                            <tr>
                                <td class="text-muted">BharatPe</td>
                                <td><code>{{ $editUser->bharatpe_instance_id ?? 'N/A' }}</code></td>
                            </tr>
                            <tr>
                                <td class="text-muted">Google Pay</td>
                                <td><code>{{ $editUser->googlepay_instance_id ?? 'N/A' }}</code></td>
                            </tr>
                            <tr>
                                <td class="text-muted">Paytm</td>
                                <td><code>{{ $editUser->paytm_instance_id ?? 'N/A' }}</code></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
