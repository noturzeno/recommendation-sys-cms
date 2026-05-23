# Recommendation System CMS

Laravel 12 backend for a shop and coupon discovery platform: an **admin panel** (Blade + server-side DataTables) and a **JSON API** for a separate storefront frontend. Content, shops, offers, site layouts, and customer data are managed here; public pages are served by API consumers, not by server-rendered storefront routes in this repo.

## What This Application Does

- **Admin (`/admin`)** — Manage shops, categories, simple coupons, blog/CMS content, site page layouts (home, coupons listing, FAQ, guide, search results, etc.), promotion landing pages, FAQ content, customers, analytics, and system settings.
- **Public API (`/api`)** — Read-only (and authenticated customer) endpoints for home, shops, blog, search, FAQ, guide, promotion landings, and click tracking.
- **Auth** — Sanctum for API tokens; session-based admin login at `/letadminin`; customer registration and login via API and minimal web auth views.
- **Merchant intake** — Public form at `/merchant-info` for merchant profile submissions.

Multilingual content uses English (`en`) and Traditional Chinese (`tc`) via `*_en` / `*_tc` fields and `lang/en`, `lang/tc`.

## Key Features

### Admin

| Area | Highlights |
|------|------------|
| **Shops** | CRUD, listing cards, promotions, moderated reviews, gallery/products, sponsorship fields |
| **Categories** | Groups, filter options, per-category listing page editor |
| **Simple coupons** | CRUD, CSV import/export, listing FAQ sections, blog pivots |
| **Site pages** | Home, coupons page, FAQ/guide/search-result banners, about us, collaboration, notification slides |
| **Content** | Blog posts/categories, legal documents, contact submissions, popups (also under Promote) |
| **CMS** | Zenobuilder page/template builder (`/admin/cms/pages`, `/admin/cms/templates`) |
| **Promote** | Popups, invite banners, ad placements (AdSense/custom), email mailing |
| **Marketing data** | Promotion landing pages, merchant profiles (submissions), coupon listing FAQ |
| **Users** | Staff users + dedicated **customers** table (import, bulk actions, verification) |
| **System** | Dashboard, analytics export, health metrics, roles/permissions, sessions, activity log, bug reports to Slack |

Admin listing pages follow the **server-side DataTables** pattern (see `.cursor/rules/admin-listing-table-standard.mdc`).

### Public API (storefront)

- `GET /api/home` — Homepage payload
- `GET /api/shops`, `/api/shops/{slug}`, reviews meta
- `GET /api/search/*` — Global search (shops, offers, info)
- `GET /api/blog/*` — Posts and meta
- `GET /api/faq`, `/api/guide` — Page content
- `GET /api/promotion-landings/{slug}`
- `POST /api/click-tracking/*` — Anonymous tracking (course/timeslot/vendor/filter/shop-view/page-view; some names are legacy)
- `GET /api/auth/customer-login-options` — Enabled customer login methods from system settings

### Customer portal API (Sanctum, `Customer` model only)

- `GET /api/customer/profile`, `/account`, `/coupons`, `/reviews`, `/favorites`

### Authentication API

- Register/login (customer & vendor register endpoint), profile, password reset, email verification, logout
- Onboarding flows under `/api/onboarding/*` (progress, steps, flows)

## Technology Stack

### Backend

| Package / area | Purpose |
|----------------|---------|
| Laravel 12, PHP ^8.2 | Application framework |
| Laravel Sanctum ^4.2 | API tokens + stateful SPA support |
| Spatie Permission ^6.21 | Admin roles and permissions |
| Spatie Sitemap ^7.3 | Sitemap generation (`GenerateSitemap` command) |
| PhpSpreadsheet ^5.2 | Simple coupon CSV import/export |
| `unisharp/laravel-filemanager` | Admin media picker (`/admin/filemanager`) |
| `ezyang/htmlpurifier` | HTML sanitization (e.g. notification slides) |
| `slack-php/slack-block-kit` | Slack notifications |
| SQLite (default) / MySQL / PostgreSQL | Database |
| Database queue, cache, sessions | Default drivers in `.env.example` |

### Frontend (this repo)

