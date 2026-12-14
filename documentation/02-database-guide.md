[← 1. Setup & Testing](01-local-setup-and-testing.md) · [README Hub](../README.md) · **2. Database Guide** · [3. Merchant Config →](03-merchant-configuration.md) · [4. API Docs](04-api-integration.md) · [5. Copy-Paste Code](05-sdk-code-examples.md)

---

# Part 2: Database Setup, Schema & Update Guide

## Quick Jump

- [Create MySQL Database](#create-mysql-database)
- [Run Migrations & Seeders](#run-migrations--seeders)
- [Seeded Accounts](#seeded-accounts)
- [Complete Schema Reference](#complete-schema-reference)
- [Updating, Rolling Back & Resetting](#updating-rolling-back--resetting)

---

## Create MySQL Database

Start **MySQL** in XAMPP (or your system MySQL service) and create the `gateway` database:

```sql
CREATE DATABASE IF NOT EXISTS gateway
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;
```

Or via CLI:

```bash
mysql -u root -e "CREATE DATABASE IF NOT EXISTS gateway CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
```

---

## Run Migrations & Seeders

Run all 15 migrations in `database/migrations/`:

```bash
php artisan migrate
```

Check migration status anytime:

```bash
php artisan migrate:status
```

Seed default `site_settings`, `api_settings`, Admin user, and demo User:

```bash
php artisan db:seed
```

---

## Seeded Accounts

| Role | Mobile (Login ID) | Password | `user_token` | Login OTP (`is_otp`) |
|---|---|---|---|---|
| **Admin** | `12345` | `admin123` | `3b5a65c28184fb285ab2751307c8908c` | `NO` |
| **User** | `9876543210` | `user123` | `88c81a78b6db3f903ce13d65c82a7129` | `YES` |

> **Security Warning:** Change both passwords and rotate `user_token` before deploying publicly.

---

## Complete Schema Reference

### Core Business & Auth Tables

| Table | Purpose | Key Columns |
|---|---|---|
| `users` | Merchants, regular Users, Admins | `id`, `name`, `mobile` (unique), `role` (`VARCHAR(50)` default `'User'`: `User` \| `Merchant` \| `Admin`), `password`, `is_otp` (`YES`/`NO`), `otp`, `otp_expiry`, `whatsapp_alert`, `email_alert`, `email`, `company`, `pan`, `aadhaar`, `pin`, `location`, `user_token` (64-char unique), `telegram_chat_id`, `wallet_balance` (`decimal(12,2)`), `expiry`, `callback_url`, `acc_lock`, `acc_ban` (`off`/`on`), `upi_id`, `instance_id`, `instance_secret`, `*_connected` flags (`phonepe`, `hdfc`, `paytm`, `bharatpe`, `googlepay`, `mobikwik`, `sbi`, `freecharge`, `amazonpay`) |
| `orders` | API & Payment Link orders | `id`, `order_id` (unique), `user_token`, `user_id`, `status` (`PENDING`, `SUCCESS`, `FAILURE`, `EXPIRED`), `amount` (`decimal(12,2)`), `utr`, `customer_name`, `customer_mobile`, `redirect_url`, `remark1`, `remark2`, `gateway_txn`, `method`, `HDFC_TXNID`, `upiLink`, `byteTransactionId`, `paytm_txn_ref`, `user_mode`, `create_date` |
| `reports` | Gateway transaction logs | `transactionId`, `status`, `order_id`, `vpa`, `paymentApp`, `amount`, `user_token`, `UTR`, `mobile`, `merchantTransactionId` (unique), `transactionNote`, `user_id` |
| `settlement` | Merchant withdrawal requests | `id`, `userid` (FK -> `users.id`), `amount`, `utr_no`, `status` (`0`=Pending, `1`=Success, `2`=Rejected), `remark` |

### Platform Configuration Tables

| Table | Purpose | Key Columns |
|---|---|---|
| `site_settings` | Branding, SEO & media paths | `brand_name`, `seo_title`, `seo_description`, `logo_url`, `favicon_url`, `site_link`, `whatsapp_number`, `copyright_text` |
| `api_settings` | OTP / SMTP / Telegram settings | `whatsapp_api_url`, `sender_id`, `api_key`, `sender_email`, `smtp_host`, `smtp_port`, `smtp_username`, `smtp_password`, `smtp_encryption`, `telegram_bot_token` |

*(At boot, `AppServiceProvider` overrides Laravel's `mail.mailers.smtp.*` config dynamically using `api_settings` whenever `smtp_host` is configured.)*

### Gateway Token & Auxiliary Tables

| Table | Purpose |
|---|---|
| `phonepe_tokens` | Active PhonePe tokens (`user_id`, `user_token`, `phoneNumber`, `userId`, `token`, `refreshToken`, `device_data`, `status`) |
| `bharatpe_tokens` | BharatPe session cookie/token & `merchantId` / `Upiid` |
| `paytm_tokens` | Paytm `MID`, `Upiid`, `phoneNumber`, `status` |
| `googlepay_tokens` | Google Pay `Instance_Id`, `Upiid`, `status` |
| `googlepay_transactions` | Synced GPay UTR/amount/timestamp records |
| `hdfc` | HDFC `number`, `seassion`, `device_id`, `pin`, `upi_hdfc`, `tidlist`, `status` |
| `mobikwik_token` | Mobikwik `Authorization`, `merchant_upi`, `status` |
| `sbi_token` | SBI `merchant_username`, `merchant_session`, `merchant_csrftoken`, `merchant_token`, `merchant_upi` |
| `freecharge_token` | Freecharge `app_fc`, `Upiid`, `status` |
| `payment_links` | Custom payment link token mapping (`link_token`, `order_id`) |
| `callback_report` | Outgoing/incoming callback logs (`order_id`, `request_url`, `response`, `user_token`) |
| `store_id` | PhonePe store metadata (`unitId`, `roleName`, `groupValue`, `groupId`) |
| `personal_access_tokens` | Laravel Sanctum personal access tokens |
| `roles`, `permissions`, `model_has_roles`, `model_has_permissions`, `role_has_permissions` | Spatie permission tables |
| `cache`, `cache_locks`, `jobs`, `job_batches`, `failed_jobs` | Laravel cache and queue tables |

---

## Updating, Rolling Back & Resetting

- **After `git pull`:**
  ```bash
  composer install
  php artisan migrate
  php artisan optimize:clear
  ```
- **Add a new column or table:**
  ```bash
  php artisan make:migration add_my_field_to_orders_table
  php artisan migrate
  ```
- **Rollback last batch:**
  ```bash
  php artisan migrate:rollback --step=1
  ```
- **Fresh wipe & re-seed (LOCAL DEV ONLY — erases all data):**
  ```bash
  php artisan migrate:fresh --seed
  ```
- **Upgrading from Legacy SQL (`_legacy/sunpay.sql`):** Do **not** import `_legacy/sunpay.sql` directly over Laravel tables. Run `php artisan migrate` on a clean `gateway` database so foreign keys, `wallet_balance`, `telegram_chat_id`, `VARCHAR(50)` `role`, and Sanctum tables are created properly.

---

[← 1. Setup & Testing](01-local-setup-and-testing.md) · [README Hub](../README.md) · [Next: Merchant Config →](03-merchant-configuration.md)
