# Al Bariq Oud & Bokhour — Standalone Store Owner Panel (`/panel/`)

This folder contains the standalone PHP + PWA store owner panel for **Al Bariq Oud & Bokhour (`https://albariq.ae`)**, completely independent from WordPress `wp-admin`.

## Files
- `index.php` — Responsive RTL/LTR dashboard UI (Arabic + English, PWA-ready, Chart.js analytics, animated service cards, bilingual product editor with direct image upload, Quiqup 4×6" thermal waybill printing, WhatsApp confirmations, Paymennt/Quiqup/WhatsApp API settings modals).
- `api.php` — Secure PHP backend proxy for WooCommerce REST API v3 (separate login, bcrypt `password_hash`, CSRF protection, brute-force lockout, image uploads, catalog import/media sync, JSON backup export).
- `config.example.php` — Copy to `config.php` on deployment and configure `WC_STORE_URL` (never commit real secrets or `data.json`).
- `.htaccess` — Protects `config.php` & `data.json` and enforces `Cache-Control: no-store`.
- `manifest.webmanifest` & `sw.js` — Standalone installable PWA app (`Al Bariq`) for iOS & Android.

## Migration / Hostinger Backup
- Full secret-free catalog backup (9 categories + 60 products with real WebP images and EN/AR notes) is stored in `../backup/albariq_catalog_backup.json`.
- You can also export a live snapshot anytime from the panel: **الإعدادات ← تصدير نسخة احتياطية كاملة (JSON)**.
