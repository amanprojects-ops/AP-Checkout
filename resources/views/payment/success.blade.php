<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Status | UPI Gateway</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.3.0/fonts/remixicon.css" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Inter', sans-serif;
            background: #f3f4f6;
            min-height: 100vh; display: flex; align-items: center; justify-content: center;
            padding: 20px; color: #1f2937;
        }
        .status-card {
            background: #ffffff; width: 100%; max-width: 400px;
            border-radius: 24px; box-shadow: 0 20px 40px rgba(0,0,0,0.08);
            text-align: center; padding: 40px 30px;
        }
        .icon-circle {
            width: 80px; height: 80px; border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 24px; font-size: 2.5rem;
        }
        .icon-success { background: #d1fae5; color: #10b981; }
        .icon-pending { background: #fef3c7; color: #f59e0b; }
        .icon-failed  { background: #fee2e2; color: #ef4444; }
        
        .status-title { font-size: 1.5rem; font-weight: 700; margin-bottom: 8px; }
        .status-amount { font-size: 2rem; font-weight: 800; color: #111827; margin-bottom: 24px; }
        
        .details-list { text-align: left; background: #f9fafb; border-radius: 12px; padding: 16px; margin-bottom: 24px; }
        .detail-item { display: flex; justify-content: space-between; margin-bottom: 12px; font-size: 0.85rem; }
        .detail-item:last-child { margin-bottom: 0; }
        .detail-label { color: #6b7280; font-weight: 500; }
        .detail-value { font-weight: 600; color: #111827; }
        
        .btn-home {
            display: block; width: 100%; background: #111827; color: white;
            border: none; border-radius: 12px; padding: 14px;
            font-size: 1rem; font-weight: 600; text-decoration: none;
            transition: all 0.2s;
        }
        .btn-home:hover { background: #1f2937; }
    </style>
</head>
<body>

<div class="status-card">
    @if($order->status === 'SUCCESS')
        <div class="icon-circle icon-success"><i class="ri-check-line"></i></div>
        <div class="status-title text-success">Payment Successful!</div>
    @elseif($order->status === 'PENDING')
        <div class="icon-circle icon-pending"><i class="ri-time-line"></i></div>
        <div class="status-title text-warning">Payment Pending</div>
    @else
        <div class="icon-circle icon-failed"><i class="ri-close-line"></i></div>
        <div class="status-title text-danger">Payment Failed</div>
    @endif
    
    <div class="status-amount">₹{{ number_format($order->amount, 2) }}</div>
    
    <div class="details-list">
        <div class="detail-item">
            <span class="detail-label">Order ID</span>
            <span class="detail-value">{{ $order->order_id }}</span>
        </div>
        <div class="detail-item">
            <span class="detail-label">Date & Time</span>
            <span class="detail-value">{{ $order->create_date ? $order->create_date->format('d M Y, h:i A') : 'N/A' }}</span>
        </div>
        @if($order->utr)
        <div class="detail-item">
            <span class="detail-label">Bank UTR</span>
            <span class="detail-value">{{ $order->utr }}</span>
        </div>
        @endif
        <div class="detail-item">
            <span class="detail-label">Gateway</span>
            <span class="detail-value">{{ ucfirst($order->method) }}</span>
        </div>
    </div>
    
    <button onclick="window.print()" class="btn-home" style="background:#f3f4f6; color:#4b5563; border:1px solid #e5e7eb; margin-bottom:12px;">
        <i class="ri-printer-line"></i> Print Receipt
    </button>
</div>

</body>
</html>
