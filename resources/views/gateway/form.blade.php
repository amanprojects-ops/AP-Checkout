@extends('layouts.app')

@section('title', $gatewayName . ' Integration')

@section('content')
<div class="page-header d-flex justify-content-between align-items-center">
    <div>
        <h1 class="page-title">{{ $gatewayName }} Integration 🔌</h1>
        <p class="page-subtitle">Connect your {{ $gatewayName }} account to receive payments.</p>
    </div>
</div>

<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="card-glass text-center p-4">
            <div class="mb-4">
                @php
                    $icons = [
                        'phonepe' => 'ri-smartphone-line',
                        'bharatpe' => 'ri-bank-card-line',
                        'googlepay' => 'ri-google-line',
                        'paytm' => 'ri-secure-payment-line',
                        'hdfc' => 'ri-building-2-line',
                        'sbi' => 'ri-bank-line',
                        'mobikwik' => 'ri-wallet-3-line',
                        'freecharge' => 'ri-flashlight-line',
                    ];
                    $icon = $icons[$gatewayKey] ?? 'ri-plug-line';
                @endphp
                <div style="font-size: 4rem; color: #a5b4fc; background: rgba(99,102,241,0.1); width: 100px; height: 100px; margin: 0 auto; border-radius: 50%; display: flex; align-items: center; justify-content: center; border: 1px solid rgba(99,102,241,0.2);">
                    <i class="{{ $icon }}"></i>
                </div>
            </div>

            @if($isConnected)
                <div class="alert-glass success mb-4">
                    <i class="ri-checkbox-circle-fill" style="font-size: 1.2rem; margin-right: 8px;"></i> 
                    Your {{ $gatewayName }} account is connected and active.
                </div>
                
                <div class="mb-4 text-start">
                    <label class="text-muted small text-uppercase">Instance ID</label>
                    <div class="input-group mt-1">
                        @php
                            $instanceKey = $gatewayKey === 'phonepe' ? 'instance_id' : $gatewayKey . '_instance_id';
                        @endphp
                        <input type="text" class="form-control" value="{{ $user->$instanceKey ?? 'N/A' }}" readonly style="background:rgba(0,0,0,0.2); color:white; border-color:var(--border);">
                    </div>
                </div>

                <form action="{{ route('gateway.'.$gatewayKey.'.otp') }}" method="POST">
                    @csrf
                    <input type="hidden" name="mobile" value="{{ $user->mobile }}">
                    <button type="submit" class="btn-glass w-100">
                        <i class="ri-refresh-line"></i> Reconnect / Update Account
                    </button>
                </form>

            @else
                @if(session('otp_sent'))
                    <div class="alert-glass info mb-4">
                        <i class="ri-information-fill"></i> OTP sent to {{ session('mobile') }}. Please enter it below.
                    </div>
                    <form action="{{ route('gateway.'.$gatewayKey.'.verify') }}" method="POST">
                        @csrf
                        <input type="hidden" name="mobile" value="{{ session('mobile') }}">
                        <div class="form-group mb-4 text-start">
                            <label class="form-label text-muted small text-uppercase">Enter OTP</label>
                            <input type="tel" name="otp" class="form-control text-center" required autofocus
                                style="font-size: 1.5rem; letter-spacing: 10px; font-weight: 700; background:rgba(255,255,255,0.05); color:white; border-color:var(--border);"
                                maxlength="6">
                        </div>
                        <button type="submit" class="btn-primary-g w-100 py-2" style="font-size: 1.1rem;">
                            <i class="ri-shield-check-line"></i> Verify & Connect
                        </button>
                    </form>
                @else
                    <p class="text-muted mb-4">
                        We will send an OTP to your registered mobile number (<strong>{{ $user->mobile }}</strong>) to securely link your {{ $gatewayName }} account.
                    </p>
                    <form action="{{ route('gateway.'.$gatewayKey.'.otp') }}" method="POST">
                        @csrf
                        <input type="hidden" name="mobile" value="{{ $user->mobile }}">
                        <button type="submit" class="btn-primary-g w-100 py-2" style="font-size: 1.1rem;">
                            <i class="ri-send-plane-fill"></i> Send OTP to Connect
                        </button>
                    </form>
                @endif
            @endif
        </div>
    </div>
</div>
@endsection
