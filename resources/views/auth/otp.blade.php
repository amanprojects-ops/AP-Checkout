@extends('layouts.auth')

@section('title', 'Verify OTP')

@section('content')
<div class="auth-wrapper" style="max-width:500px;">
    <div class="auth-right" style="width:100%; border:1px solid rgba(255,255,255,0.1); border-radius:24px; text-align:center;">

        <div style="font-size:4rem; margin-bottom:20px;">🔐</div>
        <h1 class="auth-title">Verify OTP</h1>
        <p class="auth-subtitle">Enter the 6-digit OTP sent to your registered mobile/email</p>

        @if(session('error'))
            <div class="alert-error"><i class="ri-error-warning-line"></i> {{ session('error') }}</div>
        @endif
        @if(session('info'))
            <div class="alert-info"><i class="ri-information-line"></i> {{ session('info') }}</div>
        @endif

        <form method="POST" action="{{ route('otp.verify') }}" id="otpForm">
            @csrf
            <div class="form-group">
                <label class="form-label" style="text-align:left; display:block;">OTP Code *</label>
                <input
                    type="tel"
                    class="form-control"
                    name="otp"
                    id="otp"
                    placeholder="Enter 6-digit OTP"
                    maxlength="6"
                    oninput="this.value=this.value.replace(/[^0-9]/g,'').slice(0,6)"
                    autofocus
                    required
                    style="text-align:center; font-size:1.5rem; letter-spacing:8px; font-weight:700;"
                >
                @error('otp')
                    <p class="field-error"><i class="ri-error-warning-line"></i> {{ $message }}</p>
                @enderror
            </div>

            <button type="submit" class="btn-primary-gradient">
                <i class="ri-shield-check-line"></i> Verify OTP
            </button>
        </form>

        <div style="margin-top:20px;">
            <a href="{{ route('login') }}" class="auth-link" style="font-size:0.85rem;">
                <i class="ri-arrow-left-line"></i> Back to Login
            </a>
        </div>

        <p style="color:rgba(255,255,255,0.4); font-size:0.78rem; margin-top:20px;">
            OTP is valid for 5 minutes only
        </p>
    </div>
</div>
@endsection

@push('scripts')
<script>
// Auto-submit when 6 digits entered
document.getElementById('otp').addEventListener('input', function() {
    if (this.value.length === 6) {
        document.getElementById('otpForm').submit();
    }
});
</script>
@endpush
