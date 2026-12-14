@extends('layouts.public')

@section('title', ($siteSettings->seo_title ?? ($siteSettings->brand_name ?? 'UPI Gateway')) . ' — Multi-Gateway UPI Payment Platform')

@push('styles')
<style>
    .hero-section {
        padding: 64px 0 48px;
    }

    .hero-grid {
        display: grid;
        grid-template-columns: 1.15fr 0.85fr;
        gap: 36px;
        align-items: center;
    }

    .hero-title {
        font-size: clamp(2rem, 3.8vw, 3.1rem);
        font-weight: 800;
        line-height: 1.15;
        letter-spacing: -0.025em;
        color: var(--text-primary);
        margin: 18px 0 16px;
    }

    .hero-title span {
        color: #a5b4fc;
    }

    .hero-subtitle {
        font-size: 1.05rem;
        color: var(--text-secondary);
        max-width: 60ch;
        margin-bottom: 28px;
    }

    .hero-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
        margin-bottom: 28px;
    }

    .hero-meta {
        display: flex;
        flex-wrap: wrap;
        gap: 20px;
        font-size: 0.88rem;
        color: var(--text-muted);
    }

    .hero-meta-item {
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .hero-meta-item i {
        color: var(--status-ok);
    }

    .api-preview-card {
        background: var(--bg-code);
        border: 1px solid var(--border-subtle);
        border-radius: var(--radius-lg);
        overflow: hidden;
        box-shadow: 0 24px 50px rgba(0, 0, 0, 0.45);
    }

    .api-preview-bar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 12px 16px;
        background: rgba(255, 255, 255, 0.03);
        border-bottom: 1px solid var(--border-subtle);
        font-size: 0.8rem;
        color: var(--text-secondary);
    }

    .api-preview-pre {
        padding: 18px;
        overflow-x: auto;
        font-family: 'JetBrains Mono', ui-monospace, monospace;
        font-size: 0.82rem;
        line-height: 1.65;
        color: #e2e8f0;
    }

    .section-block {
        padding: 48px 0;
    }

    .section-header {
        margin-bottom: 28px;
        max-width: 660px;
    }

    .section-kicker {
        font-size: 0.78rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.08em;
        color: var(--brand-accent);
        margin-bottom: 8px;
    }

    .section-title {
        font-size: clamp(1.5rem, 2.5vw, 2rem);
        font-weight: 700;
        color: var(--text-primary);
        margin-bottom: 8px;
    }

    .section-desc {
        color: var(--text-secondary);
        font-size: 0.96rem;
    }

    .features-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 20px;
    }

    .feature-icon {
        width: 44px;
        height: 44px;
        border-radius: 10px;
        background: rgba(99, 102, 241, 0.16);
        border: 1px solid rgba(129, 140, 248, 0.3);
        color: #c7d2fe;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.25rem;
        margin-bottom: 14px;
    }

    .feature-title {
        font-size: 1.05rem;
        font-weight: 700;
        color: var(--text-primary);
        margin-bottom: 8px;
    }

    .feature-text {
        font-size: 0.9rem;
        color: var(--text-secondary);
    }

    .gateways-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 16px;
    }

    .gateway-tile {
        background: var(--bg-surface);
        border: 1px solid var(--border-subtle);
        border-radius: 14px;
        padding: 18px;
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    .gateway-tile-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
    }

    .gateway-name {
        font-weight: 700;
        color: var(--text-primary);
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .gateway-route {
        font-size: 0.78rem;
        color: #c7d2fe;
        background: rgba(99, 102, 241, 0.14);
        border: 1px solid rgba(129, 140, 248, 0.25);
        padding: 3px 8px;
        border-radius: 6px;
        display: inline-block;
        width: fit-content;
    }

    .steps-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 20px;
    }

    .step-number {
        width: 32px;
        height: 32px;
        border-radius: 999px;
        background: var(--brand-primary);
        color: #ffffff;
        font-weight: 700;
        font-size: 0.85rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 14px;
    }

    .cta-banner {
        background: linear-gradient(135deg, rgba(79, 70, 229, 0.2), rgba(14, 165, 233, 0.12));
        border: 1px solid var(--border-strong);
        border-radius: var(--radius-lg);
        padding: 32px;
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
    }

    @media (max-width: 960px) {
        .hero-grid,
        .features-grid,
        .steps-grid {
            grid-template-columns: 1fr;
        }
        .gateways-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 560px) {
        .gateways-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
@endpush

@section('content')
<section class="hero-section">
    <div class="container">
        <div class="hero-grid">
            <div>
                <span class="badge-soft badge-soft-indigo">
                    <i class="ri-shield-check-line" aria-hidden="true"></i>
                    Laravel 12 Multi-Gateway UPI Infrastructure
                </span>

                <h1 class="hero-title">
                    Accept <span>UPI Payments</span> &amp; Manage Merchant Settlements in One Platform
                </h1>

                <p class="hero-subtitle">
                    Connect merchant UPI accounts, generate instant hosted checkout links with QR codes, route transactions through REST APIs, and verify webhooks with real-time order tracking.
                </p>

                <div class="hero-actions">
                    @auth
                        <a href="{{ route('dashboard') }}" class="btn-pub btn-pub-primary">
                            <i class="ri-dashboard-3-line" aria-hidden="true"></i> Open Merchant Dashboard
                        </a>
                    @else
                        @if(Route::has('register'))
                            <a href="{{ route('register') }}" class="btn-pub btn-pub-primary">
                                <i class="ri-rocket-line" aria-hidden="true"></i> Create Merchant Account
                            </a>
                        @endif
                        <a href="{{ route('login') }}" class="btn-pub btn-pub-outline">
                            <i class="ri-login-box-line" aria-hidden="true"></i> Sign In
                        </a>
                    @endauth
                    <a href="{{ route('public.docs') }}" class="btn-pub btn-pub-outline">
                        <i class="ri-code-s-slash-line" aria-hidden="true"></i> Developer API Docs
                    </a>
                </div>

                <div class="hero-meta">
                    <span class="hero-meta-item"><i class="ri-checkbox-circle-fill" aria-hidden="true"></i> 8 UPI Routes Supported</span>
                    <span class="hero-meta-item"><i class="ri-checkbox-circle-fill" aria-hidden="true"></i> Hosted Checkout &amp; QR Links</span>
                    <span class="hero-meta-item"><i class="ri-checkbox-circle-fill" aria-hidden="true"></i> Sanctum + Token Auth</span>
                </div>
            </div>

            <div class="api-preview-card" aria-label="Quick API order creation preview">
                <div class="api-preview-bar">
                    <span class="mono">POST {{ url('/api/v1/payment/create-order') }}</span>
                    <span class="badge-soft badge-soft-ok">JSON REST API</span>
                </div>
                <pre class="api-preview-pre">{
  "user_token": "YOUR_MERCHANT_USER_TOKEN",
  "customer_mobile": "9876543210",
  "amount": 499,
  "order_id": "ORD_10001",
  "redirect_url": "https://yoursite.com/webhook",
  "route": "phonePe",
  "remark1": "Invoice #104"
}</pre>
            </div>
        </div>
    </div>
</section>

<section class="section-block">
    <div class="container">
        <div class="section-header">
            <div class="section-kicker">Platform Architecture</div>
            <h2 class="section-title">Everything Needed to Run a UPI Merchant Gateway</h2>
            <p class="section-desc">Built separately for public checkout, external developer integrations, merchant operations, and platform administrators.</p>
        </div>

        <div class="features-grid">
            <div class="pub-card">
                <div class="feature-icon"><i class="ri-route-line" aria-hidden="true"></i></div>
                <h3 class="feature-title">Smart Payment Routing</h3>
                <p class="feature-text">Route API or hosted-checkout orders to connected merchant accounts using explicit <code class="mono">route</code> selection and active token checks.</p>
            </div>

            <div class="pub-card">
                <div class="feature-icon"><i class="ri-qr-code-line" aria-hidden="true"></i></div>
                <h3 class="feature-title">Hosted Checkout &amp; QR</h3>
                <p class="feature-text">Every merchant gets a universal <code class="mono">/pay/{user_token}</code> checkout link and printable receipt page without writing frontend payment forms.</p>
            </div>

            <div class="pub-card">
                <div class="feature-icon"><i class="ri-webhook-line" aria-hidden="true"></i></div>
                <h3 class="feature-title">Webhooks &amp; Status API</h3>
                <p class="feature-text">Receive automated POST callbacks on order updates and cross-verify UTR and payment status from your backend anytime.</p>
            </div>

            <div class="pub-card">
                <div class="feature-icon"><i class="ri-wallet-3-line" aria-hidden="true"></i></div>
                <h3 class="feature-title">Wallet &amp; Settlements</h3>
                <p class="feature-text">Merchant wallet balances automatically increment on confirmed callbacks, with built-in withdrawal requests and admin approval workflows.</p>
            </div>

            <div class="pub-card">
                <div class="feature-icon"><i class="ri-shield-user-line" aria-hidden="true"></i></div>
                <h3 class="feature-title">Merchant &amp; Admin Controls</h3>
                <p class="feature-text">Manage users, promote merchants, toggle account modes (<code class="mono">Live</code>/<code class="mono">Test</code>), configure SMTP/Telegram, and monitor reports.</p>
            </div>

            <div class="pub-card">
                <div class="feature-icon"><i class="ri-terminal-box-line" aria-hidden="true"></i></div>
                <h3 class="feature-title">Copy-Paste SDK Examples</h3>
                <p class="feature-text">Ready-to-use integration examples for cURL, PHP, Laravel, Node.js, Python, and HTML hosted buttons on the public docs page.</p>
            </div>
        </div>
    </div>
</section>

<section class="section-block" id="gateways">
    <div class="container">
        <div class="section-header">
            <div class="section-kicker">Supported Routes</div>
            <h2 class="section-title">Gateway Routing Identifiers</h2>
            <p class="section-desc">Pass any of these exact <code class="mono">route</code> values when creating a payment order via the REST API or hosted checkout.</p>
        </div>

        @php
            $gateways = [
                ['name' => 'PhonePe',    'route' => 'phonePe',    'icon' => 'ri-smartphone-line',     'state' => 'Live Adapter', 'badge' => 'badge-soft-ok'],
                ['name' => 'BharatPe',   'route' => 'bharatPe',   'icon' => 'ri-bank-card-line',      'state' => 'Scaffolded',   'badge' => 'badge-soft-warn'],
                ['name' => 'Google Pay', 'route' => 'googlePay',  'icon' => 'ri-google-line',         'state' => 'Scaffolded',   'badge' => 'badge-soft-warn'],
                ['name' => 'Paytm',      'route' => 'paytm',      'icon' => 'ri-secure-payment-line', 'state' => 'Callback Ready','badge' => 'badge-soft-indigo'],
                ['name' => 'HDFC Bank',  'route' => 'hdfc',       'icon' => 'ri-building-2-line',     'state' => 'Scaffolded',   'badge' => 'badge-soft-warn'],
                ['name' => 'SBI UPI',    'route' => 'sbi',        'icon' => 'ri-bank-line',           'state' => 'Scaffolded',   'badge' => 'badge-soft-warn'],
                ['name' => 'Mobikwik',   'route' => 'mobikwik',   'icon' => 'ri-wallet-3-line',       'state' => 'Scaffolded',   'badge' => 'badge-soft-warn'],
                ['name' => 'Freecharge', 'route' => 'freecharge', 'icon' => 'ri-flashlight-line',     'state' => 'Scaffolded',   'badge' => 'badge-soft-warn'],
            ];
        @endphp

        <div class="gateways-grid">
            @foreach($gateways as $gw)
                <div class="gateway-tile">
                    <div class="gateway-tile-top">
                        <span class="gateway-name">
                            <i class="{{ $gw['icon'] }}" aria-hidden="true"></i>
                            {{ $gw['name'] }}
                        </span>
                        <span class="badge-soft {{ $gw['badge'] }}">{{ $gw['state'] }}</span>
                    </div>
                    <code class="gateway-route mono">route: "{{ $gw['route'] }}"</code>
                </div>
            @endforeach
        </div>
    </div>
</section>

<section class="section-block" id="how-it-works">
    <div class="container">
        <div class="section-header">
            <div class="section-kicker">Integration Workflow</div>
            <h2 class="section-title">Go Live in Three Steps</h2>
            <p class="section-desc">Clear separation between merchant onboarding, API order creation, and server-side confirmation.</p>
        </div>

        <div class="steps-grid">
            <div class="pub-card">
                <span class="step-number">1</span>
                <h3 class="feature-title">Configure Merchant &amp; Gateway</h3>
                <p class="feature-text">Register or promote a merchant account in the portal, link the UPI gateway, and copy your <code class="mono">user_token</code> from API Details.</p>
            </div>

            <div class="pub-card">
                <span class="step-number">2</span>
                <h3 class="feature-title">Create Order or Share Link</h3>
                <p class="feature-text">Call <code class="mono">POST /api/v1/payment/create-order</code> from your backend or send customers straight to <code class="mono">/pay/{user_token}</code>.</p>
            </div>

            <div class="pub-card">
                <span class="step-number">3</span>
                <h3 class="feature-title">Verify Webhook &amp; Settle</h3>
                <p class="feature-text">On callback to your <code class="mono">redirect_url</code>, re-check order status via <code class="mono">POST /api/v1/payment/status</code> before fulfilling.</p>
            </div>
        </div>
    </div>
</section>

<section class="section-block">
    <div class="container">
        <div class="cta-banner">
            <div>
                <h2 class="section-title" style="margin-bottom: 6px;">Ready to Integrate the UPI Gateway API?</h2>
                <p class="section-desc">Browse the complete public API reference with request/response schemas and ready-made copy-paste code.</p>
            </div>
            <div style="display:flex; flex-wrap:wrap; gap:12px;">
                <a href="{{ route('public.docs') }}" class="btn-pub btn-pub-primary">
                    <i class="ri-book-open-line" aria-hidden="true"></i> Read API Documentation
                </a>
                <a href="{{ route('public.docs') }}#code-examples" class="btn-pub btn-pub-outline">
                    <i class="ri-file-copy-line" aria-hidden="true"></i> Get Copy-Paste Code
                </a>
            </div>
        </div>
    </div>
</section>
@endsection
