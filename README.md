# Social Amplifiers CRM (AmplifyCRM)

A lightweight, production-ready Customer Relationship Management (CRM) web application built with **PHP 8+**, **MySQL / MariaDB (InnoDB + PDO)**, a custom **Blade-style template compiler**, and **vanilla HTML5, modern CSS, and JavaScript** — zero Composer packages, external frameworks, or Node/npm build tools.

---

## Folder Structure (3-Panel MVC Architecture)

Each organizational panel (**Admin**, **Manager**, **Staff**) is cleanly separated with its own `controllers/`, `models/`, and `views/` directories directly under `crm/`:

```text
crm/
├── admin/                          # Level 1 — System Administration Panel
│   ├── controllers/
│   │   └── AdminController.php     # Users, roles, settings, sources, stages, custom fields, backups
│   ├── models/
│   │   ├── AdminSettings.php       # System settings, lead sources, pipeline stages, SQL backups, security logs
│   │   ├── CustomField.php         # Dynamic custom field definitions & entity values
│   │   └── User.php                # Users, hierarchy (manager_id), profile, avatar, theme preferences
│   └── views/
│       ├── users.blade.php         # User management & manager hierarchy assignment
│       ├── settings.blade.php      # Sources, stages, custom fields, global color theme
│       └── backups.blade.php       # Pure-PHP .sql backup generator & security audit logs
│
├── manager/                        # Level 2 — Team Management & Analytics Panel
│   ├── controllers/
│   │   ├── CalendarController.php  # Monthly Bento Planner calendar (tasks & deal closing dates)
│   │   ├── ChatController.php      # Team chat (# All Team + 1-on-1 DMs) & polling
│   │   └── ReportController.php    # Analytics, quotas & CSV export
│   ├── models/
│   │   ├── Chat.php                # Chat rooms, direct messages & unread counts
│   │   └── Report.php              # KPIs, pipeline funnel, revenue trend, win/loss, leaderboard, global search
│   └── views/
│       ├── calendar/index.blade.php
│       ├── chat/index.blade.php
│       └── reports/index.blade.php
│
├── staff/                          # Level 3 — Core CRM Modules & Shared Views
│   ├── controllers/
│   │   ├── ActivityController.php
│   │   ├── AuthController.php
│   │   ├── CompanyController.php
│   │   ├── ContactController.php
│   │   ├── DashboardController.php
│   │   ├── DealController.php
│   │   ├── LeadController.php
│   │   ├── NotificationController.php
│   │   ├── ProfileController.php
│   │   ├── SearchController.php
│   │   └── TaskController.php
│   ├── models/
│   │   ├── Activity.php
│   │   ├── BaseModel.php           # Shared PDO connection, soft deletes & pagination
│   │   ├── Company.php
│   │   ├── Contact.php
│   │   ├── Deal.php
│   │   ├── Lead.php
│   │   ├── Notification.php
│   │   └── Task.php
│   └── views/
│       ├── auth/login.blade.php
│       ├── components/             # custom-fields, pagination, timeline
│       ├── layouts/                # app.blade.php (Warm White / Dark Mode + Sidebar + Topbar), guest.blade.php
│       ├── dashboard.blade.php     # Amplify Atelier dashboard + 220° Chronograph Outcome Instrument
│       ├── search.blade.php        # Full global search results page
│       ├── profile/index.blade.php # Personal profile, tabs, avatar upload, theme & session info
│       ├── leads/                  # index, form, show, import
│       ├── contacts/               # index, form, show
│       ├── companies/              # index (ticket-style cards), form, show
│       ├── deals/                  # index (Kanban drag-and-drop), form, show
│       ├── tasks/                  # index (productivity hub + sticky composer)
│       └── activities/index.blade.php
│
├── config/
│   ├── env.php                     # Local environment config (gitignored)
│   ├── env.example.php             # Template environment config
│   ├── app.php                     # Constants & helpers: route_url(), e(), csv_safe(), format_money(), role_label()
│   └── database.php                # PDO MySQL singleton reading config/env.php
│
├── core/
│   ├── Auth.php                    # Hardened sessions (AMPLIFY_CRM_SID), brute-force throttling & audit logs
│   ├── Blade.php                   # Multi-panel Blade compiler resolving admin/, manager/, and staff/ views
│   ├── Csrf.php                    # Per-session CSRF token generator & verifier
│   ├── Firewall.php                # WAF (SQLi/XSS/traversal/null-byte checks, rate limit & security headers)
│   ├── RBAC.php                    # 3-level organizational hierarchy SQL scoping & ownership checks
│   ├── Response.php                # Flash messages, redirects & JSON responses
│   └── Validator.php               # Input sanitization, enum & type validation
│
├── database/
│   └── schema.sql                  # Complete relational InnoDB schema (17 tables)
│
├── storage/                        # Protected compiled Blade cache & rate-limit state (.htaccess blocked)
├── backups/                        # Protected pure-PHP .sql backups (.htaccess blocked)
├── uploads/avatars/                # Uploaded profile avatars (direct PHP execution blocked)
├── .htaccess                       # Clean URL rewrites & directory protection
├── .gitignore
├── index.php                       # Front Controller & GET/POST route dispatcher
└── README.md
```

