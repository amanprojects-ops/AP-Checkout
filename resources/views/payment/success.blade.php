<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Status | {{ $order->order_id }}</title>
    
    <!-- Google Fonts: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Remix Icons -->
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.3.0/fonts/remixicon.css" rel="stylesheet">

    <style>
        :root {
            color-scheme: dark;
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
                radial-gradient(circle at 20% 20%, rgba(99, 102, 241, 0.18) 0%, transparent 40%),
                radial-gradient(circle at 80% 80%, rgba(16, 185, 129, 0.15) 0%, transparent 40%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px 16px;
            color: var(--text-primary);
        }

        .status-card {
            background: var(--bg-card);
            width: 100%;
            max-width: 440px;
            border-radius: 24px;
            border: 1px solid var(--border);
            backdrop-filter: blur(24px);
            -webkit-backdrop-filter: blur(24px);
            box-shadow: 0 25px 60px -10px rgba(0, 0, 0, 0.6), 0 0 35px rgba(99, 102, 241, 0.12);
            text-align: center;
            padding: 38px 28px;
        }

        .icon-circle {
            width: 84px;
            height: 84px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            font-size: 2.8rem;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.3);
        }

        .icon-success {
            background: rgba(16, 185, 129, 0.18);
            color: #34d399;
            border: 2px solid rgba(16, 185, 129, 0.35);
        }

        .icon-pending {
            background: rgba(245, 158, 11, 0.18);
            color: #fbbf24;
            border: 2px solid rgba(245, 158, 11, 0.35);
        }

        .icon-failed {
            background: rgba(239, 68, 68, 0.18);
            color: #f87171;
            border: 2px solid rgba(239, 68, 68, 0.35);
        }

        .status-title {
            font-size: 1.4rem;
            font-weight: 700;
            margin-bottom: 6px;
        }

        .status-desc {
            font-size: 0.85rem;
            color: var(--text-muted);
            margin-bottom: 22px;
        }

        .status-amount {
            font-size: 2.4rem;
            font-weight: 800;
            color: #ffffff;
            margin-bottom: 24px;
            letter-spacing: -0.02em;
        }

        .details-list {
            text-align: left;
            background: rgba(255, 255, 255, 0.04);
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 16px;
            padding: 18px 20px;
            margin-bottom: 24px;
        }

        .detail-item {
            display: flex;
            justify-content: space-between;
            margin-bottom: 12px;
            font-size: 0.88rem;
        }

        .detail-item:last-child {
            margin-bottom: 0;
        }

        .detail-label {
            color: var(--text-muted);
            font-weight: 500;
        }

        .detail-value {
            font-weight: 600;
            color: #ffffff;
        }

        .actions-group {
            display: flex;
            gap: 10px;
        }

        .btn-action {
            flex: 1;
            padding: 14px;
            border-radius: 12px;
            font-size: 0.92rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
        }

        .btn-print {
            background: rgba(255, 255, 255, 0.08);
            color: #ffffff;
            border: 1px solid rgba(255, 255, 255, 0.15);
        }

        .btn-print:hover {
            background: rgba(255, 255, 255, 0.14);
        }

        .btn-primary-action {
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            color: #ffffff;
            border: none;
            box-shadow: 0 8px 20px rgba(99, 102, 241, 0.35);
        }

        .btn-primary-action:hover {
            filter: brightness(1.1);
            transform: translateY(-1px);
        }

        @media print {
            body {
                background: white !important;
                color: black !important;
            }
            .status-card {
                box-shadow: none !important;
                border: 1px solid #ccc !important;
                color: black !important;
                background: white !important;
            }
            .btn-action {
                display: none !important;
            }
        }
    </style>
</head>
<body>

<div class="status-card">
    @if($order->status === 'SUCCESS')
        <div class="icon-circle icon-success"><i class="ri-check-line"></i></div>
        <div class="status-title" style="color: #34d399;">Payment Successful!</div>
        <div class="status-desc">Your transaction has been processed instantly.</div>
    @elseif($order->status === 'PENDING')
        <div class="icon-circle icon-pending"><i class="ri-time-line"></i></div>
        <div class="status-title" style="color: #fbbf24;">Payment Processing</div>
        <div class="status-desc">Awaiting final confirmation from your UPI bank.</div>
    @else
        <div class="icon-circle icon-failed"><i class="ri-close-line"></i></div>
        <div class="status-title" style="color: #f87171;">Payment Failed</div>
        <div class="status-desc">The transaction was declined or cancelled.</div>
    @endif

    <div class="status-amount">₹{{ number_format($order->amount, 2) }}</div>

    <div class="details-list">
        <div class="detail-item">
            <span class="detail-label">Order ID</span>
            <span class="detail-value">{{ $order->order_id }}</span>
        </div>
        <div class="detail-item">
            <span class="detail-label">Date & Time</span>
            <span class="detail-value">{{ $order->create_date ? $order->create_date->format('d M Y, h:i A') : now()->format('d M Y, h:i A') }}</span>
        </div>
        @if($order->utr)
        <div class="detail-item">
            <span class="detail-label">Bank UTR</span>
            <span class="detail-value" style="color:#a5b4fc;">{{ $order->utr }}</span>
        </div>
        @endif
        <div class="detail-item">
            <span class="detail-label">Payment Method</span>
            <span class="detail-value">{{ ucfirst($order->method) }}</span>
        </div>
        @if($order->customer_mobile)
        <div class="detail-item">
            <span class="detail-label">Customer Mobile</span>
            <span class="detail-value">+91 {{ $order->customer_mobile }}</span>
        </div>
        @endif
    </div>

    <div class="actions-group">
        <button onclick="window.print()" class="btn-action btn-print">
            <i class="ri-printer-line"></i> Print Receipt
        </button>
        <a href="/" class="btn-action btn-primary-action">
            <i class="ri-home-line"></i> Return
        </a>
    </div>
</div>

</body>
</html>