- **No Vite/webpack app** — No `vite.config.js`; assets are static under `public/`.
- **Admin UI** — `public/assets/admin/`, Tailwind via CDN in admin layout, jQuery DataTables on listing pages.
- **CMS builder** — Prebuilt Zenobuilder bundles in `public/assets/zenobuilder/` (no `packages/zenobuilder` in tree).
- **JS** — `public/js/` (`csrf-handler.js`, `click-tracking.js`, `onboarding.js`, etc.).
- **npm** — `axios` and `concurrently` only; scripts: `zenobuilder:prepare` / `zenobuilder:sync` require a separate zenobuilder package if you maintain builder sources elsewhere.

### Development

- Laravel Pint, Pail, Sail, PHPUnit 11
- `composer run test` — PHPUnit with config clear
- `composer run dev` — Runs server, queue, Pail, and `npm run dev`; **`package.json` has no `dev` script**, so use the commands below unless you add one

## Requirements

- PHP 8.2+
- Composer
- Node.js 18+ and npm (optional; only for npm scripts / `composer run dev`)
- SQLite (default), MySQL 8+, or PostgreSQL 13+
- Apache or Nginx pointing at `public/`

## Installation

### 1. Project setup

```bash
cd recommendation-sys-cms
composer install
npm install   # optional
```

### 2. Environment

```bash
cp .env.example .env
php artisan key:generate
```

Configure the database in `.env` (SQLite is default):

```env
DB_CONNECTION=sqlite
```

For MySQL, set `DB_CONNECTION`, `DB_HOST`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`.

### 3. Database

```bash
php artisan migrate    # ~100 migrations
php artisan db:seed
```

Seeding creates roles/permissions, locations, users, CMS templates, categories/shops, simple coupons, FAQ, and ad placement slots. Spatie permission tables are created by migrations; publishing the provider is only needed if you customize permission config.

### 4. Storage

```bash
php artisan storage:link
chmod -R 775 storage bootstrap/cache
```

### 5. Run locally

```bash
php artisan serve
# In another terminal (recommended):
php artisan queue:listen
```

Admin UI: `http://localhost:8000/letadminin`  
Health check: `GET /up`

Default seeded admin credentials are defined in `database/seeders/UsersTableSeeder.php` (change after first login in production).

## User Roles

### Admin (Spatie)

- `super-admin`, `editor-admin`, `staff-admin` — enforced on `/admin` via `custom.auth` and `role:...` middleware
- Granular permissions for dashboard, users, customers, CMS, content, promote, reviews, system settings, sessions, etc. (`RolesAndPermissionsSeeder`)

### Application roles (`users.role`)

- Staff **admin** users authenticate for the panel
- **Customers** live in the `customers` table (with optional OAuth identities); portal APIs use the `Customer` model, not `User`
- Vendor web login returns **410 Gone** (`/vendor-login`); vendor registration API may still exist for legacy integrations

## API Overview

Base URL: `/api` (see `routes/api.php`).

**Public read**

| Method | Path | Description |
|--------|------|-------------|
| GET | `/api/home` | Home page data |
| GET | `/api/shops`, `/api/shops/meta`, `/api/shops/{slug}` | Shop listing and detail |
| GET | `/api/shops/{slug}/reviews` | Shop reviews |
| GET | `/api/search/meta`, `.../shops`, `.../offers`, `.../info` | Search |
| GET | `/api/blog/meta`, `/api/blog/posts`, `/api/blog/posts/{slug}` | Blog |
| GET | `/api/faq`, `/api/guide` | Static page APIs |
| GET | `/api/promotion-landings/{slug}` | Promotion landing |
| POST | `/api/click-tracking/*` | Analytics beacons |

**Auth**

| Method | Path | Description |
|--------|------|-------------|
| POST | `/api/login`, `/api/register`, `/api/vendor-register` | Auth |
| POST | `/api/forgot-password`, `/api/reset-password` | Password reset |
| GET/PUT | `/api/profile`, `/api/change-password` | Profile (Sanctum) |
| POST | `/api/logout` | Logout |
| * | `/api/onboarding/*` | Onboarding (Sanctum) |
| GET | `/api/customer/*` | Customer portal (Sanctum, customer only) |

