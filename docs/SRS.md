# ScholarHub SRS and Development Plan (v1.1 — Refined)

## 1. Introduction

ScholarHub is a public website for national (Pakistan) and international scholarships, built in 7 days with **Laravel 12, Blade, Tailwind CSS v4 (Vite), plain JavaScript, and MySQL** (SQLite-compatible for local dev and Pest tests). Students can discover scholarships and follow step-by-step guidance without creating an account.

### 1.1 Scope of Version 1

- **Countries:** Pakistan (national); China, Japan, South Korea, Hungary, Taiwan, Italy, Turkey, Australia, Germany, USA, Canada, Saudi Arabia, Iran (international). Admin can add more.
- **Degree Levels:** Bachelor's, Master's, PhD, Internship, Diploma.
- **Funding Types:** Fully Funded, Partially Funded.
- **Target Audience:** Pakistani applicants (national opportunities inside Pakistan + international scholarships abroad).
- **Out of Scope (v1):** Student accounts, personalized matching, application tracking, email reminders, newsletter, Urdu localization.

### 1.2 User Roles

| Role | Capabilities |
| :--- | :--- |
| **Visitor** | Search, filter, read scholarships, guides, and sample letters; print checklists; submit a scholarship suggestion; send contact message |
| **Admin** | Log in (no public registration), manage scholarships, lookups, guides/articles/samples, review submissions, read contact messages, monitor verification staleness, change own password |

---

## 2. Functional Requirements

### 2.1 Public Pages & Features

The public site answers three questions fast: **What can I apply for? When does it close? How do I apply?**

| ID | Page / Feature | Requirements |
| :--- | :--- | :--- |
| **FR-01** | Home | Search bar, National and International entry cards, closing soon, latest verified, browse by degree level and country |
| **FR-02** | All Scholarships | Filter by type (`national`, `international`), country, level, field, funding type, IELTS requirement (`required`, `optional`, `waived_epc`, `not_required`), application fee (`free` / `has_fee`); keyword search; sort (`deadline`, `latest`, `title`); pagination preserving query string |
| **FR-03** | National & International | Dedicated `/national` and `/international` landing views reusing the shared filter/list UI preset by type |
| **FR-04** | Scholarship Detail | Overview, benefits, eligibility, documents checklist, numbered application steps, deadline badge/countdown (handles fixed, rolling, and closed states), official link (`noopener noreferrer nofollow`), last verified date, related scholarships |
| **FR-05** | Deadlines | Open fixed-deadline scholarships grouped by month (nearest first), plus a clear section for rolling/ongoing scholarships |
| **FR-06** | Country Guides | Single source of truth on `countries`: overview, study system, cost of living, language info, visa steps, and scholarships in that country |
| **FR-07** | Guides & Articles | Document checklist, IELTS & English Proficiency Certificate guide, emailing professors, interviews, visas, avoiding scams |
| **FR-08** | Sample Letters | Motivation letter, statement of purpose, CV, recommendation letter, research proposal |
| **FR-09** | Submit a Scholarship | Public form with validation, rate limiting, and honeypot anti-spam; saves as `pending` for admin review |
| **FR-10** | Static Pages | About, Contact (validated, rate-limited, honeypot), Privacy, Terms |
| **FR-11** | How to Apply Page | 9-step general application journey with links to supporting guides |
| **FR-12** | Per-Scholarship Steps | Numbered steps and printable document checklist (`@media print` styles) on every scholarship detail page |
| **FR-13** | Level Guidance | Dedicated guidance pages for Bachelor's, Master's, PhD, Internship, and Diploma applicants |

### 2.2 Admin Panel

The site must be fully operable from `/admin` without touching code.

| ID | Module | Requirements |
| :--- | :--- | :--- |
| **FR-14** | Login, Security & Dashboard | Admin-only login (throttled, no public registration), change password page, totals (published, draft, open, expired), closing within 7 days, pending submissions, unread messages, stale verification count |
| **FR-15** | Scholarships | CRUD; national/international type; `draft` / `published` / `archived`; fixed vs. rolling/varies deadline; repeatable documents & steps with ordering; **duplicate for next cycle** action (clones scholarship + documents + steps as `draft`) |
| **FR-16** | Lookups | CRUD for Countries (including guide fields), Degree Levels (including guidance text), and Fields of Study |
| **FR-17** | Content | CRUD for Guides, Articles, and Sample Letters (`articles` table) |
| **FR-18** | Submissions & Messages | Review public submissions (approve/reject with `admin_notes`), read/mark-read contact messages |
| **FR-19** | Verification Queue | Dedicated list of published scholarships not verified in 60+ days or past their fixed deadline, with a quick "Mark Verified Today" action |

