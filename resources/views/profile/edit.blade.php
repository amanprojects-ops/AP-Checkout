@extends('layouts.app')

@section('title', 'My Profile')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">My Profile 👤</h1>
        <p class="page-subtitle">Manage your account settings and API credentials.</p>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card-glass mb-4">
            <div class="card-header-glass">
                <i class="ri-user-settings-line"></i> Profile Details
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

                <form method="POST" action="{{ route('profile.update') }}">
                    @csrf
                    @method('PUT')
                    
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label text-muted small text-uppercase">Full Name *</label>
                            <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required 
                                style="background:rgba(255,255,255,0.05); color:white; border-color:var(--border);">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted small text-uppercase">Mobile Number *</label>
                            <input type="tel" name="mobile" class="form-control" value="{{ old('mobile', $user->mobile) }}" required maxlength="10"
                                oninput="this.value=this.value.replace(/[^0-9]/g,'').slice(0,10)"
                                style="background:rgba(255,255,255,0.05); color:white; border-color:var(--border);">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted small text-uppercase">Email Address *</label>
                            <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required
                                style="background:rgba(255,255,255,0.05); color:white; border-color:var(--border);">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted small text-uppercase">Company / Business Name *</label>
                            <input type="text" name="company" class="form-control" value="{{ old('company', $user->company) }}" required
                                style="background:rgba(255,255,255,0.05); color:white; border-color:var(--border);">
                        </div>
                        
                        <div class="col-12 mt-4 mb-2">
                            <h6 class="text-white" style="font-weight:600; font-size:0.9rem;">Change Password</h6>
                            <hr style="border-color:var(--border); margin-top:8px;">
                            <p class="text-muted" style="font-size:0.8rem;">Leave blank if you don't want to change your password.</p>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label text-muted small text-uppercase">New Password</label>
                            <input type="password" name="password" class="form-control" minlength="8"
                                placeholder="Min 8 characters"
                                style="background:rgba(255,255,255,0.05); color:white; border-color:var(--border);">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted small text-uppercase">Confirm New Password</label>
                            <input type="password" name="password_confirmation" class="form-control" minlength="8"
                                placeholder="Re-enter new password"
                                style="background:rgba(255,255,255,0.05); color:white; border-color:var(--border);">
                        </div>
                        
                        <div class="col-12 mt-4">
                            <button type="submit" class="btn-primary-g px-4">
                                <i class="ri-save-line"></i> Update Profile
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
                        <input type="password" class="form-control" id="userToken" value="{{ $user->user_token }}" readonly style="background:rgba(0,0,0,0.2); color:white; border-color:var(--border); font-size:0.85rem;">
                        <button class="btn btn-outline-secondary" type="button" onclick="toggleToken()" style="border-color:var(--border); color:white;"><i class="ri-eye-line" id="tokenEye"></i></button>
                        <button class="btn btn-outline-secondary" type="button" onclick="copyToken()" style="border-color:var(--border); color:white;"><i class="ri-clipboard-line"></i></button>
                    </div>
                    <small class="text-muted mt-1 d-block">Keep this token secret. It is used to authenticate your API requests.</small>
                </div>
            </div>
        </div>
        
        <div class="card-glass">
            <div class="card-header-glass">
                <i class="ri-vip-crown-line"></i> Subscription & Account
            </div>
            <div class="card-body-glass">
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted">Role</span>
                    <span style="color:#a5b4fc; font-weight:600;">{{ $user->role }}</span>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted">Status</span>
                    @if($user->status === 'Active')
                        <span class="badge badge-success badge-pill">Active</span>
                    @else
                        <span class="badge badge-danger badge-pill">Banned</span>
                    @endif
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted">API Mode</span>
                    <span class="badge badge-pill" style="background:rgba(139,92,246,0.2); color:#c4b5fd; border:1px solid rgba(139,92,246,0.3);">
                        {{ $user->user_mode }} Mode
                    </span>
                </div>
                <div class="d-flex justify-content-between">
                    <span class="text-muted">Valid Till</span>
                    <span style="color:white; font-weight:500;">
                        {{ $user->expiry ? $user->expiry->format('d M Y') : 'Lifetime' }}
                    </span>
                </div>
            </div>
        </div>

        <div class="card-glass mt-4">
            <div class="card-header-glass">
                <i class="ri-telegram-line"></i> Telegram Bot Binding
            </div>
            <div class="card-body-glass">
                <p class="text-muted small">Connect your Telegram account to receive instant notifications for successful payments.</p>
                
                <form method="POST" action="{{ route('profile.telegram') }}">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label class="text-muted small text-uppercase">Your Telegram Chat ID</label>
                        <input type="text" name="telegram_chat_id" class="form-control mt-1" value="{{ old('telegram_chat_id', $user->telegram_chat_id ?? '') }}" placeholder="e.g. 123456789" style="background:rgba(0,0,0,0.2); color:white; border-color:var(--border);">
                    </div>
                    <button type="submit" class="btn-primary-g w-100 py-2"><i class="ri-save-line"></i> Save Telegram ID</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function toggleToken() {
    const input = document.getElementById('userToken');
    const icon = document.getElementById('tokenEye');
    if (input.type === 'password') {
        input.type = 'text';
        icon.className = 'ri-eye-off-line';
    } else {
        input.type = 'password';
        icon.className = 'ri-eye-line';
    }
}

function copyToken() {
    const input = document.getElementById('userToken');
    // Ensure token is visible for copy if type is password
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
        title: 'Token copied to clipboard',
        background: '#12122e',
        color: '#fff'
    });
}
</script>
@endpush