Web routes (`routes/web.php`): CSRF refresh, merchant submission, auth views, admin includes, empty customer placeholder, 404 fallback for everything else.

## Testing

```bash
php artisan test
# or
composer run test
```

There are **31** feature/unit test classes under `tests/` (shops, coupons, blog, FAQ, customer portal, search, site layouts, etc.). Add tests when changing behavior.

## Project Structure

```
app/
├── Console/Commands/       # Health check, CMS publish, sitemap, Slack tests, …
├── Helpers/general.php     # Global helpers (autoloaded)
├── Http/
│   ├── Controllers/
│   │   ├── Admin/          # Panel (shops, CMS, coupons, customers, site pages, …)
│   │   ├── Api/            # Storefront + Customer/* portal
│   │   └── Auth/
│   ├── Middleware/         # Role, locale, session, cache, activity, …
│   └── Requests/           # 53+ form requests
├── Models/                 # Shop, SimpleCoupon, Customer, CmsPage, SitePageLayout, …
├── Repositories/
│   ├── Admin/
│   ├── Shop/, Home/, Search/, Blog/, Faq/, Guide/, Promotion/
│   └── …
└── Services/               # Admin, ClickTracking, Onboarding, Slack, …

database/
├── migrations/             # ~100 files
└── seeders/                # DatabaseSeeder orchestrates roles, shops, coupons, …

routes/
├── web.php                 # CSRF, merchant-info, auth, admin, fallback 404
├── api.php                 # Storefront + customer + auth API
├── auth/auth.php
├── admin/                  # Modular admin route files
├── customer/index.php      # Placeholder (no routes)
└── console.php             # Scheduled health + CMS publish

resources/views/
├── admin/                  # Panel Blade views
├── auth/                   # Login / register / admin setup
├── emails/
└── merchant-submission/

public/
├── assets/admin/, zenobuilder/, fontawesome/
└── js/

doc/                        # Deeper guides (onboarding, click tracking, page builder, Slack)
```

## Scheduled Tasks

In `routes/console.php`:

- `system:check-health` — every 5 minutes
- `cms:publish-scheduled` — every minute

Cron: `* * * * * cd /path/to/project && php artisan schedule:run`

## Documentation

| File | Topic |
|------|--------|
| `doc/DEVELOPER_GUIDE.md` | Architecture and conventions (partially legacy naming) |
| `doc/ONBOARDING_GUIDE.md` | Onboarding API and UI |
| `doc/CLICK_TRACKING_DOCUMENTATION.md` | Click tracking |
| `doc/PAGE_BUILDER_USER_GUIDE.md` | Zenobuilder CMS |
| `doc/SLACK_INTEGRATION_GUIDE.md` | Slack setup |

## Security Notes

- Sanctum for API; CSRF on stateful web routes
- Spatie permissions on admin routes
- Form requests for validation; Eloquent for queries
- `CheckSessionValidity` on web stack; `DisableCache` on admin
- Activity logs, login sessions, system logs for auditing

## Known Caveats

- **No storefront in `web.php`** — Unmatched paths hit a 404 fallback; the storefront is expected to call `/api/*`.
- **`routes/admin/marketing.php`** — Defines campaign/discount routes but is **not** included from `routes/admin/index.php`; active promote routes live under `routes/admin/promote.php`.
- **`user_vendors` table** — `User::vendorDetails()` still queries it; there is no migration in this repo for that table.
- **`composer run dev`** — References `npm run dev`, which is not defined in `package.json`; run `php artisan serve` and `queue:listen` manually.
- **Legacy click-tracking names** — Endpoints still reference “course” and “timeslot” in places; shop-centric tracking uses `shop-view` as well.
- **Zenobuilder source** — Only built assets ship in `public/assets/zenobuilder/`; rebuilding requires an external zenobuilder package if you maintain one.

## Production Checklist

1. `APP_ENV=production`, `APP_DEBUG=false`
2. Use MySQL/PostgreSQL; run migrations (no destructive commands on live DB without backup)
3. `php artisan config:cache`, `route:cache`, `view:cache`
4. Queue worker + scheduler cron
5. Web server document root = `public/`
6. Rotate default seeded passwords; configure mail, Slack, and storage (S3 optional)

## License

MIT (see `composer.json`).
