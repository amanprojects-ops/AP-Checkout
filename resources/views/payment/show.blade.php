<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Secure Payment | {{ $user->company ?? 'UPI Gateway' }}</title>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- Remix Icons -->
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.3.0/fonts/remixicon.css" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #f3f4f6 0%, #e5e7eb 100%);
            min-height: 100vh;
            display: flex; align-items: center; justify-content: center;
            padding: 20px; color: #1f2937;
        }
        .payment-card {
            background: #ffffff;
            width: 100%; max-width: 440px;
            border-radius: 24px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.08);
            overflow: hidden; position: relative;
        }
        .merchant-header {
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            padding: 30px 24px 40px;
            text-align: center; color: white;
            position: relative;
        }
        .merchant-header::after {
            content: ''; position: absolute;
            bottom: -20px; left: 0; right: 0;
            height: 40px; background: white;
            border-radius: 20px 20px 0 0;
        }
        .merchant-name { font-size: 1.25rem; font-weight: 700; margin-bottom: 4px; }
        .merchant-desc { font-size: 0.85rem; opacity: 0.8; }
        
        .payment-body { padding: 10px 30px 30px; }
        
        .form-group { margin-bottom: 20px; }
        .form-label { display: block; font-size: 0.85rem; font-weight: 600; color: #4b5563; margin-bottom: 8px; text-transform: uppercase; letter-spacing: 0.05em; }
        
        .form-control {
            width: 100%; padding: 14px 16px;
            background: #f9fafb; border: 1px solid #e5e7eb;
            border-radius: 12px; font-size: 1rem; color: #111827;
            transition: all 0.2s;
        }
        .form-control:focus {
            outline: none; border-color: #6366f1; background: #fff;
            box-shadow: 0 0 0 4px rgba(99,102,241,0.1);
        }
        .amount-input { font-size: 1.5rem; font-weight: 700; color: #111827; }
        
        .payment-methods {
            display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-top: 10px;
        }
        .method-label {
            display: flex; flex-direction: column; align-items: center; justify-content: center;
            background: #f9fafb; border: 2px solid #e5e7eb;
            border-radius: 12px; padding: 16px 10px; cursor: pointer;
            transition: all 0.2s;
        }
        .method-label:hover { border-color: #c7d2fe; background: #e0e7ff; }
        .method-radio:checked + .method-label {
            border-color: #6366f1; background: #e0e7ff;
        }
        .method-radio { display: none; }
        .method-icon { font-size: 1.5rem; margin-bottom: 4px; color: #4f46e5; }
        .method-name { font-size: 0.75rem; font-weight: 600; color: #374151; }

        .btn-pay {
            width: 100%; background: #111827; color: white;
            border: none; border-radius: 12px;
            padding: 16px; font-size: 1.05rem; font-weight: 600;
            cursor: pointer; transition: all 0.2s;
            margin-top: 24px; display: flex; align-items: center; justify-content: center; gap: 8px;
        }
        .btn-pay:hover { background: #1f2937; transform: translateY(-2px); box-shadow: 0 10px 20px rgba(0,0,0,0.1); }
        .btn-pay:active { transform: translateY(0); }

        .secure-badge {
            text-align: center; margin-top: 20px;
            font-size: 0.75rem; color: #6b7280; font-weight: 500;
            display: flex; align-items: center; justify-content: center; gap: 6px;
        }
    </style>
</head>
<body>

<div class="payment-card">
    <div class="merchant-header">
        <div class="merchant-name">{{ $user->company ?? 'Merchant' }}</div>
        <div class="merchant-desc">Secure Payment Checkout</div>
    </div>
    
    <div class="payment-body">
        @if(session('error'))
            <div style="background: #fee2e2; color: #b91c1c; padding: 12px; border-radius: 8px; font-size: 0.85rem; margin-bottom: 20px; border: 1px solid #fca5a5;">
                {{ session('error') }}
            </div>
        @endif

        <form method="POST" action="{{ route('payment.process', ['token' => $token]) }}" id="payForm">
            @csrf
            
            <div class="form-group">
                <label class="form-label">Amount (₹) *</label>
                <input type="number" step="0.01" name="amount" class="form-control amount-input" required placeholder="0.00">
            </div>
            
            <div class="form-group">
                <label class="form-label">Mobile Number *</label>
                <input type="tel" name="mobile" class="form-control" required placeholder="10-digit number" maxlength="10" oninput="this.value=this.value.replace(/[^0-9]/g,'').slice(0,10)">
            </div>
            
            <div class="form-group">
                <label class="form-label">Full Name (Optional)</label>
                <input type="text" name="name" class="form-control" placeholder="John Doe">
            </div>
            
            <div class="form-group">
                <label class="form-label">Select Payment Method *</label>
                <div class="payment-methods">
                    @if($user->phonepe_connected == 'Yes')
                    <label>
                        <input type="radio" name="route" value="phonePe" class="method-radio" required>
                        <div class="method-label">
                            <i class="ri-smartphone-line method-icon"></i>
                            <span class="method-name">PhonePe</span>
                        </div>
                    </label>
                    @endif
                    @if($user->paytm_connected == 'Yes')
                    <label>
                        <input type="radio" name="route" value="paytm" class="method-radio" required>
                        <div class="method-label">
                            <i class="ri-secure-payment-line method-icon" style="color: #00baf2;"></i>
                            <span class="method-name">Paytm</span>
                        </div>
                    </label>
                    @endif
                    @if($user->googlepay_connected == 'Yes')
                    <label>
                        <input type="radio" name="route" value="googlePay" class="method-radio" required>
                        <div class="method-label">
                            <i class="ri-google-line method-icon" style="color: #ea4335;"></i>
                            <span class="method-name">Google Pay</span>
                        </div>
                    </label>
                    @endif
                    @if($user->bharatpe_connected == 'Yes')
                    <label>
                        <input type="radio" name="route" value="bharatPe" class="method-radio" required>
                        <div class="method-label">
                            <i class="ri-bank-card-line method-icon" style="color: #00baf2;"></i>
                            <span class="method-name">BharatPe</span>
                        </div>
                    </label>
                    @endif
                </div>
            </div>

            <button type="submit" class="btn-pay" id="payBtn">
                Proceed to Pay <i class="ri-arrow-right-line"></i>
            </button>
            
            <div class="secure-badge">
                <i class="ri-lock-2-line"></i> 100% Secure & Encrypted Payments
            </div>
        </form>
    </div>
</div>

<script>
document.getElementById('payForm').addEventListener('submit', function(e) {
    const btn = document.getElementById('payBtn');
    btn.innerHTML = '<i class="ri-loader-4-line" style="animation: spin 1s linear infinite;"></i> Processing...';
    btn.disabled = true;
    
    // Add simple spin animation via inline style inject for loader
    const style = document.createElement('style');
    style.innerHTML = '@keyframes spin { 100% { transform: rotate(360deg); } }';
    document.head.appendChild(style);
});
</script>
</body>
</html>
