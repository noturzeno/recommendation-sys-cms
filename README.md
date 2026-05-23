# X Bird - Multi-Vendor Marketplace & CMS Platform

## About X Bird

X Bird is a multi-vendor marketplace and content management platform built with Laravel 12. It connects vendors (shops/businesses) with customers, providing a full-featured admin panel, CMS with a visual page builder, blog system, coupon management, onboarding flows, and comprehensive analytics. The platform supports multilingual content (English and Traditional Chinese), role-based access control, and a rich set of admin tools.

## Key Features

### User Management & Authentication
- Three-tier role system: Admin, Vendor, Customer with granular Spatie permissions
- Secure authentication with Laravel Sanctum API tokens
- Role-based middleware: `super-admin`, `editor-admin`, `staff-admin` for admin area
- Email verification and password reset functionality
- Account status management (active, blacklisted, pending, suspended)
- User profile management with preferences, member levels, and institution details
- Separate registration and login flows for customers and vendors
- Admin first-time password setup at `/admin/setup-password`
- Invitation-based customer onboarding with email verification

### Shop & Vendor Management
- Full vendor shop CRUD with multilingual content (English & Traditional Chinese)
- Shop categories with hierarchical category groups and filter options
- Shop galleries, amenities, and promotions
- Shop products management
- Review and rating system for shops
- Vendor branch management (with `user_vendors`/`vendor_branches` relationships)

### CMS & Content Management
- Visual CMS page builder powered by **Zenobuilder** (`/admin/cms/pages`)
- CMS templates and template blocks management
- Scheduled content publishing (`cms:publish-scheduled` console command runs every minute)
- Blog system with blog categories, posts, and multilingual support
- Legal documents management
- Dynamic popups with sort-order and scheduling
- Contact form submissions management
- Invite banners for marketing campaigns

### Coupon & Discount System
- Coupon CRUD with bulk creation, import (Excel), and export
- Coupon validation endpoint for real-time checks
- Product restrictions, location restrictions, and customer-specific coupon assignments
- Blog-post coupon pivots
- Advanced discount types (percentage and fixed amount)
- Timeslot groups with discount pricing

### Analytics & Tracking
- Click tracking analytics for courses, timeslots, vendors, filters, and page views
- User login session tracking with device/browser metadata
- Activity logging for all major user actions
- System health metrics with scheduled `system:check-health` (every 5 minutes)
- Admin dashboard stats and chart data APIs

### Onboarding System
- Multi-step onboarding flow for new vendors/users (web + API)
- Admin can view and manage onboarding progress
- Progress tracking per step via `user_onboarding_progress`

### Additional Features
- Multilingual SEO meta titles and descriptions per page/course/shop
- Sitemap generation (`spatie/laravel-sitemap`, `GenerateSitemap` command)
- Slack integration for real-time notifications, bug reports, and error alerts
- Geographic hierarchy: Regions → Districts → Areas (seeded)
- Repository pattern for clean data access layer
- Service layer architecture for business logic separation
- Global helper functions via `app/Helpers/general.php`
- Scheduled console commands (health checks, CMS publishing)

## Technology Stack

### Backend
- **Framework**: Laravel 12 (PHP ^8.2)
- **Authentication**: Laravel Sanctum ^4.2 (stateful SPA + optional bearer tokens)
- **Permissions**: Spatie Laravel Permission ^6.21 (roles, model permissions)
- **Database**: SQLite (default), MySQL/PostgreSQL compatible
- **Queue System**: Database-driven job queues
- **Cache**: Database cache driver (Redis vars available in `.env`)
- **Session**: Database session storage
- **File Storage**: Local filesystem with S3 support (AWS keys in config)
- **Excel**: PHPOffice/PhpSpreadsheet (coupon import/export)
- **Slack**: `slack-php/slack-block-kit` + custom `SlackService`
- **Sitemap**: `spatie/laravel-sitemap`
- **Testing**: PHPUnit 11 (small test suite — 4 test files)

