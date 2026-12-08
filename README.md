# ScholarHub

ScholarHub is a public scholarship discovery and guidance platform for Pakistani students seeking national (Pakistan) and international scholarships, built with **Laravel 12, Blade, Tailwind CSS v4 (Vite), plain JavaScript, and MySQL / SQLite**.

See [docs/SRS.md](docs/SRS.md) for the full Software Requirements Specification and architecture details.

---

## Features

- **Public Discovery (No Login Required):**
  - Home page with search, National/International entry cards, Closing Soon, Latest Open, Degree Levels, and Country Guides
  - Browse & filter (`/scholarships`, `/national`, `/international`) by type, country, degree level, field of study, funding type, IELTS/EPC requirement, application fee, keyword, and sort order
  - Scholarship detail pages with benefits, eligibility, live deadline countdown, printable document checklist (`@media print`), numbered application steps, official portal link, and verification date
  - Monthly Deadlines calendar (`/deadlines`), How to Apply 9-step roadmap (`/how-to-apply`), Level Guidance (`/levels/{slug}`), Country Guides (`/countries/{slug}`), and Guides/Articles/Sample Letters (`/library/{type}`)
  - Public Submit a Scholarship (`/submit`) and Contact (`/contact`) forms with validation, rate limiting, and honeypot anti-spam
  - SEO meta tags, Open Graph image (`public/images/og-scholarhub.png`), custom 404 page, and dynamic `/sitemap.xml`
- **Admin Panel (`/admin`):**
  - Admin-only login (no public registration) + Change Password (`/admin/password`)
  - Dashboard metrics (published, drafts, closing this week, pending submissions, unread messages, stale verifications)
  - Scholarships CRUD with repeatable documents & steps, cycle duplication (`Duplicate for Next Cycle`), and quick verification
  - Countries & Guides, Degree Levels, Fields of Study, and Library Content CRUD
  - Public Submissions review, Contact Messages inbox, and 60-day/expired Verification Queue (`/admin/verification`)

---

## Local Development Setup

```bash
composer install
cp .env.example .env
php artisan key:generate
npm install
npm run build
php artisan migrate --seed
php artisan serve
```

> **Windows PowerShell note:** If `npm` is blocked by execution policy, use `npm.cmd install` and `npm.cmd run build`.

Default seeded admin credentials come from `ADMIN_NAME`, `ADMIN_EMAIL`, and `ADMIN_PASSWORD` in `.env` (configured in `config/scholarhub.php`). **Always set a strong `ADMIN_PASSWORD` before seeding in production.**

### Running Tests & Code Style Checks

```bash
php artisan test
php vendor/bin/pint --test
```

---

## Production Deployment Checklist

1. **Server & Hosting Prerequisites**
   - PHP 8.2+ (with `pdo_mysql`, `mbstring`, `openssl`, `tokenizer`, `xml`, `ctype`, `json`, `gd`)
   - MySQL 8+ database
   - Domain name with valid SSL/TLS certificate (HTTPS enforced)

2. **Environment Configuration (`.env`)**
   ```env
   APP_NAME=ScholarHub
   APP_ENV=production
   APP_DEBUG=false
   APP_URL=https://yourdomain.com
   APP_TIMEZONE=Asia/Karachi

   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=scholarhub
   DB_USERNAME=scholarhub_user
   DB_PASSWORD=your_strong_db_password

   MAIL_MAILER=smtp
   MAIL_HOST=your_smtp_host
   MAIL_PORT=587
   MAIL_USERNAME=your_smtp_user
   MAIL_PASSWORD=your_smtp_password
   MAIL_FROM_ADDRESS="noreply@yourdomain.com"
   MAIL_FROM_NAME="${APP_NAME}"

   ADMIN_NAME="ScholarHub Admin"
   ADMIN_EMAIL="admin@yourdomain.com"
   ADMIN_PASSWORD="use-a-strong-unique-password"
   ```

3. **Install Dependencies, Build Assets & Migrate**
   ```bash
   composer install --no-dev --optimize-autoloader
   npm ci && npm run build
   php artisan migrate --force
   php artisan db:seed --force
   php artisan storage:link
   php artisan optimize
   ```

4. **Post-Deploy Verification & Security**
   - Configure your web server (Nginx/Apache) to redirect all HTTP traffic to **HTTPS** and point the document root to `public/`.
   - Verify `/sitemap.xml` and `/robots.txt` return HTTP `200` with production domain URLs.
   - Log in at `/admin/login` and immediately change the admin password at `/admin/password` (or rotate it before launch).
   - Review the draft entries seeded by `FlagshipDraftsSeeder` in `/admin/scholarships`, verify official deadlines/eligibility on each official site, and publish only verified scholarships.
   - Configure automated **daily MySQL backups** (via hosting control panel or cron `mysqldump` to off-site storage) and verify a test restore.
