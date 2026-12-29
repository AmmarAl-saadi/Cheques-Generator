# Cheques Generator (شيكاتي) — MENA Bank Cheque Printing Suite

[![Interactive Demo](https://img.shields.io/badge/Interactive%20Demo-Try%20Online-66001F?style=for-the-badge)](https://ammaral-saadi.github.io/Portfolio/demos/cheques)
[![Laravel](https://img.shields.io/badge/Laravel-MVC-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)](https://laravel.com)
[![mPDF](https://img.shields.io/badge/PDF-mPDF%20%2B%20Tafqeet-2B1B21?style=for-the-badge)](#)

> **Live Interactive Demo (No Login):** https://ammaral-saadi.github.io/Portfolio/demos/cheques  
> **Architecture Case Study:** https://ammaral-saadi.github.io/Portfolio/projects/cheques-management-printing-system

Bilingual (**Arabic RTL / English**) web application built with **Laravel** for generating, previewing, archiving, and printing pixel-aligned corporate bank cheques with automated **Arabic Tafqeet** (amount-in-words) support.

---

## System Architecture

```mermaid
flowchart LR
    A[Live Cheque Canvas<br/>Pixel-Aligned Preview] --> B[Laravel MVC Core<br/>AdminMiddleware + Auth]
    B --> C[ArabicNumber Helper<br/>Tafqeet JOD / USD / EUR]
    B --> D[SQLite / MySQL<br/>Issued Cheque Audit Log]
    B --> E[@media print & mPDF<br/>4 Jordanian Bank Grids]
```

## Project Structure

```text
Cheques-Generator/
├── app/
│   ├── Helpers/ArabicNumber.php # Automated Arabic/English Tafqeet currency engine
│   ├── Http/Controllers/        # Cheque, History, Admin & Profile controllers
│   ├── Http/Middleware/         # AdminMiddleware & SetLocale
│   ├── Mail/                    # Approval & registration mailables
│   └── Models/                  # Cheque & User models
├── resources/views/             # Clean Blade views (Burgundy & Cream)
└── START.bat / STOP.bat         # Silent Windows launcher & stopper
```

## Key Features
- **Multi-Bank Templates:** Supports 4 Jordanian bank cheque layouts (Arab Bank, Housing Bank, Jordan Kuwait Bank, Unified Jordan Model).
- **Automated Arabic Tafqeet:** Converts numeric amounts into exact Arabic/English words (`JOD`, `USD`, `EUR`).
- **History & Audit Ledger:** Full issued-cheque log with search, filtering, and PDF report export.
- **Approval & Admin Controls:** Server-side admin user management with approval gates.
- **Unified Design System:** **Burgundy (`#66001F`) & Cream (`#FEFCEF`)** theme with `Plus Jakarta Sans` + `Cairo`.

## How to Run Locally

### Option 1 — Windows (1-Click, Silent)
1. Double-click **`START.bat`** — starts silently at `http://127.0.0.1:8000`.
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
- CORS in `config/cors.php` is restricted strictly to `APP_URL` rather than wildcard `*`.
- Uses portable SQLite path resolution (`database_path('database.sqlite')`) with `.env` and database files excluded via `.gitignore`.

## License & Copyright
**Copyright © 2026 Ammar Al-Saadi.** All rights reserved. See [LICENSE](./LICENSE).