### Frontend
- **CSS**: Tailwind CSS via **CDN** (`cdn.tailwindcss.com`) + `public/css/index.css`
- **Admin CSS/JS**: Prebuilt static assets under `public/assets/admin/`
- **CMS Builder**: Zenobuilder assets under `public/assets/zenobuilder/`
- **Icons**: Font Awesome via CDN + local copy under `public/assets/fontawesome/`
- **JavaScript**: Prebuilt static files in `public/js/` (`csrf-handler.js`, `click-tracking.js`, `onboarding.js`, etc.)
- **HTTP Client**: Axios (from npm, used in static JS)
- **Dialogs**: SweetAlert2 via CDN

> **Note**: There is **no Vite build pipeline** in this repository (no `vite.config.js`). Frontend assets are prebuilt/static files served from `public/`. The `npm run dev` reference in `composer run dev` is a legacy script and does not apply to the current frontend.

### Development Tools
- **Code Quality**: Laravel Pint ^1.24
- **Log Monitoring**: Laravel Pail ^1.2.2
- **REPL**: Laravel Tinker
- **Containerized Dev**: Laravel Sail ^1.41
- **Concurrency**: `concurrently` (npm) for running multiple services
- **API Documentation**: `collection.json` and `auth_collection.json` for Postman/Insomnia

## Requirements

- **PHP**: 8.2 or higher
- **Composer**: Latest version
- **Node.js**: 18+ and npm (for `axios`/`concurrently` only — no build step required)
- **Database**: SQLite (default), MySQL 8.0+, or PostgreSQL 13+
- **Web Server**: Apache 2.4+ or Nginx 1.18+

## Installation

### 1. Clone and Setup
```bash
git clone <repository-url>
cd vo_xbirds
```

### 2. Install Dependencies
```bash
composer install
npm install
```

### 3. Environment Configuration
```bash
cp .env.example .env
php artisan key:generate
```

### 4. Database Configuration
Edit `.env` with your database credentials:

**SQLite (Default):**
```env
DB_CONNECTION=sqlite
```

**MySQL:**
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=xbird
DB_USERNAME=your_username
DB_PASSWORD=your_password
```

### 5. Database Setup
```bash
# Run all 58 migrations
php artisan migrate

# Seed with roles, users, locations, CMS, shops, coupons, etc.
php artisan db:seed

# Publish Spatie Permission migrations if needed
php artisan vendor:publish --provider="Spatie\Permission\PermissionServiceProvider"
```

### 6. Storage Link
```bash
php artisan storage:link
chmod -R 775 storage bootstrap/cache
```

### 7. Start Development Server
```bash
# Simple server
php artisan serve

# Full environment (server + queue worker + log monitor)
composer run dev
```

The application will be available at `http://localhost:8000`.

`composer run dev` starts concurrently:
- Laravel development server (port 8000)
- Queue worker for background jobs
- Pail log monitoring

**Additional scripts:**
- `composer run test` — Run PHPUnit tests with config clearing

## User Roles & Permissions

### Admin Roles (Spatie)
- **`super-admin`** — Full platform access
- **`editor-admin`** — Content and CMS management
- **`staff-admin`** — Operational/support access

**Admin permissions include:**
- `approve_vendors`, `manage_all_courses`, `view_analytics`
- `manage_blog_posts`, `manage_popups`, `manage_users`
- `view_financial_reports`, `manage_system_settings`
- `view user sessions`, `force logout users`, etc.

### Vendor Role
- `create_course`, `edit_course`, `delete_course`
- `manage_discounts`, `manage_coupons`
- `view_order_history`, `manage_timeslots`
- `respond_to_reviews`, `upload_course_materials`

### Customer Role
- `book_course`, `manage_wishlist`, `leave_review`
- `view_course_history`, `download_materials`
- `manage_profile`, `cancel_booking`

## Multilingual Support

Supports English (`en`) and Traditional Chinese (`tc`):

