# AP Checkout - New UPI Gateway

Multi-gateway UPI payment orchestration, hosted checkout links (`/pay/{token}`), wallet settlements, and REST APIs built with **Laravel 12** (PHP 8.2+) and **MySQL / MariaDB**.

> **Status Snapshot:** Auth, Merchant/Admin Dashboards, User & Merchant Management, Hosted Checkout + QR, Settlements, System Manager (SEO/Media/SMTP/Telegram), Payment APIs, and `PhonePeService` are implemented. Other gateway adapters in `PaymentRouterService` (`BharatPe`, `GooglePay`, `Paytm`, `HDFC`, `SBI`, `Mobikwik`, `Freecharge`, `ByteVIP`) and live `PayoutApiController` bank/UPI dispatch remain scaffolded / `TODO`.

---

## Quick Access Guide (Multi-Part Docs)

| Part | Topic | Quick Links |
|---|---|---|
| **Part 1** | **Git Download, Local Setup & Testing** | [Setup Steps](documentation/01-local-setup-and-testing.md#step-by-step-local-setup) · [Run & Test](documentation/01-local-setup-and-testing.md#automated-tests-php-artisan-test) · [Troubleshooting](documentation/01-local-setup-and-testing.md#scheduled-jobs--troubleshooting) |
| **Part 2** | **Database Setup, Schema & Updates** | [Create DB & Migrate](documentation/02-database-guide.md#create-mysql-database) · [Schema Tables](documentation/02-database-guide.md#complete-schema-reference) · [Updates & Reset](documentation/02-database-guide.md#updating-rolling-back--resetting) |
| **Part 3** | **Merchant & Platform Configuration** | [Admin & SMTP/Telegram](documentation/03-merchant-configuration.md#platform-admin-setup) · [Merchants](documentation/03-merchant-configuration.md#creating--promoting-merchants) · [Connect Gateways](documentation/03-merchant-configuration.md#connecting-upi-gateways) |
| **Part 4** | **Developer API Documentation** | [Auth](documentation/04-api-integration.md#base-urls-rate-limits--auth) · [Create Order](documentation/04-api-integration.md#1-create-payment-order) · [Order Status](documentation/04-api-integration.md#2-check-order--detailed-status) · [Webhooks](documentation/04-api-integration.md#5-webhooks--callbacks) |
| **Part 5** | **Copy & Paste SDK Code** | [cURL](documentation/05-sdk-code-examples.md#1-curl) · [PHP](documentation/05-sdk-code-examples.md#2-plain-php-client--webhook) · [Laravel](documentation/05-sdk-code-examples.md#3-laravel-http-facade) · [Node.js](documentation/05-sdk-code-examples.md#4-nodejs-fetch--express) · [Python](documentation/05-sdk-code-examples.md#5-python-requests) · [HTML](documentation/05-sdk-code-examples.md#6-html-hosted-checkout-button) |
| **Release** | **Versioning & Changelog** | [VERSION](VERSION) · [CHANGELOG](CHANGELOG.md) · `update-version.bat` / `update-version.sh` |

> **Built-In Public Pages:** Once the app is running, open **`/`** for the public landing page and **`/docs`** for interactive browser API docs with one-click copy buttons.

---

## 60-Second Local Quick Start

```bash
git clone https://github.com/amanprojects-ops/AP-Checkout.git
cd AP-Checkout
composer install
cp .env.example .env
php artisan key:generate
```

Configure MySQL in `.env` (`DB_CONNECTION=mysql`, `DB_DATABASE=gateway`, `DB_USERNAME=root`, `DB_PASSWORD=`, `APP_URL=http://127.0.0.1:8000`), create the `gateway` database in MySQL, then run:

```bash
php artisan migrate --seed
php artisan serve
php artisan test
```

*(Full `.env` and XAMPP Apache details: [Part 1: Local Setup & Testing](documentation/01-local-setup-and-testing.md).)*

---

## Quick Reference: Seeded Accounts & Endpoints

### Seeded Credentials (`DatabaseSeeder`)

| Role | Mobile | Password | `user_token` | Login OTP |
|---|---|---|---|---|
| **Admin** | `12345` | `admin123` | `3b5a65c28184fb285ab2751307c8908c` | `NO` |
| **User** | `9876543210` | `user123` | `88c81a78b6db3f903ce13d65c82a7129` | `YES` |

### Core Endpoints (`60 req/min` rate limit on `/api/*`)

| Purpose | Method & Path | Details |
|---|---|---|
| Public Landing / Docs | `GET /`, `GET /docs` | Standalone public pages |
| Hosted Checkout | `GET /pay/{user_token}` | Supports `?amount=...&mobile=...&name=...` |
| Create Order | `POST /api/v1/payment/create-order` | [Parameters & responses](documentation/04-api-integration.md#1-create-payment-order) |
| Check / Status | `POST /api/v1/payment/status` | [Status reference](documentation/04-api-integration.md#2-check-order--detailed-status) |
| Payouts (UPI / Bank) | `POST /api/v1/payout/upi`, `/bank`, `/status` | [Payout spec](documentation/04-api-integration.md#3-payout-apis-upi--bank) |
| Incoming Callbacks | `POST /callback/{gateway}` | CSRF-exempt webhooks |

---

## License

Built on the Laravel framework (MIT License).
