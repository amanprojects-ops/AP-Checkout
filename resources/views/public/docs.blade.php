@extends('layouts.public')

@section('title', 'Developer API Documentation | ' . ($siteSettings->brand_name ?? 'UPI Gateway'))

@push('styles')
<style>
    .docs-shell {
        padding: 40px 0 32px;
        display: grid;
        grid-template-columns: 260px minmax(0, 1fr);
        gap: 32px;
        align-items: start;
    }

    .docs-sidebar {
        position: sticky;
        top: 90px;
        background: var(--bg-surface);
        border: 1px solid var(--border-subtle);
        border-radius: var(--radius-lg);
        padding: 18px;
    }

    .docs-sidebar-title {
        font-size: 0.75rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.08em;
        color: var(--text-muted);
        margin-bottom: 12px;
        padding: 0 10px;
    }

    .docs-toc {
        list-style: none;
        display: flex;
        flex-direction: column;
        gap: 4px;
    }

    .docs-toc a {
        display: block;
        padding: 8px 10px;
        border-radius: 8px;
        font-size: 0.88rem;
        color: var(--text-secondary);
        transition: background-color 0.15s ease, color 0.15s ease;
    }

    .docs-toc a:hover {
        background: rgba(129, 140, 248, 0.14);
        color: #ffffff;
    }

    .docs-content {
        display: flex;
        flex-direction: column;
        gap: 28px;
        min-width: 0;
    }

    .docs-hero {
        background: linear-gradient(135deg, rgba(79, 70, 229, 0.18), rgba(15, 23, 42, 0.95));
        border: 1px solid var(--border-strong);
        border-radius: var(--radius-lg);
        padding: 28px;
    }

    .docs-hero h1 {
        font-size: clamp(1.7rem, 2.8vw, 2.3rem);
        font-weight: 800;
        margin: 12px 0 10px;
        letter-spacing: -0.02em;
    }

    .docs-hero p {
        color: var(--text-secondary);
        max-width: 68ch;
        margin-bottom: 18px;
    }

    .base-url-box {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        background: var(--bg-code);
        border: 1px solid var(--border-subtle);
        border-radius: var(--radius-md);
        padding: 12px 14px;
    }

    .docs-section {
        background: var(--bg-surface);
        border: 1px solid var(--border-subtle);
        border-radius: var(--radius-lg);
        padding: 26px;
        scroll-margin-top: 88px;
    }

    .docs-section h2 {
        font-size: 1.35rem;
        font-weight: 700;
        color: var(--text-primary);
        margin-bottom: 8px;
    }

    .docs-section h3 {
        font-size: 1rem;
        font-weight: 700;
        color: var(--text-primary);
        margin: 20px 0 10px;
    }

    .docs-lead {
        color: var(--text-secondary);
        font-size: 0.94rem;
        margin-bottom: 16px;
    }

    .endpoint-pill {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 10px;
        background: var(--bg-code);
        border: 1px solid var(--border-subtle);
        border-radius: var(--radius-md);
        padding: 10px 14px;
        margin-bottom: 16px;
    }

    .method-tag {
        background: rgba(16, 185, 129, 0.16);
        color: #6ee7b7;
        border: 1px solid rgba(52, 211, 153, 0.35);
        font-weight: 700;
        font-size: 0.76rem;
        padding: 3px 9px;
        border-radius: 6px;
        letter-spacing: 0.04em;
    }

    .method-tag-get {
        background: rgba(56, 189, 248, 0.16);
        color: #7dd3fc;
        border-color: rgba(56, 189, 248, 0.35);
    }

    .callout {
        border-radius: var(--radius-md);
        padding: 13px 16px;
        font-size: 0.88rem;
        margin: 14px 0;
        border: 1px solid;
        display: flex;
        gap: 10px;
        align-items: flex-start;
    }

    .callout-info {
        background: rgba(56, 189, 248, 0.1);
        border-color: rgba(56, 189, 248, 0.3);
        color: #bae6fd;
    }

    .callout-warn {
        background: rgba(245, 158, 11, 0.1);
        border-color: rgba(251, 191, 36, 0.3);
        color: #fde68a;
    }

    .param-table-wrap {
        overflow-x: auto;
        border: 1px solid var(--border-subtle);
        border-radius: var(--radius-md);
        margin-top: 10px;
    }

    .param-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 0.88rem;
        text-align: left;
    }

    .param-table th {
        background: rgba(255, 255, 255, 0.03);
        color: var(--text-muted);
        font-size: 0.76rem;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        padding: 11px 14px;
        border-bottom: 1px solid var(--border-subtle);
    }

    .param-table td {
        padding: 11px 14px;
        border-bottom: 1px solid rgba(148, 163, 184, 0.12);
        color: var(--text-secondary);
        vertical-align: top;
    }

    .param-table tr:last-child td {
        border-bottom: none;
    }

    .req-badge {
        color: #fda4af;
        background: rgba(244, 63, 94, 0.14);
        border: 1px solid rgba(251, 113, 133, 0.3);
        padding: 2px 7px;
        border-radius: 5px;
        font-size: 0.74rem;
        font-weight: 600;
    }

    .opt-badge {
        color: #cbd5e1;
        background: rgba(148, 163, 184, 0.14);
        border: 1px solid rgba(148, 163, 184, 0.25);
        padding: 2px 7px;
        border-radius: 5px;
        font-size: 0.74rem;
        font-weight: 600;
    }

    .code-card {
        background: var(--bg-code);
        border: 1px solid var(--border-subtle);
        border-radius: var(--radius-md);
        overflow: hidden;
        margin-top: 12px;
    }

    .code-card-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 9px 14px;
        background: rgba(255, 255, 255, 0.03);
        border-bottom: 1px solid var(--border-subtle);
        font-size: 0.8rem;
        color: var(--text-muted);
    }

    .code-pre {
        padding: 16px;
        overflow-x: auto;
        font-family: 'JetBrains Mono', ui-monospace, monospace;
        font-size: 0.82rem;
        line-height: 1.6;
        color: #e2e8f0;
        margin: 0;
    }

    .copy-btn {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 5px 11px;
        border-radius: 6px;
        border: 1px solid var(--border-subtle);
        background: rgba(255, 255, 255, 0.05);
        color: var(--text-primary);
        font-size: 0.78rem;
        font-weight: 600;
        cursor: pointer;
    }

    .copy-btn:hover {
        background: rgba(129, 140, 248, 0.2);
        border-color: var(--border-strong);
    }

    .code-tabs {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-bottom: 14px;
    }

    .code-tab {
        padding: 8px 14px;
        border-radius: 8px;
        border: 1px solid var(--border-subtle);
        background: rgba(255, 255, 255, 0.03);
        color: var(--text-secondary);
        font-size: 0.86rem;
        font-weight: 600;
        cursor: pointer;
    }

    .code-tab[aria-selected="true"] {
        background: var(--brand-primary);
        border-color: var(--brand-primary);
        color: #ffffff;
    }

    .code-panel[hidden] {
        display: none;
    }

    .two-col-code {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 16px;
    }

    @media (max-width: 960px) {
        .docs-shell {
            grid-template-columns: 1fr;
        }
        .docs-sidebar {
            position: static;
        }
        .two-col-code {
            grid-template-columns: 1fr;
        }
    }