- **DB fields**: `*_en`, `*_tc` columns on courses, shops, categories, blog posts, CMS pages, etc.
- **SEO**: `meta_title_en/tc`, `meta_description_en/tc`
- **Language files**: `lang/en/` and `lang/tc/`
- **Locale middleware**: `SetLocale` applied on frontend routes
- **Fallback**: Graceful fallback to English when translation is missing

## API Documentation

### Authentication Endpoints
- `POST /api/login` — User authentication (returns Sanctum token)
- `POST /api/register` — Customer registration
- `POST /api/vendor-register` — Vendor registration
- `POST /api/logout` — Token revocation (authenticated)
- `GET /api/profile` — Get user profile
- `PUT /api/profile` — Update user profile
- `PUT /api/change-password` — Change password
- `POST /api/forgot-password` — Send password reset email
- `POST /api/reset-password` — Reset password with token
- `POST /api/email/verification-notification` — Resend verification email

### Click Tracking Endpoints (no auth required)
- `POST /api/click-tracking/course/{id}` — Track course click
- `POST /api/click-tracking/timeslot/{id}` — Track timeslot click
- `POST /api/click-tracking/vendor/{id}` — Track vendor click
- `POST /api/click-tracking/filter` — Track filter interaction
- `POST /api/click-tracking/page-view` — Track page view

### Onboarding Endpoints (Sanctum authenticated)
- `GET /api/onboarding` — Get onboarding steps
- `POST /api/onboarding/{step}` — Submit onboarding step
- `GET /api/onboarding/progress` — Get progress summary

### Admin JSON APIs
- `GET /admin/api/users/search` — Search users
- `GET /admin/api/courses/search` — Search courses
- `GET /admin/api/categories/search` — Search categories
- `GET /admin/api/tags/search` — Search tags
- `GET /admin/api/dashboard/stats` — Dashboard statistics
- `GET /admin/api/dashboard/charts` — Dashboard chart data

### Public Endpoints
- `GET /` — Homepage
- `GET /search` — Search results page
- `GET /api/search` — AJAX search endpoint
- `GET /courses` — Course/shop listing
- `GET /courses/{slug}` — Individual course/shop detail

**API Collections**: Import `collection.json` and `auth_collection.json` into Postman or Insomnia for full documentation with examples.

## Testing

```bash
# Run all tests
php artisan test

# Run specific suites
php artisan test --testsuite=Feature
php artisan test --testsuite=Unit
```

> The test suite currently has 4 test files. Coverage is minimal — new contributions should add tests for any new functionality.

## Project Structure

