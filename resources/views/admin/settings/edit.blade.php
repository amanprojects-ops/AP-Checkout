@extends('layouts.app')

@section('title', 'Site Settings')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Global Settings ⚙️</h1>
        <p class="page-subtitle">Manage branding, support contacts, and global API settings.</p>
    </div>
</div>

<form method="POST" action="{{ route('admin.settings.update') }}">
    @csrf
    @method('PUT')
    
    <div class="row g-4">
        <!-- General Branding Settings -->
        <div class="col-lg-6">
            <div class="card-glass h-100">
                <div class="card-header-glass">
                    <i class="ri-brush-line"></i> Branding & General
                </div>
                <div class="card-body-glass">
                    <div class="form-group mb-3">
                        <label class="form-label text-muted small text-uppercase">Brand Name *</label>
                        <input type="text" name="brand_name" class="form-control" value="{{ old('brand_name', $settings->brand_name ?? 'UPI Gateway') }}" required
                            style="background:rgba(255,255,255,0.05); color:white; border-color:var(--border);">
                    </div>
                    
                    <div class="form-group mb-3">
                        <label class="form-label text-muted small text-uppercase">Logo URL</label>
                        <input type="url" name="logo_url" class="form-control" value="{{ old('logo_url', $settings->logo_url ?? '') }}" placeholder="https://example.com/logo.png"
                            style="background:rgba(255,255,255,0.05); color:white; border-color:var(--border);">
                    </div>

                    <div class="form-group mb-3">
                        <label class="form-label text-muted small text-uppercase">Support Email</label>
                        <input type="email" name="support_email" class="form-control" value="{{ old('support_email', $settings->support_email ?? '') }}" placeholder="support@example.com"
                            style="background:rgba(255,255,255,0.05); color:white; border-color:var(--border);">
                    </div>

                    <div class="form-group mb-3">
                        <label class="form-label text-muted small text-uppercase">Support Phone</label>
                        <input type="tel" name="support_phone" class="form-control" value="{{ old('support_phone', $settings->support_phone ?? '') }}" placeholder="+91 9876543210"
                            style="background:rgba(255,255,255,0.05); color:white; border-color:var(--border);">
                    </div>
                </div>
            </div>
        </div>

        <!-- API / Integration Settings -->
        <div class="col-lg-6">
            <div class="card-glass h-100">
                <div class="card-header-glass">
                    <i class="ri-code-s-slash-line"></i> System Integrations
                </div>
                <div class="card-body-glass">
                    <div class="form-group mb-3">
                        <label class="form-label text-muted small text-uppercase">System Sender Email (SMTP equivalent)</label>
                        <input type="email" name="sender_email" class="form-control" value="{{ old('sender_email', $apiSettings->sender_email ?? '') }}" placeholder="noreply@example.com"
                            style="background:rgba(255,255,255,0.05); color:white; border-color:var(--border);">
                        <small class="text-muted">Used as the "From" address for OTPs and notifications.</small>
                    </div>

                    <div class="form-group mb-4">
                        <label class="form-label text-muted small text-uppercase">SMS API Key (Gateway)</label>
                        <input type="password" name="sms_api_key" class="form-control" value="{{ old('sms_api_key', $apiSettings->sms_api_key ?? '') }}" placeholder="Leave blank if unused"
                            style="background:rgba(255,255,255,0.05); color:white; border-color:var(--border);">
                    </div>

                    <div class="alert-glass info mb-0" style="background:rgba(139,92,246,0.1); border-color:rgba(139,92,246,0.2); color:#c4b5fd;">
                        <i class="ri-information-line"></i> These settings affect the entire platform and all merchants globally.
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-12 text-end">
            <button type="submit" class="btn-primary-g px-5 py-2" style="font-size:1.1rem;">
                <i class="ri-save-line"></i> Save Settings
            </button>
        </div>
    </div>
</form>
@endsection
