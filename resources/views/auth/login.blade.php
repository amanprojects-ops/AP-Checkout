@extends('layouts.auth')

@section('title', 'Login')

@section('content')
<div class="auth-wrapper">
    <!-- Left Panel -->
    <div class="auth-left">
        <div>
            <svg width="80" height="80" viewBox="0 0 80 80" fill="none" xmlns="http://www.w3.org/2000/svg">
                <rect width="80" height="80" rx="20" fill="url(#grad1)"/>
                <path d="M20 40h40M40 20v40M25 25l30 30M55 25L25 55" stroke="white" stroke-width="3" stroke-linecap="round"/>
                <defs>
                    <linearGradient id="grad1" x1="0" y1="0" x2="80" y2="80" gradientUnits="userSpaceOnUse">
                        <stop stop-color="#6366f1"/>
                        <stop offset="1" stop-color="#8b5cf6"/>
                    </linearGradient>
                </defs>
            </svg>
        </div>
        <h2>Welcome to<br>{{ $siteSettings->brand_name ?? 'UPI Gateway' }}</h2>
        <p>India's most reliable multi-gateway UPI payment solution. Accept payments from all major apps instantly.</p>

        <div class="gateway-icons">
            <span class="gateway-icon">📱 PhonePe</span>
            <span class="gateway-icon">💙 BharatPe</span>
            <span class="gateway-icon">🟢 Google Pay</span>
            <span class="gateway-icon">🔵 Paytm</span>
            <span class="gateway-icon">🏦 HDFC</span>
            <span class="gateway-icon">🏛️ SBI</span>
            <span class="gateway-icon">💜 Mobikwik</span>
            <span class="gateway-icon">⚡ Freecharge</span>
        </div>
    </div>

    <!-- Right Panel — Login Form -->
    <div class="auth-right">
        <div class="auth-logo">
            <img src="{{ $siteSettings->logo_url ?? '/favicon.ico' }}" alt="{{ $siteSettings->brand_name ?? 'Logo' }}" onerror="this.style.display='none'">
        </div>

        <h1 class="auth-title">Welcome Back! 👋</h1>
        <p class="auth-subtitle">Sign in to your {{ $siteSettings->brand_name ?? 'UPI Gateway' }} account</p>

        {{-- Flash Messages --}}
        @if(session('error'))
            <div class="alert-error">
                <i class="ri-error-warning-line"></i> {{ session('error') }}
            </div>
        @endif
        @if(session('success'))
            <div class="alert-success">
                <i class="ri-checkbox-circle-line"></i> {{ session('success') }}
            </div>
        @endif
        @if(session('info'))
            <div class="alert-info">
                <i class="ri-information-line"></i> {{ session('info') }}
            </div>
        @endif

        <form method="POST" action="{{ route('login.post') }}" id="loginForm">
            @csrf

            <div class="form-group">
                <label class="form-label" for="mobile">
                    <i class="ri-smartphone-line"></i> Mobile Number
                </label>
                <input
                    type="text"
                    class="form-control"
                    id="mobile"
                    name="mobile"
                    placeholder="Enter your mobile number"
                    value="{{ old('mobile') }}"
                    required
                    autofocus
                >
                @error('mobile')
                    <p class="field-error"><i class="ri-error-warning-line"></i> {{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label class="form-label" for="password">
                    <i class="ri-lock-password-line"></i> Password
                </label>
                <div class="input-group">
                    <input
                        type="password"
                        class="form-control"
                        id="password"
                        name="password"
                        placeholder="Enter your password"
                        required
                    >
                    <span class="input-group-text" onclick="togglePassword()">
                        <i class="ri-eye-off-line" id="eyeIcon"></i>
                    </span>
                </div>
                @error('password')
                    <p class="field-error"><i class="ri-error-warning-line"></i> {{ $message }}</p>
                @enderror
            </div>

            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
                <label class="form-check" style="display:flex; align-items:center; gap:8px;">
                    <input class="form-check-input" type="checkbox" name="remember" id="remember">
                    <span class="form-check-label">Remember me</span>
                </label>
                <a href="{{ route('forgot.form') }}" class="auth-link" style="font-size:0.85rem;">Forgot Password?</a>
            </div>

            <button type="submit" class="btn-primary-gradient" id="loginBtn">
                <i class="ri-login-box-line"></i> Sign In
            </button>
        </form>

        <div class="auth-divider">or</div>

        <p style="text-align:center; color:rgba(255,255,255,0.6); font-size:0.85rem;">
            Don't have an account?
            <a href="{{ route('register') }}" class="auth-link">Create Account</a>
        </p>
    </div>
</div>
@endsection

@push('scripts')
<script>
function togglePassword() {
    const pwd = document.getElementById('password');
    const icon = document.getElementById('eyeIcon');
    if (pwd.type === 'password') {
        pwd.type = 'text';
        icon.className = 'ri-eye-line';
    } else {
        pwd.type = 'password';
        icon.className = 'ri-eye-off-line';
    }
}

// Show loading on submit
document.getElementById('loginForm').addEventListener('submit', function() {
    const btn = document.getElementById('loginBtn');
    btn.innerHTML = '<i class="ri-loader-4-line"></i> Signing in...';
    btn.disabled = true;
});
</script>
@endpush