```
app/
├── Console/
│   └── Commands/               # Artisan commands
│       ├── GenerateSitemap.php
│       ├── CmsPublishScheduled.php
│       ├── SystemCheckHealth.php
│       ├── TestSlack*.php      # Slack integration tests
│       └── ...
├── Helpers/
│   └── general.php             # Autoloaded global helpers
├── Http/
│   ├── Controllers/
│   │   ├── Admin/              # Admin panel controllers
│   │   │   ├── DashboardController.php
│   │   │   ├── AnalyticsController.php
│   │   │   ├── ShopController.php
│   │   │   ├── CategoryController.php
│   │   │   ├── BlogPostController.php
│   │   │   ├── CmsPageController.php
│   │   │   ├── CmsTemplateController.php
│   │   │   ├── CouponController.php
│   │   │   ├── DiscountController.php
│   │   │   ├── PopupController.php
│   │   │   ├── UserController.php
│   │   │   ├── CustomerController.php
│   │   │   ├── VendorController.php
│   │   │   ├── SystemController.php
│   │   │   ├── RolePermissionController.php
│   │   │   ├── SystemActivityLogController.php
│   │   │   ├── AdminProfileController.php
│   │   │   ├── AdminSessionsController.php
│   │   │   ├── BugReportController.php
│   │   │   └── ...
│   │   ├── Api/
│   │   │   ├── ClickTrackingController.php
│   │   │   └── OnboardingController.php
│   │   ├── Auth/
│   │   │   ├── AuthController.php
│   │   │   ├── PasswordResetController.php
│   │   │   └── RegisterController.php
│   │   ├── Public/
│   │   │   ├── PublicController.php
│   │   │   └── SearchController.php
│   │   └── CsrfTokenController.php
│   ├── Middleware/
│   │   ├── RoleMiddleware.php
│   │   ├── SetLocale.php
│   │   ├── TrackUserActivity.php
│   │   ├── CheckSessionValidity.php
│   │   ├── CustomAuthenticate.php
│   │   └── DisableCache.php
│   └── Requests/               # Form request validation classes
├── Mail/                       # Mailables (onboarding, verification, etc.)
├── Models/
│   ├── User.php
│   ├── Shop.php
│   ├── ShopCategory.php
│   ├── Category.php
│   ├── BlogPost.php
│   ├── BlogCategory.php
│   ├── CmsPage.php
│   ├── CmsTemplate.php
│   ├── Coupon.php
│   ├── Discount.php
│   ├── Popup.php
│   ├── Review.php
│   ├── Tag.php
│   ├── ActivityLog.php
│   ├── ClickTracking.php
│   ├── UserLoginSession.php
│   ├── SystemSetting.php
│   ├── SystemLog.php
│   ├── Region.php / District.php / Area.php
│   └── ...
├── Services/
│   ├── SlackService.php
│   ├── ActivityLogService.php
│   ├── ClickTrackingService.php
│   ├── LoginSessionService.php
│   ├── BusinessHoursService.php
│   ├── Admin/                  # Admin-scoped services
│   └── Public/                 # Public-facing services
├── Repositories/
│   └── Admin/                  # Admin repositories with Contracts/
│       ├── Contracts/          # Repository interfaces
│       └── ...
└── Providers/
    └── AppServiceProvider.php

database/
├── migrations/                 # 58 migration files
├── seeders/                    # Full seeding pipeline
│   ├── DatabaseSeeder.php      # Orchestrates all seeders
│   ├── RolesAndPermissionsSeeder.php
│   ├── UsersTableSeeder.php
│   ├── LocationsSeeder.php     # Regions, districts, areas
│   ├── CategoriesTableSeeder.php
│   └── ...
└── factories/                  # Model factories for testing

routes/
├── web.php                     # Entry point, includes sub-files
├── api.php                     # API + click tracking + onboarding
├── auth/auth.php               # Auth routes
├── admin/
│   ├── index.php               # Admin route registration
│   ├── analytics.php
│   ├── api.php                 # Admin JSON API helpers
│   ├── categories.php
│   ├── cms.php
│   ├── onboarding.php
│   ├── promote.php
│   ├── shops.php
│   └── users.php
├── public/index.php            # Public-facing web routes
├── frontend/index.php          # Locale-aware frontend routes
├── customer/index.php          # Customer area (placeholder)
└── vendor/index.php            # Vendor dashboard routes

resources/
├── views/
│   ├── layouts/app.blade.php
│   ├── admin/                  # Admin panel Blade views
│   ├── auth/                   # Login, register views
│   ├── public/                 # Public-facing views
│   ├── emails/                 # Email templates
│   └── components/             # Shared Blade components
├── js/app.js
└── css/app.css

public/
├── assets/
│   ├── admin/                  # Prebuilt admin CSS/JS
│   ├── zenobuilder/            # CMS visual page builder
│   └── fontawesome/            # Local Font Awesome copy
├── css/index.css
├── js/                         # Prebuilt JS (csrf-handler, click-tracking, etc.)
└── images/

lang/
├── en/                         # English translations
└── tc/                         # Traditional Chinese translations
```

## Key Components

### Permission & Role System
- Spatie Laravel Permission with a `HasPermissions` custom trait
- `RoleMiddleware` checks both Spatie roles and the `users.role` column as a fallback
- Admin route group enforces `custom.auth` + `role:super-admin|editor-admin|staff-admin`
- `RolePermissionController` for runtime permission management in the admin panel

