@extends('layouts.app')

@section('title', 'System Manager')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">System Manager 🛠️</h1>
        <p class="page-subtitle">Dynamically configure Website, Email, and Telegram integrations.</p>
    </div>
</div>

<div class="row g-4">
    <!-- Left Column: SEO & Media -->
    <div class="col-lg-6">
        
        <!-- SEO Settings -->
        <div class="card-glass mb-4">
            <div class="card-header-glass">
                <i class="ri-global-line"></i> Website SEO Settings
            </div>
            <div class="card-body-glass">
                <form method="POST" action="{{ route('admin.system.seo') }}">
                    @csrf
                    @method('PUT')
                    <div class="form-group mb-3">
                        <label class="form-label text-muted small text-uppercase">SEO Title</label>
                        <input type="text" name="seo_title" class="form-control" value="{{ old('seo_title', $siteSettings->seo_title ?? '') }}" placeholder="Primary Site Title"
                            style="background:rgba(255,255,255,0.05); color:white; border-color:var(--border);">
                    </div>
                    <div class="form-group mb-4">
                        <label class="form-label text-muted small text-uppercase">SEO Description</label>
                        <textarea name="seo_description" class="form-control" rows="3" placeholder="Meta description for search engines"
                            style="background:rgba(255,255,255,0.05); color:white; border-color:var(--border);">{{ old('seo_description', $siteSettings->seo_description ?? '') }}</textarea>
                    </div>
                    <button type="submit" class="btn-primary-g w-100"><i class="ri-save-line"></i> Save SEO Settings</button>
                </form>
            </div>
        </div>

        <!-- Logo & Favicon -->
        <div class="card-glass">
            <div class="card-header-glass">
                <i class="ri-image-line"></i> Logo & Favicon
            </div>
            <div class="card-body-glass">
                <form method="POST" action="{{ route('admin.system.media') }}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-4">
                        <label class="form-label text-muted small text-uppercase">Website Logo (PNG/JPG/SVG)</label>
                        <div class="d-flex align-items-center gap-3 mt-2">
                            @if(!empty($siteSettings->logo_url))
                                <div style="background:rgba(255,255,255,0.1); padding:10px; border-radius:8px;">
                                    <img src="{{ asset(ltrim($siteSettings->logo_url, '/')) }}" alt="Logo" style="max-height: 40px; max-width: 150px; object-fit: contain;">
                                </div>
                            @endif
                            <input type="file" name="logo" class="form-control" accept="image/*" style="background:rgba(255,255,255,0.05); color:white; border-color:var(--border);">
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label text-muted small text-uppercase">Favicon (PNG/ICO)</label>
                        <div class="d-flex align-items-center gap-3 mt-2">
                            @if(!empty($siteSettings->favicon_url))
                                <div style="background:rgba(255,255,255,0.1); padding:10px; border-radius:8px;">
                                    <img src="{{ asset(ltrim($siteSettings->favicon_url, '/')) }}" alt="Favicon" style="max-height: 32px; max-width: 32px; object-fit: contain;">
                                </div>
                            @endif
                            <input type="file" name="favicon" class="form-control" accept=".png,.ico" style="background:rgba(255,255,255,0.05); color:white; border-color:var(--border);">
                        </div>
                    </div>
                    
                    <button type="submit" class="btn-primary-g w-100"><i class="ri-upload-cloud-2-line"></i> Upload Media</button>
                </form>
            </div>
        </div>

    </div>

    <!-- Right Column: SMTP & Telegram -->
    <div class="col-lg-6">
        
        <!-- Email SMTP Settings -->
        <div class="card-glass mb-4">
            <div class="card-header-glass d-flex justify-content-between align-items-center">
                <span><i class="ri-mail-send-line"></i> Email SMTP Configuration</span>
                <span class="badge badge-pill" style="background:rgba(99,102,241,0.2); color:#a5b4fc; border:1px solid rgba(99,102,241,0.3);">Overrides .env</span>
            </div>
            <div class="card-body-glass">
                <form method="POST" action="{{ route('admin.system.smtp') }}">
                    @csrf
                    @method('PUT')
                    
                    <div class="row g-3 mb-3">
                        <div class="col-md-8">
                            <label class="form-label text-muted small text-uppercase">SMTP Host *</label>
                            <input type="text" name="smtp_host" class="form-control" value="{{ old('smtp_host', $apiSettings->smtp_host ?? '') }}" required placeholder="smtp.gmail.com"
                                style="background:rgba(255,255,255,0.05); color:white; border-color:var(--border);">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label text-muted small text-uppercase">Port *</label>
                            <input type="text" name="smtp_port" class="form-control" value="{{ old('smtp_port', $apiSettings->smtp_port ?? '') }}" required placeholder="587"
                                style="background:rgba(255,255,255,0.05); color:white; border-color:var(--border);">
                        </div>
                    </div>
                    
                    <div class="form-group mb-3">
                        <label class="form-label text-muted small text-uppercase">SMTP Username *</label>
                        <input type="text" name="smtp_username" class="form-control" value="{{ old('smtp_username', $apiSettings->smtp_username ?? '') }}" required
                            style="background:rgba(255,255,255,0.05); color:white; border-color:var(--border);">
                    </div>
                    
                    <div class="form-group mb-3">
                        <label class="form-label text-muted small text-uppercase">SMTP Password / App Password *</label>
                        <input type="password" name="smtp_password" class="form-control" value="{{ old('smtp_password', $apiSettings->smtp_password ?? '') }}" required
                            style="background:rgba(255,255,255,0.05); color:white; border-color:var(--border);">
                    </div>
                    
                    <div class="form-group mb-4">
                        <label class="form-label text-muted small text-uppercase">Encryption</label>
                        <select name="smtp_encryption" class="form-select" style="background:rgba(255,255,255,0.05); color:white; border-color:var(--border);">
                            <option value="">None</option>
                            <option value="tls" {{ (old('smtp_encryption', $apiSettings->smtp_encryption ?? '') == 'tls') ? 'selected' : '' }}>TLS</option>
                            <option value="ssl" {{ (old('smtp_encryption', $apiSettings->smtp_encryption ?? '') == 'ssl') ? 'selected' : '' }}>SSL</option>
                        </select>
                    </div>

                    <button type="submit" class="btn-primary-g w-100"><i class="ri-save-line"></i> Save SMTP Settings</button>
                </form>
            </div>
        </div>

        <!-- Telegram Bot Settings -->
        <div class="card-glass">
            <div class="card-header-glass">
                <i class="ri-telegram-line"></i> Global Telegram Bot Setup
            </div>
            <div class="card-body-glass">
                <form method="POST" action="{{ route('admin.system.telegram') }}">
                    @csrf
                    @method('PUT')
                    
                    <div class="form-group mb-4">
                        <label class="form-label text-muted small text-uppercase">Bot Token *</label>
                        <input type="password" name="telegram_bot_token" class="form-control" value="{{ old('telegram_bot_token', $apiSettings->telegram_bot_token ?? '') }}" required placeholder="123456789:ABCDefghIJKLmnopQRSTuvwxyz"
                            style="background:rgba(255,255,255,0.05); color:white; border-color:var(--border);">
                        <small class="text-muted mt-2 d-block">
                            Obtain this token by creating a bot through <a href="https://t.me/botfather" target="_blank" style="color:#a5b4fc;">@BotFather</a> on Telegram.
                        </small>
                    </div>
                    
                    <button type="submit" class="btn-primary-g w-100"><i class="ri-save-line"></i> Save Telegram Bot</button>
                </form>
            </div>
        </div>

    </div>
</div>
@endsection