---

## 3. Architecture & Technical Standards

- **Frontend Stack:** Standardize exclusively on **Tailwind CSS v4** (`@tailwindcss/vite`) + shared Blade layouts (`resources/views/layouts/app.blade.php` and `layouts/admin.blade.php`). Migrate/replace prototype views (`home.blade.php`, `scholarships.blade.php`, `scholarship-details.blade.php`) into the unified Tailwind design.
- **JavaScript:** Plain vanilla JavaScript only for filter form enhancements, deadline countdowns, printable triggers, and admin repeatable document/step fields.
- **Code Organization:**
  - Controllers split into `App\Http\Controllers\Public` and `App\Http\Controllers\Admin`.
  - Form Request classes (`App\Http\Requests\...`) for all validation.
  - Eloquent query scopes on `Scholarship`: `published()`, `open()`, `closingSoon()`, `needsVerification()`, `filter(array $filters)`.
  - `Model::preventLazyLoading(! app()->isProduction())` enabled in `AppServiceProvider` to catch N+1 queries early.
- **Security:**
  - Admin routes protected by `auth` + `admin` middleware (`users.is_admin === true`).
  - Rich text stored as **Markdown** and rendered safely via `Str::markdown($value, ['html_input' => 'strip', 'allow_unsafe_links' => false])`.
  - CSRF protection, Blade `{{ }}` escaping, `throttle` middleware on login/submit/contact, honeypot field on public forms, `url:http,https` validation on external links.
- **SEO & Reliability:**
  - Clean unique slugs, per-page meta title/description, canonical URL, static branded Open Graph image, dynamic `/sitemap.xml` (published content only), custom 404 page, and empty states.
  - Daily automated MySQL database backups configured in production hosting.

---

## 4. Database Design (MySQL 8+ & SQLite Compatible)

| Table | Columns & Constraints |
| :--- | :--- |
| `users` | `id`, `name`, `email` (unique), `password`, `is_admin` (boolean, default `false`), `remember_token`, timestamps |
| `countries` | `id`, `name`, `slug` (unique), `code` (nullable string(10)), `flag` (nullable string), `overview` (text), `study_system` (text), `living_cost` (text), `language_info` (text), `visa_info` (text), `is_active` (boolean, default `true`, indexed), timestamps |
| `degree_levels` | `id`, `name`, `slug` (unique), `guidance` (text), `sort_order` (unsignedSmallInteger, default `0`), timestamps |
| `fields_of_study` | `id`, `name`, `slug` (unique), timestamps |
| `scholarships` | `id`, `country_id` (FK `countries`, `restrictOnDelete`), `type` (`national`, `international`; indexed), `title`, `slug` (unique), `provider`, `funding_type` (`fully_funded`, `partially_funded`; indexed), `summary` (text), `benefits` (text), `eligibility` (text), `ielts_requirement` (`required`, `optional`, `waived_epc`, `not_required`; indexed), `has_application_fee` (boolean, default `false`, indexed), `application_fee_note` (nullable string), `opens_at` (nullable date), `deadline` (nullable date, indexed), `deadline_type` (`fixed`, `rolling`, `varies`; default `fixed`), `official_url`, `status` (`draft`, `published`, `archived`; default `draft`, indexed), `verified_at` (nullable timestamp, indexed), timestamps |
| `degree_level_scholarship` | `scholarship_id` (FK cascade), `degree_level_id` (FK cascade), composite primary/unique `(scholarship_id, degree_level_id)` |
| `field_scholarship` | `scholarship_id` (FK cascade), `field_id` (FK `fields_of_study` cascade), composite primary/unique `(scholarship_id, field_id)` |
| `scholarship_documents` | `id`, `scholarship_id` (FK cascade), `name`, `note` (nullable text), `is_required` (boolean, default `true`), `sort_order` (unsignedSmallInteger, default `0`), timestamps |
| `scholarship_steps` | `id`, `scholarship_id` (FK cascade), `title`, `description` (nullable text), `sort_order` (unsignedSmallInteger, default `0`), timestamps |
| `articles` | `id`, `type` (`guide`, `article`, `sample`; indexed), `title`, `slug` (unique), `excerpt` (nullable text), `body` (longText), `published_at` (nullable timestamp, indexed), timestamps |
| `submissions` | `id`, `name`, `email`, `title`, `url`, `details` (nullable text), `status` (`pending`, `approved`, `rejected`; default `pending`, indexed), `admin_notes` (nullable text), `reviewed_at` (nullable timestamp), `converted_scholarship_id` (nullable FK `scholarships` `nullOnDelete`), timestamps |
| `contact_messages` | `id`, `name`, `email`, `subject`, `message` (text), `is_read` (boolean, default `false`, indexed), `read_at` (nullable timestamp), timestamps |

