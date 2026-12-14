[← 4. API Docs](04-api-integration.md) · [README Hub](../README.md) · **5. Copy-Paste Code**

---

# Part 5: Ready-Made Copy & Paste Integration Code

Replace `http://127.0.0.1:8000` with your `BASE_URL` and `YOUR_USER_TOKEN` with your merchant token from `/gateway/api-details` or `/profile`.

## Quick Jump

- [1. cURL](#1-curl)
- [2. Plain PHP (Client + Webhook)](#2-plain-php-client--webhook)
- [3. Laravel (`Http` Facade)](#3-laravel-http-facade)
- [4. Node.js (`fetch` + Express)](#4-nodejs-fetch--express)
- [5. Python (`requests`)](#5-python-requests)
- [6. HTML Hosted Checkout Button](#6-html-hosted-checkout-button)

---

## 1. cURL

**Create Order:**

```bash
curl -X POST "http://127.0.0.1:8000/api/v1/payment/create-order" \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{
    "user_token": "YOUR_USER_TOKEN",
    "customer_mobile": "9876543210",
    "amount": 499,
    "order_id": "ORD_10001",
    "redirect_url": "https://yoursite.com/payment/webhook",
    "route": "phonePe",
    "remark1": "Order #10001",
    "remark2": "Web Checkout"
  }'
```

**Check Order Status:**

```bash
curl -X POST "http://127.0.0.1:8000/api/v1/payment/status" \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{
    "user_token": "YOUR_USER_TOKEN",
    "order_id": "ORD_10001"
  }'
```

**UPI Payout:**

```bash
curl -X POST "http://127.0.0.1:8000/api/v1/payout/upi" \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{
    "user_token": "YOUR_USER_TOKEN",
    "upi_id": "9876543210@ybl",
    "amount": 250,
    "name": "Rahul Sharma",
    "payout_id": "PAYOUT_10001",
    "remark": "Vendor Settlement"
  }'
```

---

## 2. Plain PHP (Client + Webhook)

Save as `UpiGatewayClient.php`:

```php
<?php

class UpiGatewayClient
{
    public function __construct(
        private string $baseUrl,
        private string $userToken
    ) {
        $this->baseUrl = rtrim($baseUrl, '/');
    }

    public function createOrder(array $params): array
    {
        return $this->post('/api/v1/payment/create-order', array_merge($params, [
            'user_token' => $this->userToken,
        ]));
    }

    public function getOrderStatus(string $orderId): array
    {
        return $this->post('/api/v1/payment/status', [
            'user_token' => $this->userToken,
            'order_id'   => $orderId,
        ]);
    }

    public function sendUpiPayout(array $params): array
    {
        return $this->post('/api/v1/payout/upi', array_merge($params, [
            'user_token' => $this->userToken,
        ]));
    }

    private function post(string $endpoint, array $payload): array
    {
        $ch = curl_init($this->baseUrl . $endpoint);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST           => true,
            CURLOPT_TIMEOUT        => 30,
            CURLOPT_HTTPHEADER     => [
                'Content-Type: application/json',
                'Accept: application/json',
            ],
            CURLOPT_POSTFIELDS     => json_encode($payload),
        ]);

        $raw  = curl_exec($ch);
        $err  = curl_error($ch);
        $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($err) {
            return ['status' => false, 'http_code' => $code, 'message' => $err];
        }

        $decoded = json_decode($raw, true);
        return is_array($decoded) ? $decoded : ['status' => false, 'http_code' => $code, 'raw' => $raw];
    }
}

// Create order and redirect customer
$gateway = new UpiGatewayClient('http://127.0.0.1:8000', 'YOUR_USER_TOKEN');
$orderId = 'ORD' . time() . rand(100, 999);

$res = $gateway->createOrder([
    'customer_mobile' => '9876543210',
    'amount'          => 499.00,
    'order_id'        => $orderId,
    'redirect_url'    => 'https://yoursite.com/payment-webhook.php',
    'route'           => 'phonePe',
    'remark1'         => 'Invoice #42',
    'remark2'         => 'Pro Plan',
]);

if (!empty($res['status']) && !empty($res['upiLink'])) {
    header('Location: ' . $res['upiLink']);
    exit;
}

echo 'Error creating payment: ' . ($res['message'] ?? 'Unknown error');
```

**`payment-webhook.php`:**

```php
<?php

require_once __DIR__ . '/UpiGatewayClient.php';

$payload = json_decode(file_get_contents('php://input'), true) ?? $_POST;
$orderId = $payload['order_id'] ?? null;

if (!$orderId) {
    http_response_code(400);
    echo json_encode(['ok' => false, 'error' => 'Missing order_id']);
    exit;
}

$gateway  = new UpiGatewayClient('http://127.0.0.1:8000', 'YOUR_USER_TOKEN');
$verified = $gateway->getOrderStatus($orderId);

if (!empty($verified['status']) && ($verified['payment_status'] ?? '') === 'SUCCESS') {
    // TODO: Mark order paid using $verified['utr'] and $verified['amount']
    http_response_code(200);
    echo json_encode(['ok' => true, 'status' => 'SUCCESS', 'utr' => $verified['utr']]);
    exit;
}

http_response_code(200);
echo json_encode(['ok' => true, 'status' => $verified['payment_status'] ?? 'UNKNOWN']);
```

---

## 3. Laravel (`Http` Facade)

```php
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class MerchantCheckoutController extends Controller
{
    private string $gatewayBase = 'http://127.0.0.1:8000';
    private string $userToken   = 'YOUR_USER_TOKEN';

    public function startPayment(Request $request)
    {
        $orderId = 'ORD' . now()->format('YmdHis') . random_int(100, 999);

        $response = Http::acceptJson()
            ->timeout(20)
            ->post("{$this->gatewayBase}/api/v1/payment/create-order", [
                'user_token'      => $this->userToken,
                'customer_mobile' => $request->input('mobile', '9876543210'),
                'amount'          => (float) $request->input('amount', 100),
                'order_id'        => $orderId,
                'redirect_url'    => route('merchant.webhook'),
                'route'           => 'phonePe',
                'remark1'         => 'Laravel Checkout',
            ]);

        $data = $response->json();

        if ($response->successful() && ($data['status'] ?? false) && !empty($data['upiLink'])) {
            return redirect()->away($data['upiLink']);
        }

        return back()->with('error', $data['message'] ?? 'Payment initiation failed.');
    }

    public function handleWebhook(Request $request)
    {
        $orderId = $request->input('order_id');
        if (!$orderId) {
            return response()->json(['ok' => false], 400);
        }

        $verify = Http::acceptJson()->post("{$this->gatewayBase}/api/v1/payment/status", [
            'user_token' => $this->userToken,
            'order_id'   => $orderId,
        ])->json();

        if (($verify['status'] ?? false) && ($verify['payment_status'] ?? '') === 'SUCCESS') {
            // Update your database order record here
        }

        return response()->json(['ok' => true]);
    }
}
```

---

## 4. Node.js (`fetch` + Express)

Requires Node.js 18+:

```javascript
// upiGateway.js
const BASE_URL = process.env.UPI_GATEWAY_URL || 'http://127.0.0.1:8000';
const USER_TOKEN = process.env.UPI_USER_TOKEN || 'YOUR_USER_TOKEN';

export async function createOrder({ orderId, amount, customerMobile, redirectUrl, route = 'phonePe', remark1 = '', remark2 = '' }) {
  const res = await fetch(`${BASE_URL}/api/v1/payment/create-order`, {
    method: 'POST',
    headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
    body: JSON.stringify({
      user_token: USER_TOKEN,
      customer_mobile: customerMobile,
      amount,
      order_id: orderId,
      redirect_url: redirectUrl,
      route,
      remark1,
      remark2,
    }),
  });
  return res.json();
}

export async function checkOrderStatus(orderId) {
  const res = await fetch(`${BASE_URL}/api/v1/payment/status`, {
    method: 'POST',
    headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
    body: JSON.stringify({ user_token: USER_TOKEN, order_id: orderId }),
  });
  return res.json();
}
```

```javascript
// Express webhook listener
import express from 'express';
import { checkOrderStatus } from './upiGateway.js';

const app = express();
app.use(express.json());

app.post('/api/upi-webhook', async (req, res) => {
  const { order_id: orderId } = req.body;
  if (!orderId) return res.status(400).json({ ok: false });

  const verified = await checkOrderStatus(orderId);
  if (verified.status && verified.payment_status === 'SUCCESS') {
    console.log(`Order ${orderId} paid! UTR=${verified.utr}, Amount=${verified.amount}`);
  }

  return res.json({ ok: true });
});

app.listen(3000, () => console.log('Webhook listener running on port 3000'));
```

---

## 5. Python (`requests`)

```python
import time
import requests

BASE_URL = "http://127.0.0.1:8000"
USER_TOKEN = "YOUR_USER_TOKEN"

def create_order(amount: float, customer_mobile: str, redirect_url: str, route: str = "phonePe") -> dict:
    order_id = f"ORD_{int(time.time())}"
    resp = requests.post(
        f"{BASE_URL}/api/v1/payment/create-order",
        json={
            "user_token": USER_TOKEN,
            "customer_mobile": customer_mobile,
            "amount": amount,
            "order_id": order_id,
            "redirect_url": redirect_url,
            "route": route,
            "remark1": "Python SDK",
        },
        headers={"Accept": "application/json"},
        timeout=20,
    )
    return resp.json()

def check_order_status(order_id: str) -> dict:
    resp = requests.post(
        f"{BASE_URL}/api/v1/payment/status",
        json={"user_token": USER_TOKEN, "order_id": order_id},
        headers={"Accept": "application/json"},
        timeout=15,
    )
    return resp.json()

if __name__ == "__main__":
    print(create_order(199.0, "9876543210", "https://yoursite.com/webhook"))
```

---

## 6. HTML Hosted Checkout Button

```html
<a
  href="http://127.0.0.1:8000/pay/YOUR_USER_TOKEN?amount=499&mobile=9876543210&name=Customer"
  style="display:inline-block;padding:12px 24px;background:#4f46e5;color:#fff;text-decoration:none;border-radius:8px;font-weight:600;"
>
  Pay ₹499 via UPI
</a>
```

---

[← 4. API Docs](04-api-integration.md) · [README Hub](../README.md)
