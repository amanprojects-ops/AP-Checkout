# Changelog

All notable changes to **AP Checkout - New UPI Gateway** are documented in this file.

## [v1.0.0] - 2026-12-14

### Added
- Separate public landing page (`/`) via `PublicPageController` and `layouts/public.blade.php`.
- Public developer API documentation page (`/docs`) with parameter tables and copy-paste snippets (cURL, PHP, Laravel, Node.js, Python, HTML).
- Merchant management dashboard (`admin/merchants/index.blade.php`), role filtering, and promote/demote endpoints in `UserController`.
- `Merchant` role support across user management views and migration `2026_09_16_050800_update_role_column_in_users_table.php`.
- Modular documentation hub in `README.md` with 5 quick-access guides under `documentation/`.
- Automated semantic version bump, git tag, and release scripts (`update-version.bat` and `update-version.sh`).
- Feature tests for public landing and API docs pages (`tests/Feature/PublicPagesTest.php`).

### Changed
- Redesigned public UPI payment checkout (`payment/show.blade.php`) and printable status receipt (`payment/success.blade.php`) in dark glassmorphism theme.
- Improved dark theme form controls, select dropdown contrast, DataTables, and modal styling in `layouts/app.blade.php` and admin/payout views.
- Fixed `PaymentLinkController` to pass `siteSettings` and fall back to `upiLink` redirect URLs.
- Set `APP_URL=http://localhost` in `phpunit.xml` for consistent feature testing.
