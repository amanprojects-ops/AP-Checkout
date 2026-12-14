[← README Hub](../README.md) · **1. Setup & Testing** · [2. Database →](02-database-guide.md) · [3. Merchant Config](03-merchant-configuration.md) · [4. API Docs](04-api-integration.md) · [5. Copy-Paste Code](05-sdk-code-examples.md)

---

# Part 1: Git Download, Local Setup & Testing

## Quick Jump

- [Requirements & Packages](#requirements--packages)
- [Step-by-Step Local Setup](#step-by-step-local-setup)
- [Running the App Locally](#running-the-app-locally)
- [Automated Tests (`php artisan test`)](#automated-tests-php-artisan-test)
- [Local Verification Checklist](#local-verification-checklist)
- [Scheduled Jobs & Troubleshooting](#scheduled-jobs--troubleshooting)

---

## Requirements & Packages

- **PHP:** `^8.2` (tested on PHP 8.2.12 with `pdo_mysql`, `openssl`, `mbstring`, `tokenizer`, `xml`, `ctype`, `json`, `gd`/`imagick`)
- **Framework:** Laravel `^12.0`
- **Database:** MySQL 8.0+ or MariaDB 10.4+ (XAMPP supported)
- **Tools:** Composer 2.x, Git, Node.js 18+ & npm (optional — only if rebuilding Vite assets)
- **Core Packages (`composer.json`):**
  - `laravel/sanctum` (`^4.3`) — Bearer token API auth
  - `spatie/laravel-permission` (`^6.25`) — Roles & permissions tables
  - `yajra/laravel-datatables-oracle` (`^12.7`) — Server-side tables
  - `simplesoftwareio/simple-qrcode` (`^4.2`) — Payment link QR generation

---

## Step-by-Step Local Setup

### 1. Clone from Git

For XAMPP on Windows, clone into `htdocs`:

```bash
cd C:\xampp\htdocs
git clone <your-repository-url> New_UPi_Gateway
cd New_UPi_Gateway
```

*(On Linux/macOS, clone into your web root or workspace folder and `cd New_UPi_Gateway`.)*

### 2. Install Dependencies

```bash
composer install
```

### 3. Configure `.env`

```bash
cp .env.example .env
php artisan key:generate
```

*(Windows CMD: `copy .env.example .env`; PowerShell: `Copy-Item .env.example .env`.)*

Update `.env` for local MySQL (`gateway`) and your local server URL:

```dotenv
APP_NAME="UPI Gateway"
APP_ENV=local
APP_DEBUG=true
APP_TIMEZONE="Asia/Kolkata"

# Use http://127.0.0.1:8000 for `php artisan serve`
# Or http://localhost/New_UPi_Gateway/public for XAMPP Apache
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=gateway
DB_USERNAME=root
DB_PASSWORD=

SESSION_DRIVER=file
QUEUE_CONNECTION=sync
CACHE_STORE=file

MAIL_MAILER=log
MAIL_FROM_ADDRESS="noreply@upigateway.local"
MAIL_FROM_NAME="${APP_NAME}"

SANCTUM_STATEFUL_DOMAINS=localhost,127.0.0.1
```

> **Note:** `.env.example` defaults to `DB_CONNECTION=sqlite`. Use `mysql` for local development because migration `2026_09_16_050800_update_role_column_in_users_table.php` uses MySQL-specific `MODIFY COLUMN` SQL.

### 4. Storage Link & (Optional) Frontend Build

```bash
php artisan storage:link
```

Ensure `storage/`, `bootstrap/cache/`, and `public/images/` are writable (System Manager uploads logos and favicons into `public/images/`).

Dashboard/public pages work out of the box via inline CSS and CDNs. Only run Vite if modifying `resources/css/app.css` or `resources/js/app.js`:

```bash
npm install
npm run build
```

Next, create and seed the database using [Part 2: Database Setup & Updates](02-database-guide.md).

---

## Running the App Locally

### Option A — Laravel Built-in Server (Recommended for local & API testing)

```bash
php artisan serve
```

Visit `http://127.0.0.1:8000` (set `APP_URL=http://127.0.0.1:8000` in `.env`).

### Option B — XAMPP Apache

Start **Apache** and **MySQL** in XAMPP Control Panel, then open:

```text
http://localhost/New_UPi_Gateway/public
```

*(Root `.htaccess` and `index.php` also forward `/New_UPi_Gateway/` requests to `public/index.php`.)*

---

## Automated Tests (`php artisan test`)

```bash
php artisan test
# or:
composer test
```

> **Notes on `phpunit.xml`:**
> 1. `phpunit.xml` sets `APP_URL=http://localhost`, `DB_CONNECTION=sqlite`, and `DB_DATABASE=:memory:`.
> 2. Avoid running MySQL-only migration `2026_09_16_050800_update_role_column_in_users_table.php` against SQLite without a driver guard (`DB::getDriverName() === 'mysql'`).

---

## Local Verification Checklist

1. **Public Pages:** Visit `/` (landing page) and `/docs` (public API docs & code snippets).
2. **Admin Login:** Open `/login` with mobile `12345` and password `admin123` -> verify `/dashboard`.
3. **Registration:** Open `/register`, submit 10-digit mobile, unique email, 12-digit Aadhaar, PAN (`ABCDE1234F`), 6-digit PIN, and 8+ char alphanumeric password. Auto-generates `user_token`, `instance_id`, and 3-day `expiry`.
4. **Merchant Promotion:** As Admin, open `/admin/merchants` and click **Make Merchant** on a user.
5. **Hosted Checkout:** Open `/pay/3b5a65c28184fb285ab2751307c8908c` (seeded Admin token) or preview QR inside `/payment-links`.
6. **API Order Test:** Send `POST /api/v1/payment/create-order` (see [Part 4](04-api-integration.md) and [Part 5](05-sdk-code-examples.md)).
7. **Callback Simulation:** `POST /callback/paytm` with `ORDERID`, `STATUS=TXN_SUCCESS`, `TXNID`, `BANKTXNID` -> order turns `SUCCESS` and `users.wallet_balance` increments.

---

## Scheduled Jobs & Troubleshooting

### Artisan Commands (`routes/console.php` & `app/Console/Commands/`)

| Purpose | Command | File |
|---|---|---|
| Expire pending orders (> 1 hr) | `php artisan orders:check-pending` | `CheckPendingOrdersCommand.php` |
| Refresh active HDFC sessions | `php artisan gateway:hdfc-refresh` | `HdfcSessionRefreshCommand.php` |
| Process transactions (scaffold) | `php artisan app:process-transactions-command` | `ProcessTransactionsCommand.php` |
| Settlement batch job (scaffold) | `php artisan app:settlement-command` | `SettlementCommand.php` |
| Callback retry job (scaffold) | `php artisan app:callback-retry-command` | `CallbackRetryCommand.php` |

Run scheduler locally:

```bash
php artisan schedule:work
```

*(Note: `routes/console.php` currently schedules `transactions:process`, `settlement:run`, and `callback:retry`; align those names with the command signatures before production `schedule:run`.)*

### Common Issues

1. **`404` on XAMPP or tests:** Ensure `APP_URL` matches how you serve the app (`http://127.0.0.1:8000` for `artisan serve`), and enable Apache `mod_rewrite` for XAMPP.
2. **`Unknown database 'gateway'`:** Create database `gateway` in MySQL (`phpMyAdmin` -> New -> `gateway`) and run `php artisan migrate --seed`.
3. **`Payment gateway error` on `create-order`:** Check `<gateway>_connected = 'Yes'` on `users` and an `Active` token row (e.g., in `phonepe_tokens`). Non-PhonePe gateway adapters under `app/Services/Gateways/` still need implementation.
4. **OTPs/Emails not arriving:** With `MAIL_MAILER=log`, read `storage/logs/laravel.log`, or configure SMTP in `/admin/system-manager`.

---

[← README Hub](../README.md) · [Next: Database Setup & Schema →](02-database-guide.md)
