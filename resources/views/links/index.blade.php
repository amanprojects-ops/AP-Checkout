@extends('layouts.app')

@section('title', 'Payment Links')

@section('content')
<div class="page-header d-flex justify-content-between align-items-center">
    <div>
        <h1 class="page-title">Payment Links 🔗</h1>
        <p class="page-subtitle">Share secure payment links with your customers.</p>
    </div>
</div>

<div class="row">
    <div class="col-lg-6">
        <div class="card-glass h-100">
            <div class="card-header-glass">
                <i class="ri-link-m"></i> Your Universal Payment Link
            </div>
            <div class="card-body-glass text-center py-5">
                <div class="mb-4">
                    <div style="background:white; padding:16px; border-radius:16px; display:inline-block; border:4px solid var(--primary-light);">
                        {!! QrCode::size(200)->generate(route('payment.show', ['token' => auth()->user()->user_token])) !!}
                    </div>
                </div>
                
                <h5 class="text-white mb-3">Scan to Pay</h5>
                
                <div class="input-group mb-3" style="max-width:400px; margin:0 auto;">
                    <input type="text" class="form-control text-center" id="paymentLink" value="{{ route('payment.show', ['token' => auth()->user()->user_token]) }}" readonly style="background:rgba(0,0,0,0.2); color:white; border-color:var(--border);">
                    <button class="btn btn-primary-g" type="button" onclick="copyLink()">
                        <i class="ri-clipboard-line"></i> Copy
                    </button>
                </div>
                
                <p class="text-muted small">Share this universal link with your customers. They can enter the amount and pay using any supported gateway.</p>
            </div>
        </div>
    </div>
    
    <div class="col-lg-6">
        <div class="card-glass h-100">
            <div class="card-header-glass">
                <i class="ri-shield-check-line"></i> Link Settings
            </div>
            <div class="card-body-glass">
                <div class="d-flex align-items-center mb-4 p-3" style="background:rgba(255,255,255,0.05); border-radius:12px;">
                    <div style="font-size:2rem; color:#34d399; margin-right:16px;"><i class="ri-secure-payment-line"></i></div>
                    <div>
                        <h6 class="text-white mb-1">Dynamic Routing Enabled</h6>
                        <p class="text-muted small mb-0">The payment link automatically shows payment methods you have connected and activated.</p>
                    </div>
                </div>
                
                <div class="d-flex align-items-center mb-4 p-3" style="background:rgba(255,255,255,0.05); border-radius:12px;">
                    <div style="font-size:2rem; color:#818cf8; margin-right:16px;"><i class="ri-smartphone-line"></i></div>
                    <div>
                        <h6 class="text-white mb-1">Mobile Optimized</h6>
                        <p class="text-muted small mb-0">The checkout page is fully responsive and optimized for a seamless mobile experience.</p>
                    </div>
                </div>
                
                <a href="{{ route('payment.show', ['token' => auth()->user()->user_token]) }}" target="_blank" class="btn-glass w-100 text-center mt-3">
                    <i class="ri-external-link-line"></i> Preview Checkout Page
                </a>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function copyLink() {
    const input = document.getElementById('paymentLink');
    input.select();
    document.execCommand('copy');
    
    Swal.fire({
        toast: true,
        position: 'top-end',
        showConfirmButton: false,
        timer: 3000,
        icon: 'success',
        title: 'Payment link copied!',
        background: '#12122e',
        color: '#fff'
    });
}
</script>
@endpush
