<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'UPI Gateway') | {{ $siteSettings->brand_name ?? 'UPI Gateway' }}</title>
    <link rel="icon" type="image/x-icon" href="/favicon.ico">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Remix Icons -->
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.3.0/fonts/remixicon.css" rel="stylesheet">
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11" defer></script>

    <style>
        :root {
            --primary: #6366f1;
            --primary-dark: #4f46e5;
            --secondary: #8b5cf6;
            --success: #10b981;
            --danger: #ef4444;
            --warning: #f59e0b;
            --bg-dark: #0f0f23;
            --bg-card: rgba(255,255,255,0.05);
            --text-light: rgba(255,255,255,0.85);
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            background: linear-gradient(135deg, #0f0f23 0%, #1a1a3e 50%, #0d1b2a 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }

        /* Animated background blobs */
        body::before, body::after {
            content: '';
            position: fixed;
            border-radius: 50%;
            filter: blur(80px);
            opacity: 0.15;
            animation: blobFloat 8s ease-in-out infinite;
            pointer-events: none;
        }
        body::before {
            width: 600px; height: 600px;
            background: radial-gradient(circle, #6366f1, #8b5cf6);
            top: -200px; left: -200px;
        }
        body::after {
            width: 500px; height: 500px;
            background: radial-gradient(circle, #06b6d4, #3b82f6);
            bottom: -150px; right: -150px;
            animation-delay: -4s;
        }

        @keyframes blobFloat {
            0%, 100% { transform: translate(0, 0) scale(1); }
            33% { transform: translate(30px, -30px) scale(1.05); }
            66% { transform: translate(-20px, 20px) scale(0.95); }
        }

        .auth-wrapper {
            display: flex;
            width: 100%;
            max-width: 1100px;
            min-height: 600px;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 30px 80px rgba(0,0,0,0.5);
            position: relative;
            z-index: 1;
            margin: 20px;
        }

        /* Left panel */
        .auth-left {
            flex: 1;
            background: linear-gradient(135deg, rgba(99,102,241,0.3) 0%, rgba(139,92,246,0.2) 100%);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255,255,255,0.1);
            display: none;
            align-items: center;
            justify-content: center;
            flex-direction: column;
            padding: 60px 40px;
            text-align: center;
        }
        @media(min-width: 992px) { .auth-left { display: flex; } }

        .auth-left h2 {
            color: white;
            font-size: 2.2rem;
            font-weight: 700;
            margin-top: 30px;
            line-height: 1.3;
        }
        .auth-left p {
            color: rgba(255,255,255,0.7);
            margin-top: 15px;
            font-size: 1rem;
            line-height: 1.7;
        }

        .gateway-icons {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
            justify-content: center;
            margin-top: 40px;
        }
        .gateway-icon {
            background: rgba(255,255,255,0.1);
            border: 1px solid rgba(255,255,255,0.15);
            border-radius: 12px;
            padding: 10px 18px;
            color: white;
            font-size: 0.8rem;
            font-weight: 500;
            backdrop-filter: blur(10px);
            transition: all 0.3s ease;
        }
        .gateway-icon:hover {
            background: rgba(99,102,241,0.4);
            transform: translateY(-2px);
        }

        /* Right panel */
        .auth-right {
            width: 420px;
            min-width: 320px;
            background: rgba(255,255,255,0.03);
            backdrop-filter: blur(30px);
            -webkit-backdrop-filter: blur(30px);
            border: 1px solid rgba(255,255,255,0.1);
            border-left: none;
            padding: 50px 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        @media(max-width: 991px) {
            .auth-right { width: 100%; border-left: 1px solid rgba(255,255,255,0.1); }
        }

        .auth-logo img { max-width: 150px; height: auto; filter: brightness(1.2); }
        .auth-logo { margin-bottom: 30px; }

        .auth-title {
            color: white;
            font-size: 1.8rem;
            font-weight: 700;
            margin-bottom: 8px;
        }
        .auth-subtitle { color: rgba(255,255,255,0.6); font-size: 0.9rem; margin-bottom: 30px; }

        /* Form styles */
        .form-group { margin-bottom: 18px; }
        .form-label { color: rgba(255,255,255,0.8); font-size: 0.85rem; font-weight: 500; margin-bottom: 6px; display: block; }

        .form-control {
            background: rgba(255,255,255,0.07);
            border: 1px solid rgba(255,255,255,0.12);
            border-radius: 10px;
            color: white;
            padding: 12px 16px;
            font-size: 0.9rem;
            transition: all 0.3s ease;
            width: 100%;
        }
        .form-control:focus {
            background: rgba(99,102,241,0.15);
            border-color: rgba(99,102,241,0.6);
            box-shadow: 0 0 0 3px rgba(99,102,241,0.15);
            color: white;
            outline: none;
        }
        .form-control::placeholder { color: rgba(255,255,255,0.3); }

        .input-group .form-control { border-radius: 10px 0 0 10px; }
        .input-group-text {
            background: rgba(255,255,255,0.07);
            border: 1px solid rgba(255,255,255,0.12);
            border-left: none;
            color: rgba(255,255,255,0.5);
            border-radius: 0 10px 10px 0;
            cursor: pointer;
            transition: all 0.3s;
        }
        .input-group-text:hover { color: white; }

        .btn-primary-gradient {
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            border: none;
            border-radius: 10px;
            color: white;
            font-weight: 600;
            padding: 13px 20px;
            width: 100%;
            font-size: 0.95rem;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 20px rgba(99,102,241,0.4);
        }
        .btn-primary-gradient:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 30px rgba(99,102,241,0.6);
        }
        .btn-primary-gradient:active { transform: translateY(0); }

        .auth-link { color: rgba(99,102,241,0.9); text-decoration: none; font-weight: 500; }
        .auth-link:hover { color: #a5b4fc; text-decoration: underline; }

        .auth-divider {
            text-align: center;
            color: rgba(255,255,255,0.4);
            font-size: 0.85rem;
            margin: 20px 0;
            position: relative;
        }
        .auth-divider::before, .auth-divider::after {
            content: '';
            position: absolute;
            top: 50%;
            width: 38%;
            height: 1px;
            background: rgba(255,255,255,0.1);
        }
        .auth-divider::before { left: 0; }
        .auth-divider::after { right: 0; }

        /* Alerts */
        .alert-error {
            background: rgba(239,68,68,0.15);
            border: 1px solid rgba(239,68,68,0.3);
            border-radius: 10px;
            color: #fca5a5;
            padding: 12px 16px;
            font-size: 0.85rem;
            margin-bottom: 20px;
        }
        .alert-success {
            background: rgba(16,185,129,0.15);
            border: 1px solid rgba(16,185,129,0.3);
            border-radius: 10px;
            color: #6ee7b7;
            padding: 12px 16px;
            font-size: 0.85rem;
            margin-bottom: 20px;
        }
        .alert-info {
            background: rgba(59,130,246,0.15);
            border: 1px solid rgba(59,130,246,0.3);
            border-radius: 10px;
            color: #93c5fd;
            padding: 12px 16px;
            font-size: 0.85rem;
            margin-bottom: 20px;
        }

        .field-error { color: #fca5a5; font-size: 0.78rem; margin-top: 4px; }

        /* Checkbox */
        .form-check-input {
            background-color: rgba(255,255,255,0.1);
            border-color: rgba(255,255,255,0.2);
        }
        .form-check-input:checked { background-color: #6366f1; border-color: #6366f1; }
        .form-check-label { color: rgba(255,255,255,0.7); font-size: 0.85rem; }
    </style>
    @stack('styles')
</head>
<body>
@yield('content')

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
