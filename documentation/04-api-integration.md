[← 3. Merchant Config](03-merchant-configuration.md) · [README Hub](../README.md) · **4. API Docs** · [5. Copy-Paste Code →](05-sdk-code-examples.md)

---

# Part 4: Developer API Integration Documentation

> Tip: You can also view interactive API docs and copy-paste snippets directly in the web app at **`/docs`**!

## Quick Jump

- [Base URLs, Rate Limits & Auth](#base-urls-rate-limits--auth)
- [1. Create Payment Order](#1-create-payment-order)
- [2. Check Order & Detailed Status](#2-check-order--detailed-status)
- [3. Payout APIs (UPI & Bank)](#3-payout-apis-upi--bank)
- [4. Hosted Checkout Link (`/pay/{user_token}`)](#4-hosted-checkout-link-payuser_token)
- [5. Webhooks & Callbacks](#5-webhooks--callbacks)

---

## Base URLs, Rate Limits & Auth

- **Local (`artisan serve`):** `http://127.0.0.1:8000`
- **XAMPP Apache:** `http://localhost/New_UPi_Gateway/public`
- **Production:** `https://your-domain.com`
- **Rate Limit:** `60` requests/minute (`throttle:60,1`) across all `/api/*` endpoints.

### Authentication Modes

| Route Group | Prefix | Auth Mechanism |
|---|---|---|
| **Direct Body Auth (Recommended for quick server calls)** | `/api/v1/*` | `user_token` in JSON/form request body |
| **Sanctum Protected API** | `/api/payment/*`, `/api/payout/*`, `/api/user` | `Authorization: Bearer {sanctum_token}` header **+** `user_token` in request body |

> **Account Checks:** API calls return HTTP `403` if `acc_ban === 'on'`, `acc_lock > 0`, or `users.expiry` is in the past (`Subscription expired.`).

---

## 1. Create Payment Order

Creates a `PENDING` order and routes payment initiation via `PaymentRouterService`.

- **Endpoint (v1):** `POST /api/v1/payment/create-order`
- **Endpoint (Sanctum):** `POST /api/payment/create-order`
- **Headers:** `Content-Type: application/json`, `Accept: application/json`

### Request Parameters

| Field | Type | Required | Validation / Allowed Values |
|---|---|---|---|
| `user_token` | `string` | Yes | Exists in `users.user_token` |
| `customer_mobile` | `string` | Yes | Exactly `10` digits (`digits:10`) |
| `amount` | `number` | Yes | Numeric between `1` and `100000` |
| `order_id` | `string` | Yes | Max `100` chars, unique in `orders.order_id` |
| `redirect_url` | `string` | Yes | Valid URL (`url`); also receives webhook POST callback |
| `route` | `string` | Yes | `phonePe`, `bharatPe`, `googlePay`, `paytm`, `hdfc`, `sbi`, `mobikwik`, `freecharge` |
| `remark1` | `string` | No | Nullable, max `255` chars |
| `remark2` | `string` | No | Nullable, max `255` chars |

### Responses

**`200 OK` (PhonePe success example):**

```json
{
  "status": true,
  "message": "Payment request sent.",
  "order_id": "ORD1760001234",
  "upiLink": "https://mercury-uat.phonepe.com/transact/..."
}
```

**`422 Unprocessable Entity`:**

```json
{
  "status": false,
  "message": "The order id has already been taken."
}
```

**`403 Forbidden`:**

```json
{
  "status": false,
  "message": "Subscription expired."
}
```

**`500 Internal Server Error`:**

```json
{
  "status": false,
  "message": "Payment gateway error. Please try again."
}
```

*(Occurs if the gateway isn't connected, token is inactive/missing, or the gateway adapter isn't implemented yet.)*

---

## 2. Check Order & Detailed Status

### Quick Check

- **Endpoint (v1):** `POST /api/v1/payment/check`
- **Endpoint (Sanctum):** `POST /api/payment/check-order`
- **Body:** `{ "user_token": "...", "order_id": "ORD1760001234" }`

```json
{
  "status": true,
  "order_id": "ORD1760001234",
  "payment_status": "SUCCESS",
  "amount": "499.00",
  "utr": "425918273645",
  "method": "phonePe"
}
```

### Detailed Status

- **Endpoint (v1):** `POST /api/v1/payment/status`
- **Endpoint (Sanctum):** `POST /api/payment/status`
- **Body:** `{ "user_token": "...", "order_id": "ORD1760001234" }`

```json
{
  "status": true,
  "payment_status": "PENDING",
  "order_id": "ORD1760001234",
  "amount": "499.00",
  "utr": null,
  "gateway_txn": null,
  "transaction_id": null,
  "method": "phonePe",
  "created_at": "2026-09-16 14:30:00"
}
```

Possible `payment_status` values: `PENDING`, `SUCCESS`, `FAILURE`, `EXPIRED`. Missing orders return `404` (`{"status": false, "message": "Order not found."}`).

---

## 3. Payout APIs (UPI & Bank)

> **Current Note:** `PayoutApiController` validates input, checks account status, logs the request, and returns a submission response. Live external bank/ByteVIP dispatch is marked `TODO` in `app/Http/Controllers/Api/PayoutApiController.php`.

| Endpoint | Required Fields |
|---|---|
| `POST /api/v1/payout/upi` *(or `/api/payout/upi`)* | `user_token`, `upi_id`, `amount` (`1`–`500000`), `name`, `payout_id`, optional `remark` |
| `POST /api/v1/payout/bank` *(or `/api/payout/bank`)* | `user_token`, `account_no`, `ifsc` (11 chars), `name`, `amount` (`1`–`500000`), `payout_id`, `transfer_mode` (`NEFT` \| `IMPS` \| `RTGS`) |
| `POST /api/v1/payout/status` *(or `/api/payout/status`)* | `user_token`, `payout_id` |

---

## 4. Hosted Checkout Link (`/pay/{user_token}`)

Redirect payers directly to the built-in UPI checkout UI without writing any frontend code:

```text
GET {BASE_URL}/pay/{user_token}?amount=499&mobile=9876543210&name=Rahul%20Sharma
```

Completed flows redirect to `/pay/success/{order_id}`.

---

## 5. Webhooks & Callbacks

### Incoming Gateway Callbacks (CSRF Exempt)

- `POST /callback/phonepe` — Base64 `response` payload (`data.merchantTransactionId`, `code`, `data.providerReferenceId`, `data.transactionId`)
- `POST /callback/paytm` — `ORDERID`, `STATUS=TXN_SUCCESS`, `TXNID`, `BANKTXNID`
- `POST /callback/bharatpe`, `/callback/googlepay`, `/callback/hdfc`, `/callback/payout`

### Outgoing Merchant Notification

When `CallbackController::processCallback()` finalizes an order (and increments `users.wallet_balance` on `SUCCESS`), it sends an HTTP `POST` (`timeout: 5s`) to the order's `redirect_url`:

```json
{
  "order_id": "ORD1760001234",
  "status": "SUCCESS",
  "amount": "499.00",
  "utr": "425918273645",
  "gateway_txn_id": "T2609161430001",
  "remark1": "Invoice #104",
  "remark2": "Plan Pro"
}
```

> **Security Rule:** Always verify any webhook notification by calling `POST /api/v1/payment/status` from your backend before fulfilling orders.

---

[← 3. Merchant Config](03-merchant-configuration.md) · [README Hub](../README.md) · [Next: Copy-Paste Code →](05-sdk-code-examples.md)
