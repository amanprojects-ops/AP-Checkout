<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $siteSettings->seo_title ?? $siteSettings->brand_name ?? 'UPI Gateway' }} | @yield('title', 'Dashboard')</title>
    @if(!empty($siteSettings->seo_description))
        <meta name="description" content="{{ $siteSettings->seo_description }}">
    @endif
    <link rel="icon" href="{{ !empty($siteSettings->favicon_url) ? asset(ltrim($siteSettings->favicon_url, '/')) : '/favicon.ico' }}">

    <!-- Google Fonts: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Remix Icons -->
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.3.0/fonts/remixicon.css" rel="stylesheet">
    <!-- DataTables -->
    <link href="https://cdn.datatables.net/2.1.8/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11" defer></script>

    <style>
        :root {
            color-scheme: dark;
            --sidebar-width: 260px;
            --sidebar-collapsed: 72px;
            --topbar-height: 64px;
            --primary: #6366f1;
            --primary-light: rgba(99,102,241,0.15);
            --secondary: #8b5cf6;
            --success: #10b981;
            --danger: #ef4444;
            --warning: #f59e0b;
            --info: #06b6d4;
            --bg-main: #0f0f23;
            --bg-sidebar: #12122e;
            --bg-card: rgba(255,255,255,0.05);
            --border: rgba(255,255,255,0.12);
            --text: rgba(255,255,255,0.92);
            --text-muted: rgba(255,255,255,0.70);
        }

        * { margin:0; padding:0; box-sizing:border-box; }
        body {
            font-family: 'Inter', sans-serif;
            background: var(--bg-main);
            color: var(--text);
            min-height: 100vh;
        }

        /* ─── Sidebar ─────────────────────────────── */
        .sidebar {
            position: fixed;
            top: 0; left: 0;
            width: var(--sidebar-width);
            height: 100vh;
            background: var(--bg-sidebar);
            border-right: 1px solid var(--border);
            z-index: 1000;
            overflow-y: auto;
            overflow-x: hidden;
            transition: width 0.3s ease;
            scrollbar-width: none;
        }
        .sidebar::-webkit-scrollbar { display:none; }

        .sidebar-logo {
            padding: 20px 20px 16px;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .sidebar-logo img { width: 36px; height: 36px; object-fit: contain; }
        .sidebar-logo-text { font-size: 1rem; font-weight: 700; color: white; white-space: nowrap; }

        .sidebar-section-label {
            padding: 16px 20px 6px;
            font-size: 0.68rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: var(--text-muted);
            white-space: nowrap;
        }

        .sidebar-nav { padding: 8px 12px; }
        .nav-item { margin-bottom: 2px; }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 12px;
            border-radius: 10px;
            color: var(--text-muted);
            text-decoration: none;
            font-size: 0.875rem;
            font-weight: 500;
            transition: all 0.2s ease;
            white-space: nowrap;
        }
        .nav-link:hover {
            background: var(--primary-light);
            color: white;
        }
        .nav-link.active {
            background: linear-gradient(135deg, rgba(99,102,241,0.3), rgba(139,92,246,0.2));
            color: #a5b4fc;
            border: 1px solid rgba(99,102,241,0.2);
        }
        .nav-link i { font-size: 1.1rem; min-width: 20px; }

        /* ─── Top Bar ─────────────────────────────── */
        .topbar {
            position: fixed;
            top: 0; left: var(--sidebar-width);
            right: 0;
            height: var(--topbar-height);
            background: rgba(15,15,35,0.95);
            backdrop-filter: blur(20px);
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 24px;
            z-index: 999;
            transition: left 0.3s ease;
        }

        .topbar-left { display:flex; align-items:center; gap:12px; }
        .topbar-title { font-size: 1.05rem; font-weight: 600; color: white; }

        .topbar-right { display:flex; align-items:center; gap:16px; }

        .topbar-user {
            display: flex;
            align-items: center;
            gap: 10px;
            cursor: pointer;
        }
        .user-avatar {
            width: 36px; height: 36px;
            border-radius: 50%;
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            display: flex; align-items: center; justify-content: center;
            font-weight: 700; font-size: 0.9rem; color: white;
        }
        .user-name { font-size: 0.85rem; font-weight: 600; color: var(--text); }
        .user-role { font-size: 0.72rem; color: var(--text-muted); }

        /* ─── Main Content ────────────────────────── */
        .main-content {
            margin-left: var(--sidebar-width);
            margin-top: var(--topbar-height);
            padding: 28px;
            min-height: calc(100vh - var(--topbar-height));
            transition: margin-left 0.3s ease;
        }

        /* ─── Stats Cards ─────────────────────────── */
        .stat-card {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 22px 24px;
            backdrop-filter: blur(10px);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        .stat-card::before {
            content: '';
            position: absolute;
            top: 0; right: 0;
            width: 100px; height: 100px;
            border-radius: 50%;
            opacity: 0.08;
            filter: blur(30px);
        }
        .stat-card:hover {
            border-color: rgba(99,102,241,0.3);
            transform: translateY(-2px);
            box-shadow: 0 8px 30px rgba(0,0,0,0.3);
        }
        .stat-card.success::before { background: #10b981; }
        .stat-card.primary::before { background: #6366f1; }
        .stat-card.warning::before { background: #f59e0b; }
        .stat-card.danger::before  { background: #ef4444; }

        .stat-icon {
            width: 48px; height: 48px;
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.4rem;
            margin-bottom: 16px;
        }
        .stat-icon.success { background: rgba(16,185,129,0.15); color: #34d399; }
        .stat-icon.primary { background: rgba(99,102,241,0.15); color: #818cf8; }
        .stat-icon.warning { background: rgba(245,158,11,0.15); color: #fbbf24; }
        .stat-icon.danger  { background: rgba(239,68,68,0.15); color: #f87171; }
        .stat-icon.info    { background: rgba(6,182,212,0.15); color: #22d3ee; }

        .stat-value { font-size: 1.8rem; font-weight: 800; color: white; margin-bottom: 4px; }
        .stat-label { font-size: 0.8rem; color: var(--text-muted); font-weight: 500; }

        /* ─── Page Content ────────────────────────── */
        .page-header {
            margin-bottom: 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .page-title { font-size: 1.5rem; font-weight: 700; color: white; }
        .page-subtitle { font-size: 0.85rem; color: var(--text-muted); margin-top: 4px; }

        .card-glass {
            background: rgba(255, 255, 255, 0.04);
            border: 1px solid rgba(255, 255, 255, 0.12);
            border-radius: 16px;
            overflow: hidden;
            backdrop-filter: blur(12px);
        }
        .card-glass .card-header-glass {
            padding: 18px 24px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            font-size: 0.95rem;
            font-weight: 600;
            color: #ffffff;
        }
        .card-glass .card-body-glass { padding: 24px; }

        /* ─── Form Controls & Dropdown Visibility ─── */
        .form-control,
        .form-select,
        select.form-select,
        select {
            background-color: #1a1a36 !important;
            color: #ffffff !important;
            border: 1px solid rgba(255, 255, 255, 0.18) !important;
            border-radius: 8px !important;
            padding: 9px 14px !important;
            font-size: 0.88rem !important;
            transition: all 0.2s ease !important;
        }

        .form-control:focus,
        .form-select:focus,
        select:focus {
            background-color: #222248 !important;
            color: #ffffff !important;
            border-color: #6366f1 !important;
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.25) !important;
            outline: none !important;
        }

        .form-control::placeholder {
            color: rgba(255, 255, 255, 0.4) !important;
        }

        /* Crucial fix for options list visibility in Chrome/Edge on Windows */
        select option,
        .form-select option {
            background-color: #161630 !important;
            color: #ffffff !important;
            padding: 10px 14px !important;
        }

        .form-select {
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3e%3cpath fill='none' stroke='%23ffffff' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='m2 5 6 6 6-6'/%3e%3c/svg%3e") !important;
            background-position: right 14px center !important;
            background-size: 14px 12px !important;
            background-repeat: no-repeat !important;
            padding-right: 40px !important;
        }

        .form-label {
            color: rgba(255, 255, 255, 0.82) !important;
            font-weight: 600 !important;
            margin-bottom: 6px !important;
            font-size: 0.82rem !important;
            letter-spacing: 0.04em !important;
        }

        .text-muted {
            color: rgba(255, 255, 255, 0.68) !important;
        }

        /* ─── Tables ──────────────────────────────── */
        .table-glass {
            --bs-table-bg: transparent !important;
            --bs-table-color: rgba(255, 255, 255, 0.9) !important;
            --bs-table-border-color: rgba(255, 255, 255, 0.08) !important;
            --bs-table-hover-bg: rgba(99,102,241,0.08) !important;
            --bs-table-hover-color: #ffffff !important;
            color: rgba(255, 255, 255, 0.9) !important;
        }
        .table-glass thead th {
            color: rgba(255, 255, 255, 0.75) !important;
            font-size: 0.76rem !important;
            font-weight: 600 !important;
            text-transform: uppercase !important;
            letter-spacing: 0.06em !important;
            padding: 14px 16px !important;
            border-bottom: 1px solid rgba(255, 255, 255, 0.12) !important;
            background: rgba(255, 255, 255, 0.02) !important;
        }
        .table-glass td {
            padding: 14px 16px !important;
            vertical-align: middle !important;
            font-size: 0.875rem !important;
            color: rgba(255, 255, 255, 0.88) !important;
            border-bottom: 1px solid rgba(255, 255, 255, 0.06) !important;
        }
        .table-glass tbody tr:hover td {
            background-color: rgba(99, 102, 241, 0.06) !important;
        }

        /* ─── Badges ──────────────────────────────── */
        .badge-success { background: rgba(16,185,129,0.2) !important; color: #34d399 !important; border: 1px solid rgba(16,185,129,0.3) !important; }
        .badge-pending, .badge-warning { background: rgba(245,158,11,0.2) !important; color: #fbbf24 !important; border: 1px solid rgba(245,158,11,0.3) !important; }
        .badge-failed, .badge-danger { background: rgba(239,68,68,0.2) !important; color: #f87171 !important; border: 1px solid rgba(239,68,68,0.3) !important; }
        .badge-secondary { background: rgba(255,255,255,0.12) !important; color: rgba(255,255,255,0.85) !important; border: 1px solid rgba(255,255,255,0.2) !important; }
        .badge-primary, .badge-info { background: rgba(99,102,241,0.2) !important; color: #a5b4fc !important; border: 1px solid rgba(99,102,241,0.3) !important; }
        .badge-pill { border-radius: 100px; padding: 4px 12px; font-size: 0.75rem; font-weight: 600; }

        /* ─── Buttons ─────────────────────────────── */
        .btn-glass {
            background: rgba(255,255,255,0.08);
            border: 1px solid rgba(255, 255, 255, 0.15);
            color: var(--text);
            border-radius: 8px;
            padding: 8px 16px;
            font-size: 0.85rem;
            cursor: pointer;
            transition: all 0.2s;
        }
        .btn-glass:hover { background: rgba(255,255,255,0.14); color: white; border-color: rgba(255, 255, 255, 0.25); }
        .btn-primary-g {
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            border: none; color: white;
            border-radius: 8px; padding: 8px 18px;
            font-size: 0.85rem; cursor: pointer;
            transition: all 0.2s;
        }
        .btn-primary-g:hover { opacity: 0.9; transform: translateY(-1px); }

        /* ─── DataTables Dark Theme & Full Visibility ─── */
        .dataTables_wrapper,
        .dt-container {
            color: rgba(255, 255, 255, 0.85) !important;
        }
        .dataTables_wrapper .dataTables_length select,
        .dt-container .dt-length select,
        .dataTables_wrapper .dataTables_filter input,
        .dt-container .dt-search input {
            background-color: #1a1a36 !important;
            border: 1px solid rgba(255, 255, 255, 0.18) !important;
            color: #ffffff !important;
            border-radius: 8px !important;
            padding: 6px 12px !important;
        }
        .dataTables_wrapper .dataTables_length label,
        .dt-container .dt-length label,
        .dataTables_wrapper .dataTables_filter label,
        .dt-container .dt-search label,
        .dataTables_wrapper .dataTables_info,
        .dt-container .dt-info {
            color: rgba(255, 255, 255, 0.7) !important;
            font-size: 0.84rem !important;
        }
        .dataTables_wrapper .paginate_button,
        .dt-container .paginate_button,
        .dataTables_wrapper .pagination .page-item .page-link,
        .dt-container .pagination .page-item .page-link {
            background-color: #1a1a36 !important;
            border-color: rgba(255, 255, 255, 0.12) !important;
            color: rgba(255, 255, 255, 0.85) !important;
            border-radius: 6px !important;
            margin: 0 2px !important;
        }
        .dataTables_wrapper .paginate_button.current,
        .dt-container .paginate_button.current,
        .dataTables_wrapper .pagination .page-item.active .page-link,
        .dt-container .pagination .page-item.active .page-link {
            background: #6366f1 !important;
            border-color: #6366f1 !important;
            color: #ffffff !important;
            font-weight: 600 !important;
        }
        .dataTables_wrapper .paginate_button:hover:not(.current),
        .dt-container .paginate_button:hover:not(.current),
        .dataTables_wrapper .pagination .page-item .page-link:hover {
            background: rgba(99, 102, 241, 0.25) !important;
            color: #ffffff !important;
            border-color: rgba(99, 102, 241, 0.4) !important;
        }
        .dataTables_wrapper .paginate_button.disabled,
        .dt-container .paginate_button.disabled,
        .dataTables_wrapper .pagination .page-item.disabled .page-link {
            opacity: 0.4 !important;
            cursor: not-allowed !important;
        }

        /* ─── Modal Visibility ─── */
        .modal-content {
            background-color: #151532 !important;
            border: 1px solid rgba(255, 255, 255, 0.15) !important;
            color: rgba(255, 255, 255, 0.9) !important;
            border-radius: 16px !important;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.6) !important;
        }
        .modal-header { border-bottom: 1px solid rgba(255, 255, 255, 0.08) !important; }
        .modal-footer { border-top: 1px solid rgba(255, 255, 255, 0.08) !important; }

        /* ─── Alert Blocks ────────────────────────── */
        .alert-glass { border-radius: 10px; padding: 12px 16px; font-size: 0.85rem; margin-bottom: 16px; }
        .alert-glass.success { background: rgba(16,185,129,0.12); border: 1px solid rgba(16,185,129,0.25); color: #6ee7b7; }
        .alert-glass.error   { background: rgba(239,68,68,0.12); border: 1px solid rgba(239,68,68,0.25); color: #fca5a5; }
        .alert-glass.info    { background: rgba(99,102,241,0.12); border: 1px solid rgba(99,102,241,0.25); color: #a5b4fc; }

        /* ─── Mobile ──────────────────────────────── */
        @media(max-width: 768px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.open { transform: translateX(0); }
            .topbar { left: 0; }
            .main-content { margin-left: 0; }
        }
    </style>
    @stack('styles')
</head>
<body>

<!-- ─── Sidebar ──────────────────────────────────────────── -->
<aside class="sidebar" id="sidebar">
    <!-- Logo -->
    <div class="sidebar-logo">
        <img src="{{ $siteSettings->logo_url ?? '/favicon.ico' }}" alt="Logo" onerror="this.style.display='none'">
        <span class="sidebar-logo-text">{{ $siteSettings->brand_name ?? 'UPI Gateway' }}</span>
    </div>

    <!-- Navigation -->
    <nav class="sidebar-nav">
        <div class="sidebar-section-label">Main</div>

        <div class="nav-item">
            <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="ri-dashboard-3-line"></i> Dashboard
            </a>
        </div>

        <div class="nav-item">
            <a href="{{ route('transactions.index') }}" class="nav-link {{ request()->routeIs('transactions.*') ? 'active' : '' }}">
                <i class="ri-exchange-line"></i> Transactions
            </a>
        </div>

        <div class="sidebar-section-label">Payment Gateways</div>

        <div class="nav-item">
            <a href="{{ route('gateway.phonepe') }}" class="nav-link {{ request()->routeIs('gateway.phonepe*') ? 'active' : '' }}">
                <i class="ri-smartphone-line"></i> PhonePe
                @if(auth()->user()->phonepe_connected == 'Yes')
                    <span class="badge badge-success badge-pill ms-auto">Active</span>
                @endif
            </a>
        </div>
        <div class="nav-item">
            <a href="{{ route('gateway.bharatpe') }}" class="nav-link {{ request()->routeIs('gateway.bharatpe*') ? 'active' : '' }}">
                <i class="ri-bank-card-line"></i> BharatPe
                @if(auth()->user()->bharatpe_connected == 'Yes')
                    <span class="badge badge-success badge-pill ms-auto">Active</span>
                @endif
            </a>
        </div>
        <div class="nav-item">
            <a href="{{ route('gateway.googlepay') }}" class="nav-link {{ request()->routeIs('gateway.googlepay*') ? 'active' : '' }}">
                <i class="ri-google-line"></i> Google Pay
                @if(auth()->user()->googlepay_connected == 'Yes')
                    <span class="badge badge-success badge-pill ms-auto">Active</span>
                @endif
            </a>
        </div>
        <div class="nav-item">
            <a href="{{ route('gateway.paytm') }}" class="nav-link {{ request()->routeIs('gateway.paytm*') ? 'active' : '' }}">
                <i class="ri-secure-payment-line"></i> Paytm
                @if(auth()->user()->paytm_connected == 'Yes')
                    <span class="badge badge-success badge-pill ms-auto">Active</span>
                @endif
            </a>
        </div>
        <div class="nav-item">
            <a href="{{ route('gateway.hdfc') }}" class="nav-link {{ request()->routeIs('gateway.hdfc*') ? 'active' : '' }}">
                <i class="ri-building-2-line"></i> HDFC
                @if(auth()->user()->hdfc_connected == 'Yes')
                    <span class="badge badge-success badge-pill ms-auto">Active</span>
                @endif
            </a>
        </div>
        <div class="nav-item">
            <a href="{{ route('gateway.sbi') }}" class="nav-link {{ request()->routeIs('gateway.sbi*') ? 'active' : '' }}">
                <i class="ri-bank-line"></i> SBI
                @if(auth()->user()->sbi_connected == 'Yes')
                    <span class="badge badge-success badge-pill ms-auto">Active</span>
                @endif
            </a>
        </div>
        <div class="nav-item">
            <a href="{{ route('gateway.mobikwik') }}" class="nav-link {{ request()->routeIs('gateway.mobikwik*') ? 'active' : '' }}">
                <i class="ri-wallet-3-line"></i> Mobikwik
                @if(auth()->user()->mobikwik_connected == 'Yes')
                    <span class="badge badge-success badge-pill ms-auto">Active</span>
                @endif
            </a>
        </div>
        <div class="nav-item">
            <a href="{{ route('gateway.freecharge') }}" class="nav-link {{ request()->routeIs('gateway.freecharge*') ? 'active' : '' }}">
                <i class="ri-flashlight-line"></i> Freecharge
                @if(auth()->user()->freecharge_connected == 'Yes')
                    <span class="badge badge-success badge-pill ms-auto">Active</span>
                @endif
            </a>
        </div>

        <div class="sidebar-section-label">Payouts</div>
        <div class="nav-item">
            <a href="{{ route('payout.upi.form') }}" class="nav-link {{ request()->routeIs('payout.upi*') ? 'active' : '' }}">
                <i class="ri-send-plane-line"></i> UPI Payout
            </a>
        </div>
        <div class="nav-item">
            <a href="{{ route('payout.bank.form') }}" class="nav-link {{ request()->routeIs('payout.bank*') ? 'active' : '' }}">
                <i class="ri-bank-line"></i> Bank Payout
            </a>
        </div>

        <div class="sidebar-section-label">Tools</div>
        <div class="nav-item">
            <a href="{{ route('links.index') }}" class="nav-link {{ request()->routeIs('links.*') ? 'active' : '' }}">
                <i class="ri-links-line"></i> Payment Links
            </a>
        </div>
        <div class="nav-item">
            <a href="{{ route('gateway.api-details') }}" class="nav-link {{ request()->routeIs('gateway.api-details') ? 'active' : '' }}">
                <i class="ri-code-s-slash-line"></i> API Details
            </a>
        </div>
        <div class="nav-item">
            <a href="{{ route('subscription') }}" class="nav-link {{ request()->routeIs('subscription') ? 'active' : '' }}">
                <i class="ri-vip-crown-line"></i> Subscription
            </a>
        </div>
        <div class="nav-item">
            <a href="{{ route('settlements.index') }}" class="nav-link {{ request()->routeIs('settlements.*') ? 'active' : '' }}">
                <i class="ri-bank-card-fill"></i> Settlements
            </a>
        </div>

        {{-- Admin Only --}}
        @if(auth()->user()->isAdmin())
        <div class="sidebar-section-label">Admin Panel</div>
        <div class="nav-item">
            <a href="{{ route('admin.users.index') }}" class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                <i class="ri-group-line"></i> All Users
            </a>
        </div>
        <div class="nav-item">
            <a href="{{ route('admin.merchants.index') }}" class="nav-link {{ request()->routeIs('admin.merchants.*') ? 'active' : '' }}">
                <i class="ri-store-line"></i> Merchants
            </a>
        </div>
        <div class="nav-item">
            <a href="{{ route('admin.transactions.index') }}" class="nav-link {{ request()->routeIs('admin.transactions.*') ? 'active' : '' }}">
                <i class="ri-file-list-3-line"></i> All Transactions
            </a>
        </div>
        <div class="nav-item">
            <a href="{{ route('admin.settlements.index') }}" class="nav-link {{ request()->routeIs('admin.settlements.*') ? 'active' : '' }}">
                <i class="ri-bank-line"></i> Manage Settlements
            </a>
        </div>
        <div class="nav-item">
            <a href="{{ route('admin.reports') }}" class="nav-link {{ request()->routeIs('admin.reports') ? 'active' : '' }}">
                <i class="ri-bar-chart-grouped-line"></i> Reports
            </a>
        </div>
        <div class="nav-item">
            <a href="{{ route('admin.settings.edit') }}" class="nav-link {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">
                <i class="ri-settings-4-line"></i> Site Settings
            </a>
        </div>
        <div class="nav-item">
            <a href="{{ route('admin.system.manager') }}" class="nav-link {{ request()->routeIs('admin.system.*') ? 'active' : '' }}">
                <i class="ri-tools-line"></i> System Manager
            </a>
        </div>
        @endif

        <div class="sidebar-section-label">Account</div>
        <div class="nav-item">
            <a href="{{ route('profile.edit') }}" class="nav-link {{ request()->routeIs('profile.*') ? 'active' : '' }}">
                <i class="ri-user-settings-line"></i> Profile
            </a>
        </div>
        <div class="nav-item">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="nav-link w-100 border-0 bg-transparent text-start" style="cursor:pointer;">
                    <i class="ri-logout-box-r-line"></i> Logout
                </button>
            </form>
        </div>
    </nav>
</aside>

<!-- ─── Top Bar ───────────────────────────────────────────── -->
<nav class="topbar">
    <div class="topbar-left">
        <button class="btn-glass d-md-none" id="sidebarToggle" style="padding:6px 10px;">
            <i class="ri-menu-line"></i>
        </button>
        <span class="topbar-title">@yield('title', 'Dashboard')</span>
    </div>

    <div class="topbar-right">
        <!-- Subscription expiry warning -->
        @if(auth()->user()->expiry && now()->diffInDays(auth()->user()->expiry, false) <= 7)
            <span class="badge badge-pending badge-pill" style="font-size:0.72rem;">
                <i class="ri-time-line"></i> Expires {{ auth()->user()->expiry->diffForHumans() }}
            </span>
        @endif

        <!-- User -->
        <div class="topbar-user" onclick="window.location='{{ route('profile.edit') }}'">
            <div class="user-avatar">
                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
            </div>
            <div>
                <div class="user-name">{{ auth()->user()->name }}</div>
                <div class="user-role">{{ auth()->user()->role }}</div>
            </div>
        </div>
    </div>
</nav>

<!-- ─── Main Content ──────────────────────────────────────── -->
<main class="main-content">
    {{-- Flash Messages --}}
    @if(session('success'))
        <div class="alert-glass success mb-3"><i class="ri-checkbox-circle-line"></i> {{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert-glass error mb-3"><i class="ri-error-warning-line"></i> {{ session('error') }}</div>
    @endif
    @if(session('info'))
        <div class="alert-glass info mb-3"><i class="ri-information-line"></i> {{ session('info') }}</div>
    @endif

    @yield('content')
</main>

<!-- Bootstrap JS + jQuery -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<!-- DataTables -->
<script src="https://cdn.datatables.net/2.1.8/js/dataTables.min.js"></script>
<script src="https://cdn.datatables.net/2.1.8/js/dataTables.bootstrap5.min.js"></script>

<script>
// Mobile sidebar toggle
document.getElementById('sidebarToggle')?.addEventListener('click', function() {
    document.getElementById('sidebar').classList.toggle('open');
});

// Close sidebar on outside click (mobile)
document.addEventListener('click', function(e) {
    const sidebar = document.getElementById('sidebar');
    const toggle = document.getElementById('sidebarToggle');
    if (window.innerWidth < 768 && !sidebar.contains(e.target) && e.target !== toggle) {
        sidebar.classList.remove('open');
    }
});

// CSRF token for AJAX
$.ajaxSetup({
    headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content }
});
</script>
@stack('scripts')
</body>
</html>