> **Module-Scoped Styling:** There is no global `assets/` folder. Every module embeds its own `<style>` and `<script>` inside its `.blade.php` view via `@section('styles')` and `@section('scripts')`.

---

## Request Flow & Architecture Tree

```text
Browser Request (index.php?r=<route>)
  └── index.php (Front Controller)
        ├── config/app.php & config/database.php (env-driven PDO singleton)
        ├── core/Auth::startSession() (HttpOnly, SameSite=Lax, UA binding)
        ├── core/Firewall::enforce() (WAF rules, rate limits, CSP headers)
        └── Route Dispatcher (78 routes: 37 GET / 41 POST)
              ├── admin/controllers/*   ──► admin/models/*   ──► admin/views/*
              ├── manager/controllers/* ──► manager/models/* ──► manager/views/*
              └── staff/controllers/*   ──► staff/models/*   ──► staff/views/*
                                                  │
                                                  ▼
                                         MySQL / MariaDB (crm_db)
                                         (RBAC::scopeSql + PDO prepared)
                                                  │
                                                  ▼
                                    core/Blade.php ──► storage/views/*.php
```

---

## Database Schema (17 InnoDB Tables)

Defined in [database/schema.sql](file:///c:/xampp/htdocs/crm/database/schema.sql):

1. `users` — Accounts, roles (`admin`, `manager`, `member`), `manager_id` hierarchy, avatar & theme preferences
2. `lead_sources` — Lead acquisition channels
3. `pipeline_stages` — Sales stages, probabilities, colors & win/loss flags
4. `companies` — Organization profiles (`deleted_at` soft delete)
5. `contacts` — Contacts linked to companies (`deleted_at` soft delete)
6. `leads` — Leads with conversion pointers & soft delete
7. `deals` — Opportunities across pipeline stages (`deleted_at` soft delete)
8. `tasks` — Polymorphic tasks & follow-ups (`lead`, `contact`, `company`, `deal`)
9. `activities` — Interaction timeline (`call`, `meeting`, `email`, `note`, system events)
10. `custom_fields` — Dynamic custom field definitions
11. `custom_field_values` — Stored custom field values
12. `system_settings` — Key-value CRM configuration & global theme defaults
13. `database_backups` — Backup history metadata
14. `notifications` — In-app alert & reminder records
15. `security_logs` — Login attempts, password changes & audit events
16. `sales_targets` — Monthly revenue quotas per user
17. `chat_messages` — Internal `# All Team` & 1-on-1 direct messages

---

## Role Hierarchy (3-Level RBAC)

Enforced at both the SQL level (`RBAC::scopeSql()`) and action level (`RBAC::canAccessOwner()`):

- **Level 1 — Administrator (`admin`)**: Full visibility across the organization; manages users, hierarchy, settings, custom fields, backups, and security logs.
- **Level 2 — Manager (`manager`)**: Sees and manages their own records plus all direct reports (`users.manager_id = manager.id`); tracks team quotas and reports.
- **Level 3 — Staff / Team Member (`member`)**: Sees and updates records owned by or assigned to them.

---

## Key Features

- **Amplify Atelier Dashboard**: Asymmetric command layout with interactive Revenue Spline chart, **220° Segmented Chronograph Outcome Dial**, Pipeline Stage Telemetry, ranked Roster with dot-matrix meters, Action Queue, live Control Feed, and Admin System Pulse.
- **Leads, Companies, Contacts & Deals**: Full CRUD, soft deletes, pagination, dynamic custom fields, CSV import/export (formula-injection safe via `csv_safe()`), round-robin lead auto-assign, **atomic Lead Conversion** (PDO transaction creating Company + Contact + Deal), ticket-style Company cards, and **Drag-and-Drop Kanban** Deals pipeline.
- **Tasks & Follow-Ups Hub**: Summary KPI ribbon, instant filter tabs (`All`, `Overdue`, `Today`, `Upcoming`, `Done`), live search & priority filter, one-click complete checkboxes, and sticky Follow-Up composer with type/priority pill pickers and due-date presets.
- **Calendar, Team Chat & Reports**: Colorful monthly Bento Planner calendar, real-time polled Team Chat (`# All Team` + private DMs), 6-month revenue charts, win/loss analytics, monthly sales targets, and CSV report export.
- **Personalization & Themes**: Personal Profile with tabbed activity/security/appearance views, avatar upload, per-user **Warm White Light Mode / Dark Mode**, per-user custom accent colors, collapsible sidebar, smooth scrolling, toast notifications, and single-row topbar.

---

## Quick Setup (XAMPP)

1. Copy the repository into `c:\xampp\htdocs\crm`.
2. Copy `config/env.example.php` to `config/env.php` and configure your database credentials (`DB_HOST`, `DB_PORT` — e.g. `3307` on XAMPP if configured, `DB_NAME`, `DB_USER`, `DB_PASS`, `APP_DEBUG => false` for production).
3. Start **Apache** and **MySQL** in XAMPP Control Panel.
4. Create the database `crm_db` and import `database/schema.sql` via phpMyAdmin or CLI:
   ```powershell
   c:\xampp\mysql\bin\mysql.exe -u root -P 3307 -e "CREATE DATABASE IF NOT EXISTS crm_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
   c:\xampp\mysql\bin\mysql.exe -u root -P 3307 crm_db < c:\xampp\htdocs\crm\database\schema.sql
   ```
5. Open `http://localhost/crm/` in your browser.

---

## Security Highlights

- **Zero Raw SQL in Controllers**: All queries live in `models/` using PDO prepared statements (`PDO::ATTR_EMULATE_PREPARES => false`).
- **WAF & Headers (`core/Firewall.php`)**: Blocks common SQLi/XSS/traversal/null-byte patterns, enforces HTTP method allowlist, rate limiting, and security headers.
- **CSRF Protection (`core/Csrf.php`)**: Verified on every `POST` form and AJAX request via `@csrf` / `Csrf::verifyOrAbort()`.
- **Hardened Sessions (`core/Auth.php`)**: Custom `AMPLIFY_CRM_SID` cookie, `HttpOnly`, `SameSite=Lax`, auto `Secure`, idle/absolute timeouts, periodic session ID rotation, and brute-force throttling (15-minute lockout after 5 failed attempts).
- **Safe CSV Exports & File Access**: `csv_safe()` neutralizes spreadsheet formula injection; `.htaccess` blocks direct access to `storage/` and `backups/`.

---

## Key Route Reference

| Area | GET Routes | POST Routes |
| --- | --- | --- |
| Auth & Profile | `login`, `logout`, `profile` | `login`, `profile/update`, `profile/avatar`, `profile/avatar/remove`, `profile/preferences`, `profile/theme`, `profile/password` |
| Dashboard & Search | `dashboard`, `search` (HTML), `search/quick` (JSON), `notifications` | `notifications/read` |
| Core CRM | `leads`, `leads/create`, `leads/show`, `leads/edit`, `leads/import`, `leads/export`, `contacts/*`, `companies/*`, `deals/*`, `tasks`, `activities` | `*/store`, `*/update`, `*/delete`, `leads/convert`, `leads/auto-assign`, `leads/import/store`, `deals/move-stage`, `tasks/toggle`, `activities/store` |
| Manager & Collab | `calendar`, `chat`, `chat/poll`, `reports`, `reports/export` | `chat/send`, `reports/targets/save` |
| Admin | `admin/users`, `admin/settings`, `admin/backups`, `admin/backups/download` | `admin/users/*`, `admin/settings/save`, `admin/sources/*`, `admin/stages/*`, `admin/custom-fields/*`, `admin/backups/create` |

---

> **Production Reminder:** Before deploying live, remove the temporary quick-login buttons in `staff/views/auth/login.blade.php` and set `APP_DEBUG => false` in `config/env.php`.

---

Powered by [Social Amplifiers](https://socialamplifiers.com/)
