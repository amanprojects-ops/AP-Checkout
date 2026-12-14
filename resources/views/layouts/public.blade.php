<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', $siteSettings->seo_title ?? ($siteSettings->brand_name ?? 'UPI Gateway'))</title>
    @if(!empty($siteSettings->seo_description))
        <meta name="description" content="{{ $siteSettings->seo_description }}">
    @else
        <meta name="description" content="Multi-gateway UPI payment orchestration, hosted checkout links, settlements, and developer REST APIs.">
    @endif
    <link rel="icon" href="{{ !empty($siteSettings->favicon_url) ? asset(ltrim($siteSettings->favicon_url, '/')) : '/favicon.ico' }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.3.0/fonts/remixicon.css" rel="stylesheet">

    <style>
        :root {
            color-scheme: dark;
            --bg-page: #090d16;
            --bg-surface: #0f172a;
            --bg-elevated: #162033;
            --bg-code: #0b1120;
            --border-subtle: rgba(148, 163, 184, 0.2);
            --border-strong: rgba(129, 140, 248, 0.45);
            --text-primary: #f8fafc;
            --text-secondary: #cbd5e1;
            --text-muted: #94a3b8;
            --brand-primary: #4f46e5;
            --brand-primary-hover: #4338ca;
            --brand-accent: #818cf8;
            --status-ok: #34d399;
            --status-ok-bg: rgba(16, 185, 129, 0.14);
            --status-warn: #fbbf24;
            --status-warn-bg: rgba(245, 158, 11, 0.14);
            --status-info: #38bdf8;
            --status-info-bg: rgba(56, 189, 248, 0.14);
            --radius-md: 10px;
            --radius-lg: 16px;
            --max-width: 1180px;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            background-color: var(--bg-page);
            background-image:
                radial-gradient(circle at 12% 10%, rgba(79, 70, 229, 0.16) 0%, transparent 42%),
                radial-gradient(circle at 88% 18%, rgba(16, 185, 129, 0.09) 0%, transparent 38%);
            color: var(--text-primary);
            line-height: 1.6;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        :focus-visible {
            outline: 2px solid var(--brand-accent);
            outline-offset: 3px;
        }

        .skip-link {
            position: absolute;
            left: -9999px;
            top: 0;
            background: var(--brand-primary);
            color: #ffffff;
            padding: 10px 16px;
            font-weight: 600;
            z-index: 2000;
            border-radius: 0 0 8px 0;
        }
        .skip-link:focus {
            left: 16px;
            top: 12px;
        }

        .container {
            width: 100%;
            max-width: var(--max-width);
            margin: 0 auto;
            padding: 0 20px;
        }

        /* ─── Public Header ───────────────────────────────────────── */
        .pub-header {
            position: sticky;
            top: 0;
            z-index: 100;
            background: rgba(9, 13, 22, 0.9);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            border-bottom: 1px solid var(--border-subtle);
        }

        .pub-nav-inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            min-height: 70px;
            gap: 20px;
        }

        .pub-brand {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            font-weight: 700;
            font-size: 1.08rem;
            color: var(--text-primary);
            letter-spacing: -0.01em;
        }

        .pub-brand-badge {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            background: linear-gradient(135deg, var(--brand-primary), #0ea5e9);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: #ffffff;
            font-size: 1.15rem;
            flex-shrink: 0;
        }

        .pub-brand img {
            height: 34px;
            width: auto;
            object-fit: contain;
        }

        .pub-nav-links {
            display: flex;
            align-items: center;
            gap: 8px;
            list-style: none;
        }

        .pub-nav-link {
            padding: 8px 14px;
            border-radius: 8px;
            font-size: 0.9rem;
            font-weight: 500;
            color: var(--text-secondary);
            transition: background-color 0.18s ease, color 0.18s ease;
        }

        .pub-nav-link:hover,
        .pub-nav-link.active {
            background: rgba(129, 140, 248, 0.14);
            color: #ffffff;
        }

        .pub-nav-actions {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .btn-pub {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 10px 18px;
            border-radius: var(--radius-md);
            font-size: 0.9rem;
            font-weight: 600;
            cursor: pointer;
            border: 1px solid transparent;
            transition: background-color 0.18s ease, border-color 0.18s ease, transform 0.18s ease;
        }

        .btn-pub-primary {
            background: var(--brand-primary);
            color: #ffffff;
        }

        .btn-pub-primary:hover {
            background: var(--brand-primary-hover);
            transform: translateY(-1px);
        }

        .btn-pub-outline {
            background: rgba(255, 255, 255, 0.04);
            border-color: var(--border-subtle);
            color: var(--text-primary);
        }

        .btn-pub-outline:hover {
            background: rgba(255, 255, 255, 0.09);
            border-color: var(--border-strong);
        }

        .pub-menu-toggle {
            display: none;
            background: rgba(255, 255, 255, 0.06);
            border: 1px solid var(--border-subtle);
            color: var(--text-primary);
            width: 42px;
            height: 42px;
            border-radius: 10px;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
            cursor: pointer;
        }

        .pub-mobile-drawer {
            display: none;
            border-top: 1px solid var(--border-subtle);
            padding: 14px 20px 20px;
            background: var(--bg-surface);
        }

        .pub-mobile-drawer.open {
            display: block;
        }

        .pub-mobile-links {
            display: flex;
            flex-direction: column;
            gap: 8px;
            margin-bottom: 14px;
            list-style: none;
        }

        .pub-mobile-actions {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        /* ─── Main & Cards ────────────────────────────────────────── */
        main {
            flex: 1;
        }

        .pub-card {
            background: var(--bg-surface);
            border: 1px solid var(--border-subtle);
            border-radius: var(--radius-lg);
            padding: 24px;
        }

        .badge-soft {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 5px 12px;
            border-radius: 999px;
            font-size: 0.78rem;
            font-weight: 600;
            letter-spacing: 0.02em;
        }

        .badge-soft-indigo {
            background: rgba(99, 102, 241, 0.16);
            border: 1px solid rgba(129, 140, 248, 0.35);
            color: #c7d2fe;
        }

        .badge-soft-ok {
            background: var(--status-ok-bg);
            border: 1px solid rgba(52, 211, 153, 0.35);
            color: #6ee7b7;
        }

        .badge-soft-warn {
            background: var(--status-warn-bg);
            border: 1px solid rgba(251, 191, 36, 0.35);
            color: #fde68a;
        }

        .mono {
            font-family: 'JetBrains Mono', ui-monospace, monospace;
        }

        /* ─── Footer ──────────────────────────────────────────────── */
        .pub-footer {
            border-top: 1px solid var(--border-subtle);
            background: rgba(15, 23, 42, 0.7);
            padding: 32px 0;
            margin-top: 64px;
            font-size: 0.875rem;
            color: var(--text-muted);
        }

        .pub-footer-inner {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
        }

        .pub-footer-links {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
        }

        .pub-footer-links a:hover {
            color: var(--text-primary);
            text-decoration: underline;
            text-underline-offset: 4px;
        }

        @media (max-width: 900px) {
            .pub-nav-links,
            .pub-nav-actions {
                display: none;
            }
            .pub-menu-toggle {
                display: inline-flex;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            html {
                scroll-behavior: auto;
            }
            *, *::before, *::after {
                animation-duration: 0.01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: 0.01ms !important;
            }
        }
    </style>
    @stack('styles')
</head>
<body>
<a href="#main-content" class="skip-link">Skip to main content</a>

<header class="pub-header">
    <div class="container">
        <div class="pub-nav-inner">
            <a href="{{ route('home') }}" class="pub-brand">
                @if(!empty($siteSettings->logo_url))
                    <img src="{{ asset(ltrim($siteSettings->logo_url, '/')) }}" alt="{{ $siteSettings->brand_name ?? 'UPI Gateway' }}" onerror="this.style.display='none'; this.nextElementSibling.style.display='inline-flex';">
                    <span class="pub-brand-badge" style="display:none;"><i class="ri-qr-code-line" aria-hidden="true"></i></span>
                @else
                    <span class="pub-brand-badge"><i class="ri-qr-code-line" aria-hidden="true"></i></span>
                @endif
                <span>{{ $siteSettings->brand_name ?? 'UPI Gateway' }}</span>
            </a>

            <nav aria-label="Public navigation">
                <ul class="pub-nav-links">
                    <li><a href="{{ route('home') }}" class="pub-nav-link {{ request()->routeIs('home') ? 'active' : '' }}">Overview</a></li>
                    <li><a href="{{ route('home') }}#gateways" class="pub-nav-link">Gateways</a></li>
                    <li><a href="{{ route('home') }}#how-it-works" class="pub-nav-link">Integration Flow</a></li>
                    <li><a href="{{ route('public.docs') }}" class="pub-nav-link {{ request()->routeIs('public.docs') ? 'active' : '' }}">API Docs</a></li>
                    <li><a href="{{ route('public.docs') }}#code-examples" class="pub-nav-link">Copy-Paste SDKs</a></li>
                </ul>
            </nav>

            <div class="pub-nav-actions">
                @auth
                    <a href="{{ route('gateway.api-details') }}" class="btn-pub btn-pub-outline">
                        <i class="ri-key-2-line" aria-hidden="true"></i> API Keys
                    </a>
                    <a href="{{ route('dashboard') }}" class="btn-pub btn-pub-primary">
                        <i class="ri-dashboard-3-line" aria-hidden="true"></i> Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}" class="btn-pub btn-pub-outline">Sign In</a>
                    @if(Route::has('register'))
                        <a href="{{ route('register') }}" class="btn-pub btn-pub-primary">Create Merchant Account</a>
                    @endif
                @endauth
            </div>

            <button
                type="button"
                class="pub-menu-toggle"
                id="pubMenuToggle"
                aria-label="Toggle navigation menu"
                aria-expanded="false"
                aria-controls="pubMobileDrawer"
            >
                <i class="ri-menu-line" aria-hidden="true"></i>
            </button>
        </div>
    </div>

    <div class="pub-mobile-drawer" id="pubMobileDrawer">
        <ul class="pub-mobile-links">
            <li><a href="{{ route('home') }}" class="pub-nav-link {{ request()->routeIs('home') ? 'active' : '' }}" style="display:block;">Overview</a></li>
            <li><a href="{{ route('home') }}#gateways" class="pub-nav-link" style="display:block;">Gateways</a></li>
            <li><a href="{{ route('home') }}#how-it-works" class="pub-nav-link" style="display:block;">Integration Flow</a></li>
            <li><a href="{{ route('public.docs') }}" class="pub-nav-link {{ request()->routeIs('public.docs') ? 'active' : '' }}" style="display:block;">API Docs</a></li>
            <li><a href="{{ route('public.docs') }}#code-examples" class="pub-nav-link" style="display:block;">Copy-Paste SDKs</a></li>
        </ul>
        <div class="pub-mobile-actions">
            @auth
                <a href="{{ route('dashboard') }}" class="btn-pub btn-pub-primary">Open Dashboard</a>
                <a href="{{ route('gateway.api-details') }}" class="btn-pub btn-pub-outline">API Keys</a>
            @else
                <a href="{{ route('login') }}" class="btn-pub btn-pub-outline">Sign In</a>
                @if(Route::has('register'))
                    <a href="{{ route('register') }}" class="btn-pub btn-pub-primary">Create Merchant Account</a>
                @endif
            @endauth
        </div>
    </div>
</header>

<main id="main-content">
    @yield('content')
</main>

<footer class="pub-footer">
    <div class="container">
        <div class="pub-footer-inner">
            <div>
                <strong style="color: var(--text-primary);">{{ $siteSettings->brand_name ?? 'UPI Gateway' }}</strong>
                <span style="margin-left: 8px;">{{ $siteSettings->copyright_text ?? '© ' . date('Y') . ' UPI Gateway' }}</span>
                @if(!empty($siteSettings->support_email))
                    <span style="margin-left: 12px;">Support: <a href="mailto:{{ $siteSettings->support_email }}" style="color: var(--text-secondary);">{{ $siteSettings->support_email }}</a></span>
                @endif
            </div>
            <div class="pub-footer-links">
                <a href="{{ route('home') }}">Home</a>
                <a href="{{ route('public.docs') }}">API Documentation</a>
                <a href="{{ route('public.docs') }}#code-examples">Code Examples</a>
                @auth
                    <a href="{{ route('dashboard') }}">Merchant Dashboard</a>
                @else
                    <a href="{{ route('login') }}">Merchant Login</a>
                    @if(Route::has('register'))
                        <a href="{{ route('register') }}">Register</a>
                    @endif
                @endauth
            </div>
        </div>
    </div>
</footer>

<script>
    (function () {
        const toggle = document.getElementById('pubMenuToggle');
        const drawer = document.getElementById('pubMobileDrawer');
        if (!toggle || !drawer) return;

        toggle.addEventListener('click', function () {
            const open = drawer.classList.toggle('open');
            toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        });

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && drawer.classList.contains('open')) {
                drawer.classList.remove('open');
                toggle.setAttribute('aria-expanded', 'false');
                toggle.focus();
            }
        });
    })();
</script>
@stack('scripts')
</body>
</html>