</style>
@endpush

@section('content')
@php
    $baseUrl = rtrim(url('/'), '/');
@endphp

<div class="container">
    <div class="docs-shell">
        <aside class="docs-sidebar" aria-label="Documentation sections">
            <div class="docs-sidebar-title">API Reference</div>
            <ul class="docs-toc">
                <li><a href="#authentication">1. Authentication &amp; Rate Limits</a></li>
                <li><a href="#create-order">2. Create Order</a></li>
                <li><a href="#check-order">3. Check &amp; Status API</a></li>
                <li><a href="#payout-api">4. Payout APIs (UPI / Bank)</a></li>
                <li><a href="#hosted-checkout">5. Hosted Payment Link</a></li>
                <li><a href="#webhooks">6. Webhooks &amp; Callbacks</a></li>
                <li><a href="#code-examples">7. Copy-Paste Integration Code</a></li>
            </ul>
        </aside>

        <div class="docs-content">
            <section class="docs-hero">
                <span class="badge-soft badge-soft-indigo">
                    <i class="ri-code-s-slash-line" aria-hidden="true"></i>
                    Public Developer Documentation
                </span>
                <h1>UPI Gateway REST API &amp; SDK Guide</h1>
                <p>
                    Integrate UPI payment collection, order status verification, hosted checkout links, and webhook notifications into any PHP, Laravel, Node.js, Python, or static web application.
                </p>
                <div class="base-url-box">
                    <div>
                        <span style="font-size:0.76rem; color:var(--text-muted); text-transform:uppercase; display:block;">Base URL</span>
                        <code class="mono" id="baseUrlValue" style="color:#c7d2fe; font-size:0.92rem;">{{ $baseUrl }}</code>
                    </div>
                    <button type="button" class="copy-btn" data-copy-target="baseUrlValue" aria-label="Copy Base URL">
                        <i class="ri-file-copy-line" aria-hidden="true"></i> <span>Copy Base URL</span>
                    </button>
                </div>
            </section>

            <!-- 1. Authentication -->
            <section class="docs-section" id="authentication">
                <h2>1. Authentication &amp; Rate Limits</h2>
                <p class="docs-lead">
                    All <code class="mono">/api/*</code> routes are rate-limited to <strong>60 requests per minute</strong> (<code class="mono">throttle:60,1</code>). Two authentication modes are supported:
                </p>

                <div class="param-table-wrap">
                    <table class="param-table">
                        <thead>
                            <tr>
                                <th>Route Prefix</th>
                                <th>Auth Method</th>
                                <th>Recommended Use</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><code class="mono">/api/v1/*</code></td>
                                <td><code class="mono">user_token</code> inside JSON/form body</td>
                                <td>Direct server-to-server integration using your merchant <code class="mono">user_token</code></td>
                            </tr>
                            <tr>
                                <td><code class="mono">/api/payment/*</code>, <code class="mono">/api/payout/*</code>, <code class="mono">/api/user</code></td>
                                <td><code class="mono">Authorization: Bearer &lt;sanctum_token&gt;</code> + <code class="mono">user_token</code> in body</td>
                                <td>Sanctum personal access token integrations</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="callout callout-info">
                    <i class="ri-information-line" aria-hidden="true" style="font-size:1.1rem; margin-top:2px;"></i>
                    <div>
                        Find your <code class="mono">user_token</code> in the merchant dashboard under <strong>API Details</strong> (<code class="mono">/gateway/api-details</code>) or <strong>Profile</strong> (<code class="mono">/profile</code>). Requests fail with HTTP <code class="mono">403</code> if the account is banned or its subscription <code class="mono">expiry</code> date has passed.
                    </div>
                </div>
            </section>

            <!-- 2. Create Order -->
            <section class="docs-section" id="create-order">
                <h2>2. Create Payment Order</h2>
                <p class="docs-lead">Creates a <code class="mono">PENDING</code> order and routes payment initiation to the merchant's connected UPI gateway.</p>

                <div class="endpoint-pill">
                    <span class="method-tag">POST</span>
                    <code class="mono" style="color:var(--text-primary); word-break:break-all;">{{ $baseUrl }}/api/v1/payment/create-order</code>
                </div>

                <div class="param-table-wrap">
                    <table class="param-table">
                        <thead>
                            <tr>
                                <th>Field</th>
                                <th>Status</th>
                                <th>Validation &amp; Description</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><code class="mono">user_token</code></td>
                                <td><span class="req-badge">Required</span></td>
                                <td>Merchant API token matching <code class="mono">users.user_token</code>.</td>
                            </tr>
                            <tr>
                                <td><code class="mono">customer_mobile</code></td>
                                <td><span class="req-badge">Required</span></td>
                                <td>10-digit customer mobile number (<code class="mono">digits:10</code>).</td>
                            </tr>
                            <tr>
                                <td><code class="mono">amount</code></td>
                                <td><span class="req-badge">Required</span></td>
                                <td>Numeric amount between <code class="mono">1</code> and <code class="mono">100000</code>.</td>
                            </tr>
                            <tr>
                                <td><code class="mono">order_id</code></td>
                                <td><span class="req-badge">Required</span></td>
                                <td>Unique order reference string (max 100 chars).</td>
                            </tr>
                            <tr>
                                <td><code class="mono">redirect_url</code></td>
                                <td><span class="req-badge">Required</span></td>
                                <td>Valid URL; also receives server-to-server webhook POST updates.</td>
                            </tr>
                            <tr>
                                <td><code class="mono">route</code></td>
                                <td><span class="req-badge">Required</span></td>
                                <td>One of: <code class="mono">phonePe</code>, <code class="mono">bharatPe</code>, <code class="mono">googlePay</code>, <code class="mono">paytm</code>, <code class="mono">hdfc</code>, <code class="mono">sbi</code>, <code class="mono">mobikwik</code>, <code class="mono">freecharge</code>.</td>
                            </tr>
                            <tr>
                                <td><code class="mono">remark1</code>, <code class="mono">remark2</code></td>
                                <td><span class="opt-badge">Optional</span></td>
                                <td>Custom metadata strings (max 255 chars each).</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="callout callout-warn">
                    <i class="ri-alert-line" aria-hidden="true" style="font-size:1.1rem; margin-top:2px;"></i>
                    <div>
                        Currently <code class="mono">PhonePeService</code> is implemented under <code class="mono">app/Services/Gateways/</code> (requires <code class="mono">phonepe_connected = 'Yes'</code> and an active <code class="mono">phonepe_tokens</code> row). Other route adapters are scaffolded for future gateway wiring.
                    </div>
                </div>

                <div class="two-col-code">
                    <div class="code-card">
                        <div class="code-card-header">
                            <span>Sample Request JSON</span>
                            <button type="button" class="copy-btn" data-copy-target="createReqJson" aria-label="Copy sample create-order request JSON">
                                <i class="ri-file-copy-line" aria-hidden="true"></i> <span>Copy</span>
                            </button>
                        </div>
                        <pre class="code-pre" id="createReqJson">{
  "user_token": "YOUR_USER_TOKEN",
  "customer_mobile": "9876543210",
  "amount": 499,
  "order_id": "ORD_20260916_001",
  "redirect_url": "https://yoursite.com/webhook",
  "route": "phonePe",
  "remark1": "Invoice #104",
  "remark2": "Pro Plan"
}</pre>
                    </div>

                    <div class="code-card">
                        <div class="code-card-header">
                            <span>Sample Responses (200 / 422 / 500)</span>
                            <button type="button" class="copy-btn" data-copy-target="createResJson" aria-label="Copy sample create-order response JSON">
                                <i class="ri-file-copy-line" aria-hidden="true"></i> <span>Copy</span>
                            </button>
                        </div>
                        <pre class="code-pre" id="createResJson">// 200 OK
{
  "status": true,
  "message": "Payment request sent.",
  "order_id": "ORD_20260916_001",
  "upiLink": "https://mercury-uat.phonepe.com/transact/..."
}

// 422 Validation Error
{
  "status": false,
  "message": "The order id has already been taken."
}</pre>
                    </div>
                </div>
            </section>

            <!-- 3. Check & Status -->
            <section class="docs-section" id="check-order">
                <h2>3. Check Order &amp; Detailed Status API</h2>
                <p class="docs-lead">Always query your order status from your backend before marking any purchase as complete.</p>

                <div class="endpoint-pill">
                    <span class="method-tag">POST</span>
                    <code class="mono" style="color:var(--text-primary); word-break:break-all;">{{ $baseUrl }}/api/v1/payment/status</code>
                    <span style="color:var(--text-muted); font-size:0.82rem;">(Also available: <code class="mono">/api/v1/payment/check</code>)</span>
                </div>

                <div class="two-col-code">
                    <div class="code-card">
                        <div class="code-card-header">
                            <span>Request Payload</span>
                            <button type="button" class="copy-btn" data-copy-target="statusReqJson" aria-label="Copy status request JSON">
                                <i class="ri-file-copy-line" aria-hidden="true"></i> <span>Copy</span>
                            </button>
                        </div>
                        <pre class="code-pre" id="statusReqJson">{
  "user_token": "YOUR_USER_TOKEN",
  "order_id": "ORD_20260916_001"
}</pre>
                    </div>

                    <div class="code-card">
                        <div class="code-card-header">
                            <span>Response (200 OK)</span>
                            <button type="button" class="copy-btn" data-copy-target="statusResJson" aria-label="Copy status response JSON">
                                <i class="ri-file-copy-line" aria-hidden="true"></i> <span>Copy</span>
                            </button>
                        </div>
                        <pre class="code-pre" id="statusResJson">{
  "status": true,
  "payment_status": "SUCCESS",
  "order_id": "ORD_20260916_001",
  "amount": "499.00",
  "utr": "425918273645",
  "gateway_txn": "T2609161430001",
  "transaction_id": null,
  "method": "phonePe",
  "created_at": "2026-09-16 14:30:00"
}</pre>
                    </div>
                </div>
            </section>

            <!-- 4. Payout APIs -->
            <section class="docs-section" id="payout-api">
                <h2>4. Payout APIs (UPI &amp; Bank Transfer)</h2>
                <p class="docs-lead">Endpoints for initiating UPI or NEFT/IMPS/RTGS bank payouts and checking payout status.</p>

                <div class="callout callout-warn">
                    <i class="ri-tools-line" aria-hidden="true" style="font-size:1.1rem; margin-top:2px;"></i>
                    <div>
                        <strong>Implementation Note:</strong> <code class="mono">PayoutApiController</code> validates parameters, checks account status, and returns a submission JSON response, while external bank/ByteVIP payout dispatch is marked <code class="mono">TODO</code> in this release.
                    </div>
                </div>

                <div class="param-table-wrap">
                    <table class="param-table">
                        <thead>
                            <tr>
                                <th>Endpoint</th>
                                <th>Required Fields</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><code class="mono">POST /api/v1/payout/upi</code></td>
                                <td><code class="mono">user_token</code>, <code class="mono">upi_id</code>, <code class="mono">amount</code> (1–500000), <code class="mono">name</code>, <code class="mono">payout_id</code>, optional <code class="mono">remark</code></td>
                            </tr>
                            <tr>
                                <td><code class="mono">POST /api/v1/payout/bank</code></td>
                                <td><code class="mono">user_token</code>, <code class="mono">account_no</code>, <code class="mono">ifsc</code> (11 chars), <code class="mono">name</code>, <code class="mono">amount</code>, <code class="mono">payout_id</code>, <code class="mono">transfer_mode</code> (<code class="mono">NEFT</code>|<code class="mono">IMPS</code>|<code class="mono">RTGS</code>)</td>
                            </tr>
                            <tr>
                                <td><code class="mono">POST /api/v1/payout/status</code></td>
                                <td><code class="mono">user_token</code>, <code class="mono">payout_id</code></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </section>

            <!-- 5. Hosted Payment Link -->
            <section class="docs-section" id="hosted-checkout">
                <h2>5. Hosted Payment Link (No-Code Checkout)</h2>
                <p class="docs-lead">Redirect customers directly to the built-in UPI checkout page with optional query prefill parameters:</p>

                <div class="endpoint-pill">
                    <span class="method-tag method-tag-get">GET</span>
                    <code class="mono" style="color:var(--text-primary); word-break:break-all;">{{ $baseUrl }}/pay/{user_token}?amount=499&amp;mobile=9876543210&amp;name=Rahul</code>
                </div>
            </section>

            <!-- 6. Webhooks -->
            <section class="docs-section" id="webhooks">
                <h2>6. Webhooks &amp; Callbacks</h2>
                <p class="docs-lead">
                    Incoming gateway webhooks (CSRF exempt) update order status and increment merchant <code class="mono">wallet_balance</code> on <code class="mono">SUCCESS</code>, then dispatch a JSON <code class="mono">POST</code> notification to the order's <code class="mono">redirect_url</code>:
                </p>

                <div class="code-card">
                    <div class="code-card-header">
                        <span>Outgoing Merchant Webhook Payload</span>
                        <button type="button" class="copy-btn" data-copy-target="webhookPayloadJson" aria-label="Copy webhook payload JSON">
                            <i class="ri-file-copy-line" aria-hidden="true"></i> <span>Copy</span>
                        </button>
                    </div>
                    <pre class="code-pre" id="webhookPayloadJson">{
  "order_id": "ORD_20260916_001",
  "status": "SUCCESS",
  "amount": "499.00",
  "utr": "425918273645",
  "gateway_txn_id": "T2609161430001",
  "remark1": "Invoice #104",
  "remark2": "Pro Plan"
}</pre>
                </div>

                <h3>Gateway Callback URLs (For Provider Dashboards)</h3>
                <ul style="padding-left:20px; color:var(--text-secondary); font-size:0.9rem; line-height:1.8;">
                    <li><code class="mono">POST {{ $baseUrl }}/callback/phonepe</code> — Base64 <code class="mono">response</code> payload</li>
                    <li><code class="mono">POST {{ $baseUrl }}/callback/paytm</code> — <code class="mono">ORDERID</code>, <code class="mono">STATUS</code>, <code class="mono">TXNID</code>, <code class="mono">BANKTXNID</code></li>
                    <li><code class="mono">POST {{ $baseUrl }}/callback/bharatpe</code>, <code class="mono">/callback/googlepay</code>, <code class="mono">/callback/hdfc</code>, <code class="mono">/callback/payout</code></li>
                </ul>
            </section>

            <!-- 7. Ready-Made Copy-Paste Code -->
            <section class="docs-section" id="code-examples">
                <h2>7. Ready-Made Copy &amp; Paste Integration Code</h2>
                <p class="docs-lead">Select your stack below, replace <code class="mono">YOUR_USER_TOKEN</code>, and paste directly into your project.</p>

                <div class="code-tabs" role="tablist" aria-label="Integration language examples">
                    <button type="button" class="code-tab" role="tab" id="tab-curl" aria-selected="true" aria-controls="panel-curl">cURL</button>
                    <button type="button" class="code-tab" role="tab" id="tab-php" aria-selected="false" aria-controls="panel-php">PHP</button>
                    <button type="button" class="code-tab" role="tab" id="tab-laravel" aria-selected="false" aria-controls="panel-laravel">Laravel</button>
                    <button type="button" class="code-tab" role="tab" id="tab-node" aria-selected="false" aria-controls="panel-node">Node.js</button>
                    <button type="button" class="code-tab" role="tab" id="tab-python" aria-selected="false" aria-controls="panel-python">Python</button>
                    <button type="button" class="code-tab" role="tab" id="tab-html" aria-selected="false" aria-controls="panel-html">HTML Link</button>
                </div>

                <!-- cURL -->
                <div class="code-panel" role="tabpanel" id="panel-curl" aria-labelledby="tab-curl">
                    <div class="code-card">
                        <div class="code-card-header">
                            <span>cURL — Create Order &amp; Check Status</span>
                            <button type="button" class="copy-btn" data-copy-target="snippetCurl" aria-label="Copy cURL snippet">
                                <i class="ri-file-copy-line" aria-hidden="true"></i> <span>Copy Code</span>
                            </button>
                        </div>
                        <pre class="code-pre" id="snippetCurl"># 1. Create Order
curl -X POST "{{ $baseUrl }}/api/v1/payment/create-order" \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{
    "user_token": "YOUR_USER_TOKEN",
    "customer_mobile": "9876543210",
    "amount": 499,
    "order_id": "ORD_10001",
    "redirect_url": "https://yoursite.com/payment/webhook",
    "route": "phonePe",
    "remark1": "Invoice #104"
  }'

# 2. Verify Order Status
curl -X POST "{{ $baseUrl }}/api/v1/payment/status" \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{
    "user_token": "YOUR_USER_TOKEN",
    "order_id": "ORD_10001"
  }'</pre>
                    </div>
                </div>

                <!-- PHP -->
                <div class="code-panel" role="tabpanel" id="panel-php" aria-labelledby="tab-php" hidden>
                    <div class="code-card">
                        <div class="code-card-header">
                            <span>Vanilla PHP (cURL) — Create Order + Webhook Verification</span>
                            <button type="button" class="copy-btn" data-copy-target="snippetPhp" aria-label="Copy PHP snippet">
                                <i class="ri-file-copy-line" aria-hidden="true"></i> <span>Copy Code</span>
                            </button>
                        </div>
                        <pre class="code-pre" id="snippetPhp">&lt;?php
$baseUrl   = '{{ $baseUrl }}';
$userToken = 'YOUR_USER_TOKEN';
$orderId   = 'ORD' . time() . rand(100, 999);

function callGateway(string $url, array $payload): array {
    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER =&gt; true,
        CURLOPT_POST           =&gt; true,
        CURLOPT_TIMEOUT        =&gt; 30,
        CURLOPT_HTTPHEADER     =&gt; ['Content-Type: application/json', 'Accept: application/json'],
        CURLOPT_POSTFIELDS     =&gt; json_encode($payload),
    ]);
    $raw = curl_exec($ch);
    curl_close($ch);
    return json_decode($raw, true) ?? ['status' =&gt; false, 'message' =&gt; 'Invalid response'];
}

$res = callGateway($baseUrl . '/api/v1/payment/create-order', [
    'user_token'      =&gt; $userToken,
    'customer_mobile' =&gt; '9876543210',
    'amount'          =&gt; 499.00,
    'order_id'        =&gt; $orderId,
    'redirect_url'    =&gt; 'https://yoursite.com/webhook.php',
    'route'           =&gt; 'phonePe',
    'remark1'         =&gt; 'PHP Checkout',
]);

if (!empty($res['status']) &amp;&amp; !empty($res['upiLink'])) {
    header('Location: ' . $res['upiLink']);
    exit;
}

echo 'Gateway error: ' . ($res['message'] ?? 'Unknown error');
?&gt;</pre>
                    </div>
                </div>

                <!-- Laravel -->
                <div class="code-panel" role="tabpanel" id="panel-laravel" aria-labelledby="tab-laravel" hidden>
                    <div class="code-card">
                        <div class="code-card-header">
                            <span>Laravel Http Client — Controller &amp; Webhook</span>
                            <button type="button" class="copy-btn" data-copy-target="snippetLaravel" aria-label="Copy Laravel snippet">
                                <i class="ri-file-copy-line" aria-hidden="true"></i> <span>Copy Code</span>
                            </button>
                        </div>
                        <pre class="code-pre" id="snippetLaravel">&lt;?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

public function pay(Request $request)
{
    $orderId = 'ORD' . now()-&gt;format('YmdHis') . random_int(100, 999);

    $response = Http::acceptJson()-&gt;timeout(20)-&gt;post('{{ $baseUrl }}/api/v1/payment/create-order', [
        'user_token'      =&gt; config('services.upi_gateway.token'),
        'customer_mobile' =&gt; $request-&gt;input('mobile'),
        'amount'          =&gt; (float) $request-&gt;input('amount'),
        'order_id'        =&gt; $orderId,
        'redirect_url'    =&gt; route('payment.webhook'),
        'route'           =&gt; 'phonePe',
        'remark1'         =&gt; 'Order #' . $orderId,
    ])-&gt;json();

    if (($response['status'] ?? false) &amp;&amp; !empty($response['upiLink'])) {
        return redirect()-&gt;away($response['upiLink']);
    }

    return back()-&gt;with('error', $response['message'] ?? 'Unable to create payment.');
}

public function webhook(Request $request)
{
    $verify = Http::acceptJson()-&gt;post('{{ $baseUrl }}/api/v1/payment/status', [
        'user_token' =&gt; config('services.upi_gateway.token'),
        'order_id'   =&gt; $request-&gt;input('order_id'),
    ])-&gt;json();

    if (($verify['status'] ?? false) &amp;&amp; ($verify['payment_status'] ?? '') === 'SUCCESS') {
        // Mark order paid using $verify['utr']
    }

    return response()-&gt;json(['ok' =&gt; true]);
}</pre>
                    </div>
                </div>

                <!-- Node.js -->
                <div class="code-panel" role="tabpanel" id="panel-node" aria-labelledby="tab-node" hidden>
                    <div class="code-card">
                        <div class="code-card-header">
                            <span>Node.js (fetch, Node 18+) — Create &amp; Verify</span>
                            <button type="button" class="copy-btn" data-copy-target="snippetNode" aria-label="Copy Node.js snippet">
                                <i class="ri-file-copy-line" aria-hidden="true"></i> <span>Copy Code</span>
                            </button>
                        </div>
                        <pre class="code-pre" id="snippetNode">const BASE_URL = '{{ $baseUrl }}';
const USER_TOKEN = 'YOUR_USER_TOKEN';

export async function createPaymentOrder({ orderId, amount, customerMobile, redirectUrl, route = 'phonePe' }) {
  const response = await fetch(`${BASE_URL}/api/v1/payment/create-order`, {
    method: 'POST',
    headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
    body: JSON.stringify({
      user_token: USER_TOKEN,
      customer_mobile: customerMobile,
      amount,
      order_id: orderId,
      redirect_url: redirectUrl,
      route,
    }),
  });
  return response.json();
}

export async function verifyPaymentStatus(orderId) {
  const response = await fetch(`${BASE_URL}/api/v1/payment/status`, {
    method: 'POST',
    headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
    body: JSON.stringify({ user_token: USER_TOKEN, order_id: orderId }),
  });
  return response.json();
}</pre>
                    </div>
                </div>

                <!-- Python -->
                <div class="code-panel" role="tabpanel" id="panel-python" aria-labelledby="tab-python" hidden>
                    <div class="code-card">
                        <div class="code-card-header">
                            <span>Python (requests) — Create Order &amp; Check Status</span>
                            <button type="button" class="copy-btn" data-copy-target="snippetPython" aria-label="Copy Python snippet">
                                <i class="ri-file-copy-line" aria-hidden="true"></i> <span>Copy Code</span>
                            </button>
                        </div>
                        <pre class="code-pre" id="snippetPython">import time
import requests

BASE_URL = "{{ $baseUrl }}"
USER_TOKEN = "YOUR_USER_TOKEN"

order_id = f"ORD_{int(time.time())}"
create_resp = requests.post(
    f"{BASE_URL}/api/v1/payment/create-order",
    json={
        "user_token": USER_TOKEN,
        "customer_mobile": "9876543210",
        "amount": 499,
        "order_id": order_id,
        "redirect_url": "https://yoursite.com/webhook",
        "route": "phonePe",
    },
    headers={"Accept": "application/json"},
    timeout=20,
).json()
print("Create:", create_resp)

status_resp = requests.post(
    f"{BASE_URL}/api/v1/payment/status",
    json={"user_token": USER_TOKEN, "order_id": order_id},
    headers={"Accept": "application/json"},
    timeout=15,
).json()
print("Status:", status_resp)</pre>
                    </div>
                </div>

                <!-- HTML Hosted Checkout -->
                <div class="code-panel" role="tabpanel" id="panel-html" aria-labelledby="tab-html" hidden>
                    <div class="code-card">
                        <div class="code-card-header">
                            <span>HTML — Direct Hosted Checkout Button</span>
                            <button type="button" class="copy-btn" data-copy-target="snippetHtml" aria-label="Copy HTML button snippet">
                                <i class="ri-file-copy-line" aria-hidden="true"></i> <span>Copy Code</span>
                            </button>
                        </div>
                        <pre class="code-pre" id="snippetHtml">&lt;a
  href="{{ $baseUrl }}/pay/YOUR_USER_TOKEN?amount=499&amp;mobile=9876543210&amp;name=Customer"
  style="display:inline-block;padding:12px 24px;background:#4f46e5;color:#ffffff;text-decoration:none;border-radius:8px;font-weight:600;"
&gt;
  Pay ₹499 via UPI
&lt;/a&gt;</pre>
                    </div>
                </div>
            </section>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    (function () {
        // Accessible tab switching with arrow key support
        const tabs = Array.from(document.querySelectorAll('.code-tab'));
        const panels = Array.from(document.querySelectorAll('.code-panel'));

        function activateTab(tab) {
            const targetId = tab.getAttribute('aria-controls');
            tabs.forEach((t) => t.setAttribute('aria-selected', t === tab ? 'true' : 'false'));
            panels.forEach((p) => {
                if (p.id === targetId) {
                    p.removeAttribute('hidden');
                } else {
                    p.setAttribute('hidden', '');
                }
            });
        }

        tabs.forEach((tab, index) => {
            tab.addEventListener('click', () => activateTab(tab));
            tab.addEventListener('keydown', (e) => {
                if (e.key === 'ArrowRight') {
                    e.preventDefault();
                    const next = tabs[(index + 1) % tabs.length];
                    activateTab(next);
                    next.focus();
                } else if (e.key === 'ArrowLeft') {
                    e.preventDefault();
                    const prev = tabs[(index - 1 + tabs.length) % tabs.length];
                    activateTab(prev);
                    prev.focus();
                }
            });
        });

        // Copy buttons with Clipboard API + textarea fallback
        document.querySelectorAll('[data-copy-target]').forEach((btn) => {
            btn.addEventListener('click', async function () {
                const target = document.getElementById(this.getAttribute('data-copy-target'));
                if (!target) return;
                const text = target.textContent;

                try {
                    if (navigator.clipboard && window.isSecureContext) {
                        await navigator.clipboard.writeText(text);
                    } else {
                        const ta = document.createElement('textarea');
                        ta.value = text;
                        ta.style.position = 'fixed';
                        ta.style.opacity = '0';
                        document.body.appendChild(ta);
                        ta.select();
                        document.execCommand('copy');
                        document.body.removeChild(ta);
                    }
                    const label = this.querySelector('span');
                    if (label) {
                        const original = label.textContent;
                        label.textContent = 'Copied!';
                        setTimeout(() => { label.textContent = original; }, 1800);
                    }
                } catch (_) {
                    // Ignore clipboard permission errors silently
                }
            });
        });
    })();
</script>
@endpush
