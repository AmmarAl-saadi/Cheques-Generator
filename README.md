# Cheques Generator (MENA) — Corporate Bank Cheque Printing & Approval Suite

[![Interactive Online Demo](https://img.shields.io/badge/Interactive%20Demo-Try%20Online-10B981?style=for-the-badge)](https://ammaral-saadi.github.io/Portfolio/demos/cheques)
[![Portfolio Case Study](https://img.shields.io/badge/Architecture-Case%20Study-0F172A?style=for-the-badge)](https://ammaral-saadi.github.io/Portfolio/projects/cheques-management-printing-system)
[![Laravel](https://img.shields.io/badge/Laravel-MVC-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)](https://laravel.com)
[![Tailwind CSS](https://img.shields.io/badge/Tailwind%20CSS-RTL-38BDF8?style=for-the-badge&logo=tailwindcss&logoColor=white)](https://tailwindcss.com)
[![Electron](https://img.shields.io/badge/Desktop-Electron-47848F?style=for-the-badge&logo=electron&logoColor=white)](https://www.electronjs.org)

> **Live Interactive Online Demo:** [https://ammaral-saadi.github.io/Portfolio/demos/cheques](https://ammaral-saadi.github.io/Portfolio/demos/cheques)  
> **Architecture Case Study:** [https://ammaral-saadi.github.io/Portfolio/projects/cheques-management-printing-system](https://ammaral-saadi.github.io/Portfolio/projects/cheques-management-printing-system)

A bilingual (Arabic/English) corporate cheque management, alignment preview, and printing platform built for finance teams in Jordan and the MENA region — available both as a **Laravel web application** and an **Electron desktop wrapper**.

---

## Key Features

- **Real-Time Synchronized Cheque Preview:** Instant pixel-accurate preview matching physical bank leaves before printing.
- **4 Jordanian Bank Templates:** Pre-calibrated layouts for **Arab Bank**, **Housing Bank**, **Jordan Kuwait Bank**, and the **Unified Jordan Model**.
- **Multi-Currency & Arabic Tafqeet Engine:** Automatic numeric-to-Arabic-words conversion separating Dinars & Fils (`JOD` 3 decimals), `USD`, and `EUR` with RTL/LTR suffix handling.
- **Print-Ready Landscape Output & mPDF Audit Reports:** Crossing options (`A/C Payee Only`, `& Co.`), Arabic font selection (`Cairo`, `Tajawal`, `Amiri`, `Noto Naskh Arabic`), and searchable date-range cheque history.
- **Role-Based Approval & SMTP Alerts:** Admin approval workflow (`is_approved` / `is_admin` middleware) with automated email notifications.

## Quick Start

```bash
git clone https://github.com/AmmarAl-saadi/Cheques-Generator.git
cd Cheques-Generator
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate
npm run prod
php artisan serve
```

Open `http://127.0.0.1:8000` in your browser.

---

## License & Copyright

**Copyright © 2026 Ammar Al-Saadi.** All rights reserved. See [LICENSE](./LICENSE).  
[Portfolio & Live Demos](https://ammaral-saadi.github.io/Portfolio) · [LinkedIn](https://www.linkedin.com/in/ammar-al-saadi) · [GitHub](https://github.com/AmmarAl-saadi) · ammar.bzns@outlook.com
