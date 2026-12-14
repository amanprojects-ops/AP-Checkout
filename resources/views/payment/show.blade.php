<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Pay to {{ $user->company ?: $user->name }} | Secure UPI Checkout</title>
    
    <!-- Google Fonts: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Remix Icons -->
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.3.0/fonts/remixicon.css" rel="stylesheet">

    <style>
        :root {
            color-scheme: dark;
            --primary: #6366f1;
            --primary-hover: #4f46e5;
            --bg-body: #0a0a1a;
            --bg-card: rgba(18, 18, 42, 0.85);
            --border: rgba(255, 255, 255, 0.12);
            --text-primary: #ffffff;
            --text-muted: rgba(255, 255, 255, 0.65);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
        }

        body {
            background-color: var(--bg-body);
            background-image: 
                radial-gradient(circle at 20% 15%, rgba(99, 102, 241, 0.18) 0%, transparent 40%),
                radial-gradient(circle at 80% 85%, rgba(139, 92, 246, 0.18) 0%, transparent 40%),
                radial-gradient(circle at 50% 50%, rgba(16, 185, 129, 0.08) 0%, transparent 60%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px 16px;
            color: var(--text-primary);
        }

        .checkout-wrapper {
            width: 100%;
            max-width: 480px;
            margin: auto;
        }

        .payment-card {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: 24px;
            backdrop-filter: blur(24px);
            -webkit-backdrop-filter: blur(24px);
            box-shadow: 0 25px 60px -10px rgba(0, 0, 0, 0.6), 0 0 35px rgba(99, 102, 241, 0.12);
            overflow: hidden;
            position: relative;
        }

        /* Top Bar */
        .card-topbar {
            padding: 12px 24px;
            background: rgba(255, 255, 255, 0.03);
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 0.75rem;
            color: var(--text-muted);
        }

        .security-indicator {
            display: flex;
            align-items: center;
            gap: 6px;
            color: #34d399;
            font-weight: 600;
        }

        .security-indicator i {
            font-size: 0.95rem;
        }

        /* Merchant Header */
        .merchant-header {
            padding: 26px 28px 20px;
            text-align: center;
            border-bottom: 1px solid rgba(255, 255, 255, 0.06);
            background: linear-gradient(180deg, rgba(99, 102, 241, 0.08) 0%, transparent 100%);
        }

        .merchant-avatar {
            width: 58px;
            height: 58px;
            border-radius: 18px;
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            color: #ffffff;
            font-size: 1.5rem;
            font-weight: 800;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 12px;
            box-shadow: 0 8px 20px rgba(99, 102, 241, 0.35);
            border: 2px solid rgba(255, 255, 255, 0.2);
        }

        .merchant-name {
            font-size: 1.25rem;
            font-weight: 700;
            color: #ffffff;
            margin-bottom: 6px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
        }

        .verified-badge {
            color: #38bdf8;
            font-size: 1.1rem;
            vertical-align: middle;
        }

        .merchant-sub {
            font-size: 0.82rem;
            color: var(--text-muted);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
        }

        /* Form Body */
        .payment-body {
            padding: 24px 28px 30px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-label {
            display: block;
            font-size: 0.78rem;
            font-weight: 600;
            color: rgba(255, 255, 255, 0.85);
            margin-bottom: 8px;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        /* Amount Hero Box */
        .amount-box {
            position: relative;
            background: rgba(255, 255, 255, 0.04);
            border: 1px solid rgba(255, 255, 255, 0.16);
            border-radius: 16px;
            padding: 12px 18px;
            display: flex;
            align-items: center;
            transition: all 0.2s ease;
        }

        .amount-box:focus-within {
            border-color: #6366f1;
            background: rgba(99, 102, 241, 0.06);
            box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.2);
        }

        .currency-symbol {
            font-size: 1.8rem;
            font-weight: 800;
            color: #818cf8;
            margin-right: 8px;
            user-select: none;
        }

        .amount-input {
            width: 100%;
            background: transparent;
            border: none;
            outline: none;
            color: #ffffff;
            font-size: 2rem;
            font-weight: 800;
            letter-spacing: -0.02em;
        }

        .amount-input::placeholder {
            color: rgba(255, 255, 255, 0.25);
        }

        /* Preset Amount Pills */
        .amount-presets {
            display: flex;
            gap: 8px;
            margin-top: 10px;
            flex-wrap: wrap;
        }

        .preset-btn {
            background: rgba(255, 255, 255, 0.06);
            border: 1px solid rgba(255, 255, 255, 0.12);
            color: var(--text-muted);
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 0.78rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
        }

        .preset-btn:hover {
            background: rgba(99, 102, 241, 0.15);
            border-color: rgba(99, 102, 241, 0.4);
            color: #ffffff;
            transform: translateY(-1px);
        }

        /* Inputs */
        .input-wrapper {
            position: relative;
            display: flex;
            align-items: center;
        }

        .input-prefix {
            position: absolute;
            left: 14px;
            color: var(--text-muted);
            font-size: 0.9rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 4px;
            border-right: 1px solid rgba(255, 255, 255, 0.12);
            padding-right: 10px;
            user-select: none;
        }

        .form-control {
            width: 100%;
            background: rgba(255, 255, 255, 0.04);
            border: 1px solid rgba(255, 255, 255, 0.16);
            border-radius: 12px;
            padding: 13px 16px;
            color: #ffffff;
            font-size: 0.95rem;
            transition: all 0.2s;
            outline: none;
        }

        .form-control.with-prefix {
            padding-left: 78px;
        }

        .form-control:focus {
            border-color: #6366f1;
            background: rgba(255, 255, 255, 0.07);
            box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.2);
        }

        .form-control::placeholder {
            color: rgba(255, 255, 255, 0.35);
        }

        /* Payment Methods Selector */
        .methods-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
            margin-top: 6px;
        }

        .method-card {
            position: relative;
            cursor: pointer;
            user-select: none;
        }

        .method-radio {
            position: absolute;
            opacity: 0;
            pointer-events: none;
        }

        .method-tile {
            background: rgba(255, 255, 255, 0.04);
            border: 1.5px solid rgba(255, 255, 255, 0.12);
            border-radius: 14px;
            padding: 14px 12px;
            display: flex;
            align-items: center;
            gap: 12px;
            transition: all 0.2s ease;
        }

        .method-tile:hover {
            background: rgba(255, 255, 255, 0.07);
            border-color: rgba(99, 102, 241, 0.4);
            transform: translateY(-2px);
        }

        .method-radio:checked + .method-tile {
            background: rgba(99, 102, 241, 0.14);
            border-color: #818cf8;
            box-shadow: 0 0 20px rgba(99, 102, 241, 0.25);
        }

        .method-icon-box {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.3rem;
            flex-shrink: 0;
        }

        .method-info {
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }

        .method-title {
            font-size: 0.88rem;
            font-weight: 700;
            color: #ffffff;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .method-sub {
            font-size: 0.7rem;
            color: var(--text-muted);
        }

        .check-badge {
            margin-left: auto;
            color: #818cf8;
            opacity: 0;
            transition: opacity 0.2s;
            font-size: 1.1rem;
        }

        .method-radio:checked + .method-tile .check-badge {
            opacity: 1;
        }

        /* Gateway Brand Colors */
        .icon-phonepe { background: rgba(95, 37, 159, 0.25); color: #a855f7; border: 1px solid rgba(95, 37, 159, 0.4); }
        .icon-gpay { background: rgba(66, 133, 244, 0.25); color: #60a5fa; border: 1px solid rgba(66, 133, 244, 0.4); }
        .icon-paytm { background: rgba(0, 186, 242, 0.25); color: #38bdf8; border: 1px solid rgba(0, 186, 242, 0.4); }
        .icon-bharatpe { background: rgba(0, 168, 132, 0.25); color: #34d399; border: 1px solid rgba(0, 168, 132, 0.4); }
        .icon-hdfc { background: rgba(0, 76, 143, 0.25); color: #93c5fd; border: 1px solid rgba(0, 76, 143, 0.4); }
        .icon-sbi { background: rgba(40, 0, 113, 0.25); color: #c084fc; border: 1px solid rgba(40, 0, 113, 0.4); }
        .icon-upi { background: rgba(16, 185, 129, 0.25); color: #10b981; border: 1px solid rgba(16, 185, 129, 0.4); }

        /* Pay Button */
        .btn-pay {
            width: 100%;
            background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%);
            color: #ffffff;
            border: none;
            border-radius: 14px;
            padding: 16px 20px;
            font-size: 1.05rem;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.25s ease;
            box-shadow: 0 10px 25px rgba(99, 102, 241, 0.35);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            margin-top: 26px;
        }

        .btn-pay:hover {
            transform: translateY(-2px);
            box-shadow: 0 14px 30px rgba(99, 102, 241, 0.45);
            filter: brightness(1.08);
        }

        .btn-pay:active {
            transform: translateY(0);
        }

        .btn-pay:disabled {
            opacity: 0.6;
            cursor: not-allowed;
            transform: none;
        }

        /* Alerts */
        .error-alert {
            background: rgba(239, 68, 68, 0.15);
            border: 1px solid rgba(239, 68, 68, 0.3);
            color: #fca5a5;
            padding: 12px 16px;
            border-radius: 12px;
            font-size: 0.85rem;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        /* Footer Badges */
        .checkout-footer {
            margin-top: 22px;
            text-align: center;
            border-top: 1px solid rgba(255, 255, 255, 0.08);
            padding-top: 18px;
        }

        .trust-logos {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 16px;
            color: rgba(255, 255, 255, 0.45);
            font-size: 0.78rem;
            margin-bottom: 8px;
        }

        .trust-item {
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .footer-note {
            font-size: 0.72rem;
            color: rgba(255, 255, 255, 0.4);
        }

        @media (max-width: 480px) {
            .methods-grid {
                grid-template-columns: 1fr;
            }
            .merchant-header {
                padding: 22px 20px 16px;
            }
            .payment-body {
                padding: 20px;
            }
        }
    </style>
</head>
<body>

<div class="checkout-wrapper">
    <div class="payment-card">
        
        <!-- Top Security Ribbon -->
        <div class="card-topbar">
            <div class="security-indicator">
                <i class="ri-shield-check-line"></i> End-to-End Encrypted
            </div>
            <span>Powered by UPI 2.0</span>
        </div>

        <!-- Merchant Header -->
        <div class="merchant-header">
            <div class="merchant-avatar">
                {{ strtoupper(substr($user->company ?: $user->name, 0, 1)) }}
            </div>
            <div class="merchant-name">
                <span>{{ $user->company ?: $user->name }}</span>
                <i class="ri-verified-badge-fill verified-badge" title="Verified Business"></i>
            </div>
            <div class="merchant-sub">
                <i class="ri-store-2-line"></i> Merchant Ref: #{{ substr($token, 0, 8) }}
            </div>
        </div>

        <!-- Checkout Form Body -->
        <div class="payment-body">
            
            @if(session('error'))
                <div class="error-alert">
                    <i class="ri-error-warning-line"></i>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            <form method="POST" action="{{ route('payment.process', ['token' => $token]) }}" id="paymentForm">
                @csrf

                <!-- Amount Input -->
                <div class="form-group">
                    <label class="form-label" for="amountInput">Payment Amount</label>
                    <div class="amount-box">
                        <span class="currency-symbol">₹</span>
                        <input type="number" step="0.01" min="1" max="100000" name="amount" id="amountInput" 
                               class="amount-input" required placeholder="0.00" 
                               value="{{ request('amount', old('amount')) }}">
                    </div>
                    <div class="amount-presets">
                        <button type="button" class="preset-btn" onclick="setAmount(100)">+ ₹100</button>
                        <button type="button" class="preset-btn" onclick="setAmount(500)">+ ₹500</button>
                        <button type="button" class="preset-btn" onclick="setAmount(1000)">+ ₹1,000</button>
                        <button type="button" class="preset-btn" onclick="setAmount(2000)">+ ₹2,000</button>
                    </div>
                    @if(isset($errors) && $errors->has('amount'))
                        <div class="text-danger small mt-1" style="color:#f87171; font-size:0.8rem;">{{ $errors->first('amount') }}</div>
                    @endif
                </div>

                <!-- Customer Mobile -->
                <div class="form-group">
                    <label class="form-label" for="mobileInput">Mobile Number</label>
                    <div class="input-wrapper">
                        <span class="input-prefix">🇮🇳 +91</span>
                        <input type="tel" name="mobile" id="mobileInput" class="form-control with-prefix" 
                               required placeholder="9876543210" maxlength="10" 
                               value="{{ request('mobile', old('mobile')) }}"
                               oninput="this.value=this.value.replace(/[^0-9]/g,'').slice(0,10)">
                    </div>
                    @if(isset($errors) && $errors->has('mobile'))
                        <div class="text-danger small mt-1" style="color:#f87171; font-size:0.8rem;">{{ $errors->first('mobile') }}</div>
                    @endif
                </div>

                <!-- Customer Name -->
                <div class="form-group">
                    <label class="form-label" for="nameInput">Customer Name (Optional)</label>
                    <input type="text" name="name" id="nameInput" class="form-control" 
                           placeholder="Enter your name" 
                           value="{{ request('name', old('name')) }}" maxlength="100">
                </div>

                <!-- Payment Method Selector -->
                <div class="form-group">
                    <label class="form-label">Select Payment Method</label>
                    
                    @php
                        // Collect all currently available or connected gateways
                        $available = [];
                        
                        if ($user->phonepe_connected === 'Yes') {
                            $available[] = ['key' => 'phonePe', 'name' => 'PhonePe', 'sub' => 'Instant UPI', 'icon' => 'ri-smartphone-line', 'class' => 'icon-phonepe'];
                        }
                        if ($user->googlepay_connected === 'Yes') {
                            $available[] = ['key' => 'googlePay', 'name' => 'Google Pay', 'sub' => 'GPay UPI', 'icon' => 'ri-google-line', 'class' => 'icon-gpay'];
                        }
                        if ($user->paytm_connected === 'Yes') {
                            $available[] = ['key' => 'paytm', 'name' => 'Paytm', 'sub' => 'Wallet & UPI', 'icon' => 'ri-secure-payment-line', 'class' => 'icon-paytm'];
                        }
                        if ($user->bharatpe_connected === 'Yes') {
                            $available[] = ['key' => 'bharatPe', 'name' => 'BharatPe', 'sub' => 'UPI QR', 'icon' => 'ri-bank-card-line', 'class' => 'icon-bharatpe'];
                        }
                        if ($user->hdfc_connected === 'Yes') {
                            $available[] = ['key' => 'hdfc', 'name' => 'HDFC Bank', 'sub' => 'NetBanking/UPI', 'icon' => 'ri-building-2-line', 'class' => 'icon-hdfc'];
                        }
                        if ($user->sbi_connected === 'Yes') {
                            $available[] = ['key' => 'sbi', 'name' => 'SBI UPI', 'sub' => 'State Bank UPI', 'icon' => 'ri-bank-line', 'class' => 'icon-sbi'];
                        }

                        // Fallback: If merchant hasn't activated specific flags yet, provide default UPI options for smooth checkout
                        if (empty($available)) {
                            $available = [
                                ['key' => 'phonePe', 'name' => 'PhonePe', 'sub' => 'Instant UPI', 'icon' => 'ri-smartphone-line', 'class' => 'icon-phonepe'],
                                ['key' => 'googlePay', 'name' => 'Google Pay', 'sub' => 'GPay UPI', 'icon' => 'ri-google-line', 'class' => 'icon-gpay'],
                                ['key' => 'paytm', 'name' => 'Paytm', 'sub' => 'UPI App', 'icon' => 'ri-secure-payment-line', 'class' => 'icon-paytm'],
                                ['key' => 'bharatPe', 'name' => 'UPI QR', 'sub' => 'Scan & Pay', 'icon' => 'ri-qr-code-line', 'class' => 'icon-upi'],
                            ];
                        }
                    @endphp

                    <div class="methods-grid">
                        @foreach($available as $idx => $m)
                            <label class="method-card">
                                <input type="radio" name="route" value="{{ $m['key'] }}" class="method-radio" 
                                       {{ $idx === 0 ? 'checked' : '' }} required>
                                <div class="method-tile">
                                    <div class="method-icon-box {{ $m['class'] }}">
                                        <i class="{{ $m['icon'] }}"></i>
                                    </div>
                                    <div class="method-info">
                                        <span class="method-title">{{ $m['name'] }}</span>
                                        <span class="method-sub">{{ $m['sub'] }}</span>
                                    </div>
                                    <i class="ri-checkbox-circle-fill check-badge"></i>
                                </div>
                            </label>
                        @endforeach
                    </div>
                </div>

                <!-- Pay Button with dynamic amount reflection -->
                <button type="submit" class="btn-pay" id="payButton">
                    <span>Pay</span>
                    <span id="btnAmount">₹0.00</span>
                    <i class="ri-arrow-right-line"></i>
                </button>

                <!-- Footer Trust Badges -->
                <div class="checkout-footer">
                    <div class="trust-logos">
                        <div class="trust-item"><i class="ri-lock-2-fill"></i> 256-Bit SSL</div>
                        <div class="trust-item"><i class="ri-shield-keyhole-line"></i> NPCI Certified</div>
                        <div class="trust-item"><i class="ri-flashlight-fill"></i> Instant UPI</div>
                    </div>
                    <div class="footer-note">
                        Your payment is secured and processed directly via official UPI Gateway banking channels.
                    </div>
                </div>

            </form>
        </div>
    </div>
</div>

<script>
    const amountInput = document.getElementById('amountInput');
    const btnAmount = document.getElementById('btnAmount');
    const paymentForm = document.getElementById('paymentForm');
    const payButton = document.getElementById('payButton');

    function updateBtnAmount() {
        const val = parseFloat(amountInput.value);
        if (!isNaN(val) && val > 0) {
            btnAmount.textContent = '₹' + val.toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        } else {
            btnAmount.textContent = '₹0.00';
        }
    }

    function setAmount(val) {
        let current = parseFloat(amountInput.value) || 0;
        amountInput.value = (current + val).toFixed(2);
        updateBtnAmount();
        amountInput.focus();
    }

    amountInput.addEventListener('input', updateBtnAmount);
    updateBtnAmount();

    // Form submission state
    paymentForm.addEventListener('submit', function() {
        payButton.disabled = true;
        payButton.innerHTML = '<i class="ri-loader-4-line ri-spin" style="animation: spin 1s linear infinite; font-size:1.2rem;"></i> Connecting to UPI Gateway...';
        
        const style = document.createElement('style');
        style.innerHTML = '@keyframes spin { 100% { transform: rotate(360deg); } }';
        document.head.appendChild(style);
    });
</script>

</body>
</html>
