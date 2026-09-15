@extends('layouts.auth')

@section('title', 'Register')

@section('content')
<div class="auth-wrapper" style="max-width:1200px;">
    <!-- Left Panel -->
    <div class="auth-left">
        <div style="font-size:4rem;">🚀</div>
        <h2>Join {{ $siteSettings->brand_name ?? 'UPI Gateway' }}</h2>
        <p>Start accepting UPI payments from all major payment apps. Setup in minutes, no technical knowledge required.</p>

        <div style="margin-top:40px; text-align:left; width:100%;">
            <div style="display:flex; align-items:center; gap:12px; margin-bottom:16px; color:rgba(255,255,255,0.8);">
                <span style="background:rgba(99,102,241,0.3); border-radius:50%; width:36px; height:36px; display:flex; align-items:center; justify-content:center;">✓</span>
                <span>9 payment gateways supported</span>
            </div>
            <div style="display:flex; align-items:center; gap:12px; margin-bottom:16px; color:rgba(255,255,255,0.8);">
                <span style="background:rgba(99,102,241,0.3); border-radius:50%; width:36px; height:36px; display:flex; align-items:center; justify-content:center;">✓</span>
                <span>Instant UPI & Bank payouts</span>
            </div>
            <div style="display:flex; align-items:center; gap:12px; margin-bottom:16px; color:rgba(255,255,255,0.8);">
                <span style="background:rgba(99,102,241,0.3); border-radius:50%; width:36px; height:36px; display:flex; align-items:center; justify-content:center;">✓</span>
                <span>Real-time transaction reports</span>
            </div>
            <div style="display:flex; align-items:center; gap:12px; color:rgba(255,255,255,0.8);">
                <span style="background:rgba(99,102,241,0.3); border-radius:50%; width:36px; height:36px; display:flex; align-items:center; justify-content:center;">✓</span>
                <span>Developer-friendly REST API</span>
            </div>
        </div>
    </div>

    <!-- Right Panel — Registration Form -->
    <div class="auth-right" style="width:500px; max-height:90vh; overflow-y:auto; scrollbar-width:thin;">
        <div class="auth-logo">
            <img src="{{ $siteSettings->logo_url ?? '/favicon.ico' }}" alt="{{ $siteSettings->brand_name ?? 'Logo' }}" onerror="this.style.display='none'">
        </div>

        <h1 class="auth-title">Create Account 🚀</h1>
        <p class="auth-subtitle">Fill in the details to get started</p>

        {{-- Flash Messages --}}
        @if(session('error'))
            <div class="alert-error"><i class="ri-error-warning-line"></i> {{ session('error') }}</div>
        @endif
        @if($errors->any())
            <div class="alert-error">
                <i class="ri-error-warning-line"></i>
                <ul style="margin:0; padding-left:16px;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('register.post') }}" id="registerForm">
            @csrf

            <div class="form-group">
                <label class="form-label">Full Name *</label>
                <input type="text" class="form-control" name="name" placeholder="Enter your full name" value="{{ old('name') }}" required>
            </div>

            <div class="form-group">
                <label class="form-label">Mobile Number *</label>
                <input type="tel" class="form-control" name="mobile" placeholder="10-digit mobile number"
                    value="{{ old('mobile') }}" maxlength="10"
                    oninput="this.value=this.value.replace(/[^0-9]/g,'').slice(0,10)" required>
            </div>

            <div class="form-group">
                <label class="form-label">Email Address *</label>
                <input type="email" class="form-control" name="email" placeholder="your@email.com" value="{{ old('email') }}" required>
            </div>

            <div class="form-group">
                <label class="form-label">Company Name *</label>
                <input type="text" class="form-control" name="company" placeholder="Your company/business name" value="{{ old('company') }}" required>
            </div>

            <div style="display:grid; grid-template-columns:1fr 1fr; gap:12px;">
                <div class="form-group">
                    <label class="form-label">Aadhaar Number *</label>
                    <input type="tel" class="form-control" name="aadhaar" placeholder="12-digit Aadhaar"
                        oninput="this.value=this.value.replace(/[^0-9]/g,'').slice(0,12)"
                        value="{{ old('aadhaar') }}" required>
                </div>
                <div class="form-group">
                    <label class="form-label">PAN Number *</label>
                    <input type="text" class="form-control" name="pan" placeholder="ABCDE1234F"
                        style="text-transform:uppercase;"
                        maxlength="10" value="{{ old('pan') }}" required>
                </div>
            </div>

            <div style="display:grid; grid-template-columns:1fr 1fr; gap:12px;">
                <div class="form-group">
                    <label class="form-label">Location *</label>
                    <input type="text" class="form-control" name="location" placeholder="City, State" value="{{ old('location') }}" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Pincode *</label>
                    <input type="tel" class="form-control" name="pin" placeholder="6-digit pincode"
                        oninput="this.value=this.value.replace(/[^0-9]/g,'').slice(0,6)"
                        value="{{ old('pin') }}" required>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Password *</label>
                <div class="input-group">
                    <input type="password" class="form-control" id="regPassword" name="password"
                        placeholder="Min 8 characters with letters & numbers" required>
                    <span class="input-group-text" onclick="toggleRegPassword()">
                        <i class="ri-eye-off-line" id="regEyeIcon"></i>
                    </span>
                </div>
            </div>

            <div class="form-group" style="margin-bottom:20px;">
                <label class="form-check" style="display:flex; align-items:flex-start; gap:8px;">
                    <input class="form-check-input" type="checkbox" name="terms" id="terms" style="margin-top:2px;" required>
                    <span class="form-check-label">
                        I agree to the <a href="#" class="auth-link">Privacy Policy</a> &amp; <a href="#" class="auth-link">Terms of Service</a>
                    </span>
                </label>
            </div>

            <button type="submit" class="btn-primary-gradient" id="registerBtn">
                <i class="ri-user-add-line"></i> Create Account
            </button>
        </form>

        <div class="auth-divider" style="margin:20px 0 16px;">already have account?</div>
        <p style="text-align:center; color:rgba(255,255,255,0.6); font-size:0.85rem;">
            <a href="{{ route('login') }}" class="auth-link">Sign in instead</a>
        </p>
    </div>
</div>
@endsection

@push('scripts')
<script>
function toggleRegPassword() {
    const pwd = document.getElementById('regPassword');
    const icon = document.getElementById('regEyeIcon');
    if (pwd.type === 'password') {
        pwd.type = 'text';
        icon.className = 'ri-eye-line';
    } else {
        pwd.type = 'password';
        icon.className = 'ri-eye-off-line';
    }
}

document.getElementById('registerForm').addEventListener('submit', function() {
    const btn = document.getElementById('registerBtn');
    btn.innerHTML = '<i class="ri-loader-4-line"></i> Creating Account...';
    btn.disabled = true;
});
</script>
@endpush
