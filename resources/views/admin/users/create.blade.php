@extends('layouts.app')

@section('title', 'Add New User')

@section('content')
<div class="page-header d-flex justify-content-between align-items-center">
    <div>
        <h1 class="page-title">Add New User 👤</h1>
        <p class="page-subtitle">Create a new user or merchant account.</p>
    </div>
    <a href="{{ route('admin.users.index') }}" class="btn-glass">
        <i class="ri-arrow-left-line"></i> Back to Users
    </a>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card-glass">
            <div class="card-header-glass">
                <i class="ri-user-add-line"></i> User Details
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

                <form method="POST" action="{{ route('admin.users.store') }}">
                    @csrf
                    
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label text-muted small text-uppercase">Full Name *</label>
                            <input type="text" name="name" class="form-control" value="{{ old('name') }}" required 
                                style="background:rgba(255,255,255,0.05); color:white; border-color:var(--border);">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted small text-uppercase">Mobile Number *</label>
                            <input type="tel" name="mobile" class="form-control" value="{{ old('mobile') }}" required maxlength="10"
                                oninput="this.value=this.value.replace(/[^0-9]/g,'').slice(0,10)"
                                style="background:rgba(255,255,255,0.05); color:white; border-color:var(--border);">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted small text-uppercase">Email Address *</label>
                            <input type="email" name="email" class="form-control" value="{{ old('email') }}" required
                                style="background:rgba(255,255,255,0.05); color:white; border-color:var(--border);">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted small text-uppercase">Company / Business Name *</label>
                            <input type="text" name="company" class="form-control" value="{{ old('company') }}" required
                                style="background:rgba(255,255,255,0.05); color:white; border-color:var(--border);">
                        </div>
                        
                        <div class="col-12 mt-4 mb-2">
                            <h6 class="text-white" style="font-weight:600; font-size:0.9rem;">Account Settings</h6>
                            <hr style="border-color:var(--border); margin-top:8px;">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label text-muted small text-uppercase">Role *</label>
                            <select name="role" class="form-select" required style="background:rgba(255,255,255,0.05); color:white; border-color:var(--border);">
                                <option value="User" {{ old('role') == 'User' ? 'selected' : '' }}>User</option>
                                <option value="Admin" {{ old('role') == 'Admin' ? 'selected' : '' }}>Admin</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label text-muted small text-uppercase">Status *</label>
                            <select name="status" class="form-select" required style="background:rgba(255,255,255,0.05); color:white; border-color:var(--border);">
                                <option value="Active" {{ old('status') == 'Active' ? 'selected' : '' }}>Active</option>
                                <option value="Banned" {{ old('status') == 'Banned' ? 'selected' : '' }}>Banned</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label text-muted small text-uppercase">Password *</label>
                            <input type="password" name="password" class="form-control" required minlength="8"
                                placeholder="Min 8 characters"
                                style="background:rgba(255,255,255,0.05); color:white; border-color:var(--border);">
                        </div>
                        
                        <div class="col-12 mt-4">
                            <button type="submit" class="btn-primary-g px-4">
                                <i class="ri-save-line"></i> Create User
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4">
        <div class="card-glass">
            <div class="card-header-glass">
                <i class="ri-information-line"></i> Security Notes
            </div>
            <div class="card-body-glass text-muted" style="font-size:0.85rem; line-height:1.6;">
                <p>New users will automatically have unique API keys and Instance IDs generated for all payment gateways upon creation.</p>
                <p>Ensure the mobile number is correct as it acts as the primary login identifier along with OTP.</p>
                <p class="mb-0 text-warning"><i class="ri-alert-line"></i> Admin role has full access to the platform.</p>
            </div>
        </div>
    </div>
</div>
@endsection
