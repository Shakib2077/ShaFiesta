# SHAFIESTA — School Management System

A premium, Admin-only School ERP built with **Laravel 10 · MySQL · Blade · Bootstrap 5 · jQuery · Chart.js**.

> There is exactly **one user type: Admin** (via Laravel Breeze). No student / teacher / guardian logins exist.

## Quick start

```bash
composer install
# ensure .env has DB_DATABASE=shafiesta (MySQL running)
php artisan migrate:fresh --seed
php artisan storage:link
php artisan serve --port=8000
```

Open **http://127.0.0.1:8000** → redirected to `/login`.

**Default admin account (seeded):**

| Field    | Value                  |
|----------|------------------------|
| Email    | `admin@shafiesta.edu`  |
| Password | `password`             |

> Since registration is intentionally disabled (single admin), a fresh admin can be re-seeded with `php artisan db:seed --class=AdminSeeder` or by editing the seeder.

## Environment notes

- Database name: **shafiesta** (created automatically when not present — `utf8mb4_unicode_ci`).
- Sessions are stored in the **database** (`SESSION_DRIVER=database`) and cookies are HttpOnly.
- Front-end assets (Bootstrap 5.3, Bootstrap Icons, jQuery 3.7, Chart.js 4) are vendored under `public/vendor` — **no npm build required**.
- Avatars/logos are generated with GD; student/teacher photos & branding live in `storage/app/public` (linked via `storage:link`).

## Modules (Phases 01–10)

| Phase | Module |
|-------|--------|
| 01 | Admin auth (Breeze, admin-only) + layout foundation (sidebar, topbar, notifications, profile dropdown, footer, responsive) |
| 02 | Premium dashboard — 6 KPI cards, 4 Chart.js charts, quick actions, smart alerts, recent activity |
| 03 | School settings & branding (logo/favicon upload, tabs) — auto-applied to ID cards, invoices, notices, PDFs, reports |
| 04 | Academic structure CRUD — academic years (single active), classes, sections, subjects |
| 05 | Teachers & staff management with profile pages (assignments, salary, documents) |
| 06 | Student admission — search/filter/pagination, soft delete/restore, CSV export, tabbed profile (Overview, Attendance, Results, Fees, Documents, Promotion, Activity) |
| 07 | Student documents (private storage) + QR-coded ID card — generate, print, download PDF |
| 08 | Student lifecycle (Applied → … → Inactive), status history, **bulk promotion in a transaction**, promotion report, academic-journey timeline |
| 09 | Daily attendance (mark-all-present grid, duplicate-safe, editable) + daily / class / student / monthly reports |
| 10 | Attendance analytics — date-range charts, class-wise rates, “Needs Attention” flags below the configurable threshold (default 75%) |

Supporting operational modules included so the dashboard data is real: **Notices, Events, Library (catalog + issue/returns + overdue alert), Fee collection (invoices + payments), Exams + marks entry & result sheets, Reports Center**.

## Credentials & branding flow

School name, logo, favicon, motto, principal, currency, date format etc. are configured in **Settings → School Settings**. They flow automatically into the dashboard, student ID card, fee invoice, notices and PDF templates via the `school_setting()` / `school_logo_url()` helpers (`app/Support`).

## Key URLs

- Login: `/login` · Forgot password: `/forgot-password`
- Dashboard: `/dashboard`
- Students: `/students` · Profile: `/students/{id}` · ID card: `/students/{id}/id-card`
- Attendance: `/attendance/mark` · Analytics: `/attendance/analytics`
- Settings: `/settings`

## Troubleshooting

- **500 on dependent dropdowns**: the class→section pickers are AJAX; the server must be reachable at `APP_URL`.
- **Port 8000 busy**: if another PHP app is running on 8000, stop it first (`netstat -ano | grep :8000`, then `taskkill //PID <pid> //F`) or run on another port.
- **Storage images missing**: run `php artisan storage:link`.
