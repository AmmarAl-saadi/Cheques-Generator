# Cheques Generator (شيكاتي) — MENA Bank Cheque Printing Suite

Bilingual (**Arabic RTL / English**) web application built with **Laravel** for generating, previewing, archiving, and printing pixel-aligned corporate bank cheques with automated **Arabic Tafqeet** (amount-in-words) support.

**Live Interactive Demo (No Login Required):** https://ammaral-saadi.github.io/Portfolio/demos/cheques  
**All Live Demos:** https://ammaral-saadi.github.io/Portfolio/demos

---

## Key Features
- **Multi-Bank Templates:** Supports 4 Jordanian bank cheque layouts with live visual preview.
- **Automated Arabic Tafqeet:** Converts numeric amounts into exact Arabic/English words (`JOD`, `USD`, `EUR`).
- **History & Audit Ledger:** Full issued-cheque log with search, filtering, and PDF report export.
- **Approval & Admin Controls:** Admin user management with approval gates and clean inline Blade styling (no frontend build required).
- **Consistent Design System:** **Burgundy (`#66001F`) & Cream (`#FEFCEF`)** theme with `Plus Jakarta Sans` + `Cairo`.

## Tech Stack
- **Backend:** PHP 8.x, Laravel, SQLite / MySQL
- **Frontend:** Blade, inline CSS, JavaScript
- **PDFs:** mPDF / print-ready cheque templates

## How to Run Locally

### Option 1 — Windows (1-Click, Silent)
1. Double-click **`START.bat`** — starts the server silently at `http://127.0.0.1:8000`.
2. Double-click **`STOP.bat`** to shut down cleanly.

### Option 2 — Manual CLI
```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve --host=127.0.0.1 --port=8000
```

## Security Notes
- CORS in `config/cors.php` is restricted to `APP_URL` rather than wildcard `*`.
- Set `APP_ENV=production`, `APP_DEBUG=false`, and unique credentials on any live server.

## Copyright
© **Ammar Al-Saadi**. All rights reserved.