### Repository Pattern
All admin data access goes through repositories under `app/Repositories/Admin/`. Interfaces are defined in `Contracts/` for testability and swappability.

### Service Layer
Business logic is separated from controllers via services in `app/Services/`. Admin, frontend, and public areas each have their own service namespaces.

### CMS Builder
`Zenobuilder` powers the drag-and-drop CMS page builder in the admin panel. Source lives in **`packages/zenobuilder/`** (publishable as a standalone GitHub/npm package); built assets are synced to `public/assets/zenobuilder/`.

```bash
npm run zenobuilder:prepare   # src → dist
npm run zenobuilder:sync      # dist → public/assets/zenobuilder
```

See `packages/zenobuilder/README.md` and `packages/zenobuilder/PUBLISHING.md` for DOM contract and GitHub release steps. Pages and templates are stored in `cms_pages`, `cms_templates`, and their block tables.

### Scheduled Commands
Registered in `routes/console.php`:
- `system:check-health` — every 5 minutes
- `cms:publish-scheduled` — every minute

### Slack Integration
`SlackService` uses `slack-php/slack-block-kit`. Bug reports, system alerts, and custom notifications can be routed to Slack. Webhook and channel configured via `config/slack.php` and `config/services.php`.

## Security Features

- **Laravel Sanctum**: Stateful SPA and bearer token authentication
- **RBAC**: Granular permission system via Spatie
- **CSRF Protection**: Web middleware with exceptions for logout routes
- **Rate Limiting**: Applied to API and form submission routes
- **Input Validation**: 47+ Form Request classes
- **SQL Injection Prevention**: Eloquent ORM
- **XSS Protection**: Blade auto-escaping
- **File Upload Security**: Type validation and secure storage
- **Session Validation**: `CheckSessionValidity` middleware appended globally
- **Cache Headers**: `DisableCache` middleware on admin routes
- **Audit Logging**: `ActivityLog` + `UserLoginSession` + `SystemLog` for full audit trail

## Known Caveats

- **`user_vendors` / `vendor_branches` tables**: Referenced in the `User` model (`vendorDetails()`, branch relationships) but **no migrations exist** for these tables in `database/migrations/`. Fresh installs will encounter errors for vendor-specific features unless these tables are created manually or the migrations are added.
- **No Vite pipeline**: Despite references in `composer.json` scripts and the old README, there is no `vite.config.js`. Frontend assets are prebuilt static files. Do not run `npm run build` expecting compiled output.
- **Customer routes**: `routes/customer/index.php` is currently a placeholder with no routes defined.

## Deployment

### Production Checklist
1. Set `APP_ENV=production` and `APP_DEBUG=false` in `.env`
2. Configure a production database (MySQL/PostgreSQL recommended)
3. Run `php artisan config:cache && php artisan route:cache && php artisan view:cache`
4. Set up a queue worker (Supervisor or similar): `php artisan queue:work`
5. Configure scheduled tasks in cron: `* * * * * php /path/to/artisan schedule:run`
6. Set up SSL and point web server to `public/`
7. Configure Slack webhook for error alerts (optional)
8. Set up S3 or local disk for file uploads

### Performance Tips
- Enable PHP OPcache
- Configure Redis for cache and sessions
- Add a CDN in front of `public/assets/` for static files
- Use `php artisan optimize` to cache config/routes/views

## Contributing

1. Fork the repository and create a feature branch
2. Follow Laravel conventions and the existing service/repository architecture
3. Write tests for new functionality
4. Run `vendor/bin/pint` for code formatting
5. Ensure `php artisan test` passes
6. Submit a pull request with a clear description

## Support

- **Logs**: `storage/logs/laravel.log`
- **Debug**: Set `APP_DEBUG=true` in development
- **API Reference**: Import `collection.json` / `auth_collection.json` into Postman or Insomnia
- **Health Check**: `GET /up` (Laravel default health endpoint)

---
