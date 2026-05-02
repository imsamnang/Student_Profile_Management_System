# Student Profile Management System

Multi-branch Student Profile Management System built with **Laravel 12 + Vue 3 + Bootstrap 5**.

## Stack

| Concern             | Tool                                                 |
|---------------------|------------------------------------------------------|
| Backend             | Laravel 12 (PHP 8.2+)                                |
| Frontend SPA        | Vue 3 (Composition API) + Vite                       |
| Styling             | Bootstrap 5 (SCSS)                                   |
| Server-side tables  | Yajra DataTables (`yajra/laravel-datatables-oracle`) |
| Confirm dialogs     | SweetAlert2                                          |
| Toast / Flash       | PHPFlasher (`php-flasher/flasher-sweetalert-laravel`)|
| Date/Time picker    | flatpickr                                            |
| Select boxes        | Tom Select                                           |
| Image processing    | Intervention Image                                   |
| i18n                | Vue I18n (KH / EN, no page reload)                   |

## Features

- **Multi-branch (multi-tenant)** architecture — every branch-scoped entity is filtered by an active `branch_id` stored in the session, switchable from the header without reloading the page.
- **Bilingual UI (Khmer / English)** — toggled live via Vue I18n; `lang/{en,kh}/admin.php` plus a JS message catalogue, walked through `[data-i18n]` attributes.
- **Yajra server-side DataTables** with Bootstrap 5 styling, fixed pagination, search and column ordering on every list view.
- **SweetAlert2 confirm-delete** flow wired to AJAX `DELETE` requests; success rendered via PHPFlasher.
- **flatpickr** auto-init on `.spms-flatpickr` inputs (`date`, `datetime`, `time`, `range`).
- **Tom Select** auto-init on `.spms-select` (supports static options and AJAX `route('admin.lookup.*')` sources).
- **35+ admin modules**: Branches, Users, Roles, Permissions, Provinces/Districts/Communes/Villages/Addresses, Genders, Staff, Students, Guardians, Courses, Levels, Academic Years, Shifts, Buildings, Rooms, Room Assignments, Classes, Class Schedules, Enrollments, Attendances, Student Files, Print Templates, Student Cards / Certificates / Diplomas, Fee Types, Invoices, Payments, Update Requests, File Protection Rules, Audit / Print / Report / Export / File-access Logs.

## Getting Started

```bash
# 1. Install deps
composer install
npm install

# 2. Configure environment
cp .env.example .env
php artisan key:generate

# Default uses SQLite (file in database/database.sqlite). Make sure the file exists:
touch database/database.sqlite

# 3. Migrate + seed (creates 50+ tables, default super_admin user, branches, lookup data)
php artisan migrate:fresh --seed

# 4. Build frontend
npm run build      # production
# or
npm run dev        # vite dev server

# 5. Serve
php artisan serve
# Visit: http://localhost:8000/admin
```

### Default credentials

```
email:    admin@example.com
password: password
```

### Repository layout (highlights)

```
app/
  Http/Controllers/Admin/        # 35+ CRUD controllers extending BaseCrudController
  Http/Controllers/Admin/BaseCrudController.php
  Http/Controllers/Admin/LookupController.php   # AJAX sources for Tom Select
  Http/Middleware/SetLocale.php
  Http/Middleware/SetBranchContext.php
  Models/                        # Eloquent models + concerns/BranchScoped trait
  Support/LocaleManager.php
  Support/BranchContext.php
database/
  migrations/2026_04_29_000000_create_student_profile_system_all_tables.php
  seeders/                       # BranchSeeder, RolePermissionSeeder, UserSeeder, ...
lang/{en,kh}/admin.php
resources/
  js/app.js                      # Vue 3 entry, registers LocaleSwitcher / BranchSwitcher
  js/i18n/                       # Vue I18n setup + KH / EN messages
  js/admin/datatables.js         # Yajra DataTable boot
  js/admin/forms.js              # flatpickr + Tom Select + SweetAlert2 confirm-delete
  sass/app.scss                  # Bootstrap 5 + admin theme
  views/admin/layouts/admin_layout.blade.php
  views/admin/modules/_partials/{form,datatable,_actions}.blade.php
  views/admin/modules/_shared/{index,create,edit}.blade.php
routes/web.php                   # /locale, /branch/switch, /admin/*, /admin/lookup/*
```

## Linting

```bash
vendor/bin/pint     # PSR-12 / Laravel preset (excludes the user-provided migration)
```
