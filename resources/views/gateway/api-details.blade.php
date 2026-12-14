@extends('layouts.app')

@section('title', 'API Details')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">API Details 💻</h1>
        <p class="page-subtitle">Developer documentation and API keys for integrating UPI Gateway.</p>
    </div>
    <a href="{{ route('public.docs') }}" target="_blank" class="btn-primary-g">
        <i class="ri-book-open-line"></i> Public API Docs &amp; Code Examples
    </a>
</div>

<div class="row g-4">
    <div class="col-lg-4">
        <div class="card-glass h-100">
            <div class="card-header-glass">
                <i class="ri-key-2-line"></i> Authentication Keys
            </div>
            <div class="card-body-glass">
                <div class="mb-4">
                    <label class="text-muted small text-uppercase">User Token (Authorization)</label>
                    <div class="input-group mt-1">
                        <input type="password" class="form-control" id="apiToken" value="{{ $user->user_token }}" readonly style="background:rgba(0,0,0,0.2); color:white; border-color:var(--border);">
                        <button class="btn btn-outline-secondary" type="button" onclick="toggleApiToken()" style="border-color:var(--border); color:white;"><i class="ri-eye-line" id="apiTokenEye"></i></button>
                        <button class="btn btn-outline-secondary" type="button" onclick="copyApiToken()" style="border-color:var(--border); color:white;"><i class="ri-clipboard-line"></i></button>
                    </div>
                </div>

                <div class="alert-glass warning mb-0" style="background:rgba(245,158,11,0.1); border-color:rgba(245,158,11,0.2); color:#fbbf24;">
                    <i class="ri-alert-line"></i> Never share your User Token. It gives full access to your account's payment routing.
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-lg-8">
        <div class="card-glass h-100">
            <div class="card-header-glass d-flex justify-content-between align-items-center">
                <span><i class="ri-code-line"></i> API Endpoints</span>
                <span class="badge badge-pill" style="background:rgba(99,102,241,0.2); color:#a5b4fc; border:1px solid rgba(99,102,241,0.3);">REST API v1</span>
            </div>
            <div class="card-body-glass">
                <div class="mb-4">
                    <h6 class="text-white mb-2" style="font-weight:600;">Create Order Endpoint</h6>
                    <div class="d-flex align-items-center" style="background:rgba(0,0,0,0.2); border:1px solid var(--border); border-radius:6px; overflow:hidden;">
                        <span style="background:rgba(16,185,129,0.2); color:#34d399; font-weight:700; padding:8px 12px; font-size:0.85rem;">POST</span>
                        <code style="padding:8px 12px; color:#e2e8f0; font-size:0.9rem; flex:1;">{{ url('/api/v1/payment/create-order') }}</code>
                    </div>
                </div>
                
                <div class="mb-4">
                    <h6 class="text-white mb-2" style="font-weight:600;">Check Order Status Endpoint</h6>
                    <div class="d-flex align-items-center" style="background:rgba(0,0,0,0.2); border:1px solid var(--border); border-radius:6px; overflow:hidden;">
                        <span style="background:rgba(16,185,129,0.2); color:#34d399; font-weight:700; padding:8px 12px; font-size:0.85rem;">POST</span>
                        <code style="padding:8px 12px; color:#e2e8f0; font-size:0.9rem; flex:1;">{{ url('/api/v1/payment/status') }}</code>
                    </div>
                </div>

                <div>
                    <h6 class="text-white mb-2" style="font-weight:600;">Callback/Webhook URL (For Gateway Settings)</h6>
                    <div class="d-flex align-items-center" style="background:rgba(0,0,0,0.2); border:1px solid var(--border); border-radius:6px; overflow:hidden;">
                        <span style="background:rgba(99,102,241,0.2); color:#818cf8; font-weight:700; padding:8px 12px; font-size:0.85rem;">POST</span>
                        <code style="padding:8px 12px; color:#e2e8f0; font-size:0.9rem; flex:1;">{{ url('/callback/{gateway_name}') }}</code>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function toggleApiToken() {
    const input = document.getElementById('apiToken');
    const icon = document.getElementById('apiTokenEye');
    if (input.type === 'password') {
        input.type = 'text';
        icon.className = 'ri-eye-off-line';
    } else {
        input.type = 'password';
        icon.className = 'ri-eye-line';
    }
}

function copyApiToken() {
    const input = document.getElementById('apiToken');
    const originalType = input.type;
    input.type = 'text';
    input.select();
    document.execCommand('copy');
    input.type = originalType;
    
    Swal.fire({
        toast: true,
        position: 'top-end',
        showConfirmButton: false,
        timer: 3000,
        icon: 'success',
        title: 'API Token copied to clipboard',
        background: '#12122e',
        color: '#fff'
    });
}
</script>
@endpush
