@extends('layouts.auth')

@section('title', 'Forgot Password')

@section('content')
<div class="auth-wrapper" style="max-width:480px;">
    <div class="auth-right" style="width:100%; border:1px solid rgba(255,255,255,0.1); border-radius:24px;">

        <div class="auth-logo">
            <img src="{{ $siteSettings->logo_url ?? '/favicon.ico' }}" alt="Logo" onerror="this.style.display='none'">
        </div>

        <h1 class="auth-title">Forgot Password? 🔑</h1>
        <p class="auth-subtitle">Enter your mobile number to receive a password reset OTP</p>

        @if(session('error'))
            <div class="alert-error"><i class="ri-error-warning-line"></i> {{ session('error') }}</div>
        @endif
        @if(session('success'))
            <div class="alert-success"><i class="ri-checkbox-circle-line"></i> {{ session('success') }}</div>
        @endif
        @if(session('info'))
            <div class="alert-info"><i class="ri-information-line"></i> {{ session('info') }}</div>
        @endif

        {{-- Step 1: Send OTP --}}
        @if(!session('reset_mobile'))
        <form method="POST" action="{{ route('forgot.send') }}">
            @csrf
            <div class="form-group">
                <label class="form-label">Mobile Number *</label>
                <input type="tel" class="form-control" name="mobile" placeholder="Registered mobile number"
                    value="{{ old('mobile') }}" required autofocus>
                @error('mobile')
                    <p class="field-error">{{ $message }}</p>
                @enderror
            </div>
            <button type="submit" class="btn-primary-gradient">
                <i class="ri-send-plane-line"></i> Send OTP
            </button>
        </form>
        @else
        {{-- Step 2: OTP + New Password --}}
        <form method="POST" action="{{ route('forgot.reset') }}">
            @csrf
            <div class="form-group">
                <label class="form-label">OTP Code *</label>
                <input type="tel" class="form-control" name="otp" placeholder="6-digit OTP"
                    maxlength="6" oninput="this.value=this.value.replace(/[^0-9]/g,'').slice(0,6)"
                    style="letter-spacing:6px; font-size:1.2rem; font-weight:700;"
                    required autofocus>
                @error('otp')
                    <p class="field-error">{{ $message }}</p>
                @enderror
            </div>
            <div class="form-group">
                <label class="form-label">New Password *</label>
                <input type="password" class="form-control" name="password"
                    placeholder="Min 8 characters" required>
                @error('password')
                    <p class="field-error">{{ $message }}</p>
                @enderror
            </div>
            <div class="form-group">
                <label class="form-label">Confirm Password *</label>
                <input type="password" class="form-control" name="password_confirmation"
                    placeholder="Re-enter new password" required>
            </div>
            <button type="submit" class="btn-primary-gradient">
                <i class="ri-lock-password-line"></i> Reset Password
            </button>
        </form>
        @endif

        <div style="margin-top:20px; text-align:center;">
            <a href="{{ route('login') }}" class="auth-link" style="font-size:0.85rem;">
                <i class="ri-arrow-left-line"></i> Back to Login
            </a>
        </div>
    </div>
</div>
@endsection
