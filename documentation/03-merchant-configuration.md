[← 2. Database Guide](02-database-guide.md) · [README Hub](../README.md) · **3. Merchant Config** · [4. API Docs →](04-api-integration.md) · [5. Copy-Paste Code](05-sdk-code-examples.md)

---

# Part 3: Merchant & Platform Configuration

## Quick Jump

- [Platform Admin Setup](#platform-admin-setup)
- [Creating & Promoting Merchants](#creating--promoting-merchants)
- [Connecting UPI Gateways](#connecting-upi-gateways)
- [API Keys & Telegram Binding](#api-keys--telegram-binding)

---

## Platform Admin Setup

Log in as Admin (`12345` / `admin123` on seeded local DB):

1. **Branding & Global Support (`/admin/settings`):**
   - Configure **Brand Name**, **Logo URL**, **Support Email**, **Support Phone**, **System Sender Email**, and **SMS API Key**.
2. **System Manager (`/admin/system-manager`):**
   - **SEO Settings:** `seo_title` and `seo_description` used on public and dashboard layouts.
   - **Logo & Favicon:** Upload `logo` (`jpeg,png,jpg,svg,gif`) and `favicon` (`png,ico`) saved to `public/images/`.
   - **Email SMTP Configuration:** Set `smtp_host`, `smtp_port`, `smtp_username`, `smtp_password`, and `smtp_encryption` (`tls` | `ssl`). Overrides `.env` mail settings dynamically via `AppServiceProvider`.
   - **Global Telegram Bot Setup:** Save your `@BotFather` bot token in `api_settings.telegram_bot_token`.
3. **WhatsApp OTP Settings (`api_settings` table):**
   - `LoginController` reads `whatsapp_api_url`, `api_key`, and `sender_id` when a user has `is_otp = 'YES'` and `whatsapp_alert = 'YES'`.

---

## Creating & Promoting Merchants

1. **Create User/Merchant (`/admin/users/create`):**
   - Set Role to `Merchant` (or `User` / `Admin`) and Status to `Active`.
   - `user_token` and `instance_id` are auto-generated on creation.
2. **Promote Existing Users (`/admin/merchants`):**
   - Filter by role or connected gateway, view wallet balances, and click **Make Merchant** (or **Demote**).
3. **Edit API Mode & Credentials (`/admin/users/{id}/edit`):**
   - Toggle `API Mode` (`Live` vs `Test`), `Status` (`Active` vs `Banned`), and copy the merchant's `user_token` and gateway Instance IDs.

---

## Connecting UPI Gateways

Log in as the merchant and connect gateways from the sidebar:

- `/gateway/phonepe`
- `/gateway/bharatpe`
- `/gateway/googlepay`
- `/gateway/paytm`
- `/gateway/hdfc`
- `/gateway/sbi`
- `/gateway/mobikwik`
- `/gateway/freecharge`

### Important Gateway Routing Notes

- Completing the dashboard OTP flow flips `<gateway>_connected` to `'Yes'` on `users`.
- When routing via `PhonePeService`, `phonepe_tokens` must also have a matching row for that user with `status = 'Active'`, `userId` (Merchant ID / VPA), and `token` (Bearer token).
- Currently `app/Services/Gateways/PhonePeService.php` is the implemented gateway adapter; `BharatPeService`, `GooglePayService`, `PaytmService`, `HdfcService`, `SbiService`, `MobikwikService`, `FreechargeService`, and `ByteVipService` referenced in `PaymentRouterService` still need adapter classes created before live routing.

---

## API Keys & Telegram Binding

- **Merchant API Details (`/gateway/api-details`):** Copy `user_token`, inspect REST endpoints and webhook callback URLs, or jump to public `/docs`.
- **Profile & Notifications (`/profile`):** Check subscription `expiry`, copy `user_token`, update password, and bind `telegram_chat_id`.
- **Payment Links (`/payment-links`):** View and copy your universal checkout URL (`/pay/{user_token}`) and downloadable QR code.
- **Settlements (`/settlements` & `/admin/settlements`):** Merchants request wallet withdrawals (`min: 100`) from `wallet_balance`; Admins approve (with UTR) or reject (automatically refunding `wallet_balance`).

---

[← 2. Database Guide](02-database-guide.md) · [README Hub](../README.md) · [Next: Developer API Docs →](04-api-integration.md)