---

## 5. Routes Map

### Public Routes
- `/` — Home (`Public\HomeController`)
- `/scholarships`, `/scholarships/{scholarship:slug}` — Browse & Detail (`Public\ScholarshipController`)
- `/national`, `/international` — Type-filtered landings (`Public\ScholarshipController`)
- `/deadlines` — Deadlines calendar (`Public\DeadlineController`)
- `/how-to-apply` — General journey (`Public\GuidanceController`)
- `/levels/{degreeLevel:slug}` — Level guidance (`Public\GuidanceController`)
- `/countries/{country:slug}` — Country guide (`Public\CountryController`)
- `/library/{type}`, `/library/{type}/{article:slug}` — Guides, articles, sample letters (`Public\LibraryController`)
- `/submit`, `/contact`, `/about`, `/privacy`, `/terms`, `/sitemap.xml`

### Admin Routes (`/admin`, protected by `auth` + `admin` middleware)
- `/admin/login` (GET/POST, guest middleware + throttle), `/admin/logout` (POST)
- `/admin` — Dashboard
- `/admin/password` — Change admin password
- `/admin/scholarships` (resource + `/{scholarship}/duplicate` + `/{scholarship}/verify`)
- `/admin/countries`, `/admin/degree-levels`, `/admin/fields-of-study` (resources)
- `/admin/articles` (resource)
- `/admin/submissions` (index, show, update status/notes)
- `/admin/messages` (index, show, mark read/unread, destroy)
- `/admin/verification` (stale/expired queue)

---

## 6. 7-Day Development Plan

| Day | Scope | Definition of Done |
| :--- | :--- | :--- |
| **Day 1** | Schema, models, relationships, factories, seeders (14 countries, 5 levels, fields of study, 1 admin from `.env`), admin-only login/logout, Pest foundation tests | `php artisan migrate:fresh --seed` succeeds, admin can log in/out, visitors blocked from `/admin`, Day 1 Pest tests pass |
| **Day 2** | Admin layout (Tailwind), dashboard (FR-14), lookups CRUD (FR-16), scholarships CRUD with repeatable steps/documents & cycle duplication (FR-15) | Admin can create, publish, and duplicate a scholarship with steps & documents; Pest feature tests pass |
| **Day 3** | Shared public Tailwind layout, Home (FR-01), All Scholarships filter/sort/pagination (FR-02), Scholarship Detail + printable checklist (FR-04, FR-12) | Mobile-friendly search, multi-filter combinations, and detail page work with eager loading (no N+1) |
| **Day 4** | National & International landings (FR-03), Deadlines (FR-05), How to Apply & Level Guidance (FR-11, FR-13) | Type-filtered landings, monthly deadline grouping, and guidance pages work cleanly |
| **Day 5** | Country Guides (FR-06), Library (FR-07, FR-08), Public forms with Markdown/honeypot/throttling (FR-09, FR-10), Content/Submissions/Messages/Verification Admin (FR-17 to FR-19) | Every navigation link works; submissions & contact messages reach admin safely |
| **Day 6** | Responsive polish, SEO meta tags, OG image, `/sitemap.xml`, 404 & empty states, seed 5–8 real verified flagship scholarships + starter guides (never invent data) | Real verified entries render cleanly on mobile and desktop |
| **Day 7** | Full Pest test suite covering the SRS Test List, MySQL verification, N+1/auth audit, `README.md` deployment guide | All tests pass, `vite build` succeeds, deployment checklist verified |

---

## 7. Verification Test List & Client Questions

### Automated Pest Test List (Required by Day 7)
- [ ] Admin can log in and log out; non-admin users and guests cannot open `/admin/*`; no public `/register` route exists
- [ ] Each scholarship filter works alone and combined without query errors or duplicate pagination rows
- [ ] `/national` and `/international` show only their respective published types
- [ ] Draft and archived scholarships never appear publicly; expired fixed-deadline scholarships show as closed (or are excluded from `open()`)
- [ ] `/submit` and `/contact` validate input, enforce rate limits/honeypot, and store records visible in `/admin`
- [ ] Responsive layout and printable checklist render cleanly on mobile viewports

### Open Questions for the Client
1. Does "national" mean opportunities inside Pakistan only, or also Pakistan-funded scholarships for study abroad?
2. Who owns ongoing verification and data entry after launch?
3. Are brand assets (logo, color palette, domain) finalized?
4. When is Urdu localization planned for v2?
5. Will there be sponsored listings, consulting services, or ads?
6. Should rolling/TBA scholarships show in a separate section on `/deadlines`?
7. Who manages hosting, SSL, and automated daily MySQL backups?
