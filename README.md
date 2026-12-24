# Social Amplifiers CRM (AmplifyCRM)

A production-ready, lightweight **PHP 8+ & MySQL (InnoDB + PDO)** Customer Relationship Management platform built with a custom **Blade-style template compiler**, **3-level Role-Based Access Control (RBAC)**, **per-user Night Mode & Personal Profiles**, and **module-scoped CSS & JS** embedded directly inside each `.blade.php` view (zero Composer packages, external PHP frameworks, or Node/npm build tools).

---

## 1. Request & File Connectivity Tree

Every HTTP request flows through one Front Controller (`index.php`) with strict MVC separation (**zero raw SQL in Controllers**):

```text
Browser Request (GET / POST  index.php?r=<route>)
  │
  ├── .htaccess                  (clean URL rewrite -> index.php?r=$1, disables directory listing)
  │
  └── index.php                  (Front Controller & GET/POST Route Map)
        ├── config/
        │     ├── env.php        (gitignored local config: DB_*, APP_DEBUG, APP_TIMEZONE, APP_NAME)
        │     ├── env.example.php(committed template for config/env.php)
        │     ├── app.php        (Constants & helpers: route_url(), e(), format_money(), role_label(), time_ago(), user_avatar_url())
        │     └── database.php   (PDO MySQL Singleton reading exclusively from config/env.php)
        │
        ├── core/
        │     ├── Auth.php       (Session hardening, 5-attempt/15-min brute-force throttling, security_logs)
        │     ├── RBAC.php       (3-Level hierarchy SQL scoping & record ownership checks)
        │     ├── Csrf.php       (Per-session CSRF token field & POST/AJAX verifier)
        │     ├── Validator.php  (Input sanitization & type/enum validation)
        │     ├── Response.php   (Redirects, flash messages & JSON responses)
        │     └── Blade.php      (Template compiler -> storage/views/*.php, auto-invalidates on change)
        │
        ├── controllers/         (13 thin controllers: validate, verify CSRF/RBAC, delegate SQL to Models)
        │     ├── AuthController.php
        │     ├── DashboardController.php
        │     ├── LeadController.php          (+ CSV Import & Export, Atomic Conversion)
        │     ├── ContactController.php       (+ CSV Export)
        │     ├── CompanyController.php
        │     ├── DealController.php          (+ Kanban AJAX stage move)
        │     ├── TaskController.php
        │     ├── ActivityController.php
        │     ├── ReportController.php        (+ CSV Export, uses models/Report.php)
        │     ├── ProfileController.php       (Personal Profile, Avatar Upload, Night Mode, Password Change)
        │     ├── SearchController.php        (RBAC-scoped Global Cross-Module Search)
        │     ├── NotificationController.php  (In-App Notifications mark-read)
        │     └── AdminController.php         (Users/Hierarchy, Settings, Custom Fields, SQL Backups)
        │
        ├── models/              (12 models: 100% prepared PDO queries & business logic)
        │     ├── BaseModel.php       (Shared PDO access + reusable paginate() helper)
        │     ├── User.php            (Users & manager_id hierarchy)
        │     ├── Lead.php            (Soft deletes + convert() transaction -> Company + Contact + Deal + Notification)
        │     ├── Company.php         (Soft deletes + linked Contacts, Deals & Account Timeline)
        │     ├── Contact.php         (Soft deletes + linked Company, Deals & Timeline)
        │     ├── Deal.php            (Soft deletes + moveStage() logs activity & notifies owner)
        │     ├── Task.php            (Assignments notify user; completing logs task_completed)
        │     ├── Activity.php        (Chronological timeline across Lead/Contact/Company/Deal)
        │     ├── Notification.php    (Unread count, recent alerts, mark read / mark all read)
        │     ├── Report.php          (Dashboard KPIs, funnel, lead sources, team leaderboard, globalSearch())
        │     ├── CustomField.php     (Dynamic fields for Lead/Contact/Company/Deal)
        │     └── AdminSettings.php   (Lead sources, pipeline stages, settings, pure-PHP .sql backups)
        │
        └── views/               (28 Blade templates with embedded module-scoped CSS & JS)
              ├── layouts/
              │     ├── app.blade.php       (Light Studio Sidebar, SVG Icons, Global Search, Notification Bell, Night Mode toggle, Quick Preview Drawer)
              │     └── guest.blade.php     (Split-Screen Auth Shell)
              ├── auth/
              │     └── login.blade.php     (Sign-in form + temporary dev quick-login buttons)
              ├── components/
              │     ├── custom-fields.blade.php
              │     ├── pagination.blade.php
              │     └── timeline.blade.php  (Embedded timeline CSS + Log Activity form)
              ├── user/
              │     ├── dashboard.blade.php (Hero strip, KPI icon chips, pipeline funnel, tasks, stream)
              │     ├── search.blade.php    (Global cross-module search results)
              │     ├── profile/
              │     │     └── index.blade.php (Role-specific stats, Avatar upload, Night Mode switch, Password, Directory)
              │     ├── leads/      (index, form, show, import)
              │     ├── contacts/   (index, form, show)
              │     ├── companies/  (index, form, show)
              │     ├── deals/      (index [Kanban CSS + Drag&Drop JS], form, show)
              │     ├── tasks/      (index)
              │     ├── activities/ (index)
              │     └── reports/    (index)
              └── admin/
                    ├── users.blade.php
                    ├── settings.blade.php
                    └── backups.blade.php
```

```mermaid
flowchart TD
    Req["Browser Request (index.php?r=...)"] --> Router["index.php (Front Controller)"]
    Router --> Core["config/env.php + core/ (Auth, RBAC, CSRF, Validator, Blade)"]
    Core --> Ctrl["controllers/*Controller.php (No Raw SQL)"]
    Ctrl --> Model["models/*.php (PDO Prepared Statements + Soft Deletes)"]
    Model --> DB[("MySQL: crm_db (15 Tables)")]
    Ctrl --> View["views/**/*.blade.php (Embedded CSS & JS)"]
    View --> Cache["storage/views/*.php (HTTP Blocked, Auto-Recompiled)"]
    Cache --> Resp["HTML / CSV / JSON Response"]
```

---

## 2. Complete Folder Tree

```text
crm/
├── .gitignore                 # Ignores config/env.php, storage/views/*, backups/*.sql, uploads/avatars/*
├── .htaccess                  # Optional clean URL rewrite + disables directory listing
├── index.php                  # Front controller & GET/POST route table
├── README.md                  # Architecture & connectivity guide
├── config/
│   ├── env.php                # Local credentials & APP_DEBUG / APP_TIMEZONE (gitignored)
│   ├── env.example.php        # Template configuration file
│   ├── app.php                # Constants, URL/escaping/formatting/time_ago/avatar helpers
│   └── database.php           # PDO MySQL singleton reading config/env.php
├── core/                      # Auth, Blade, Csrf, RBAC, Response, Validator
├── controllers/               # 13 thin controllers
├── models/                    # 12 relational models
├── views/                     # 28 Blade templates (layouts, auth, components, user, admin)
├── database/
│   ├── schema.sql             # 15 relational InnoDB tables with FKs, indexes & deleted_at soft deletes
│   └── seed.sql               # Optional local dev seed data
├── storage/
│   ├── .htaccess              # Blocks all direct HTTP access (Require all denied)
│   └── views/                 # Auto-compiled Blade cache
├── backups/
│   └── .htaccess              # Blocks all direct HTTP access (Require all denied)
└── uploads/
    └── avatars/               # User-uploaded profile photos (JPG/PNG/WEBP, max 2 MB, gitignored)
```

---

## 3. User Role Hierarchy Tree (3-Level RBAC)

Enforced at both the **SQL query level** (`RBAC::scopeSql($ownerColumn)`) and **record action level** (`RBAC::canAccessOwner($ownerId)`):

```text
Level 1: Administrator (`admin`)
  │   • Full visibility across ALL users and ALL records
  │   • Exclusive access to admin/users, admin/settings, admin/backups
  │   • Admin profile shows org-wide stats & Organization Directory
  │
  └── Level 2: Manager / Team Leader (`manager`)
        │   • Reports to Administrator
        │   • Sees own records + ALL direct Team Members' records (users.manager_id = manager.id)
        │   • Assigns leads & tasks; tracks team pipeline & performance reports
        │   • Manager profile shows Team Size, Team Pipeline, Team Won & Team Roster
        │
        └── Level 3: Team Member / Sales Executive (`member`)
              • Reports to Manager
              • Sees and updates only assigned/owned records
              • Member profile shows personal Leads, Won Revenue, Tasks & Activities
```

---

## 4. Database & Module Connectivity Tree (15 InnoDB Tables)

```text
users (role, manager_id ──► users.id, avatar_path, department, location, bio, theme_mode, notify_email, notify_tasks)
  │
  ├── leads (lead_source_id ──► lead_sources.id, owner_id ──► users.id, deleted_at)
  │     └── [Convert Lead Transaction] ──► companies + contacts + deals + activities + notifications
  │
  ├── companies (owner_id ──► users.id, deleted_at)
  │     ├── contacts (company_id ──► companies.id, lead_source_id ──► lead_sources.id, deleted_at)
  │     └── deals (company_id ──► companies.id, contact_id ──► contacts.id, stage_id ──► pipeline_stages.id, deleted_at)
  │
  ├── tasks (assigned_to ──► users.id, polymorphic: related_type + related_id)
  │     └── [Complete] ──► logs 'task_completed' in activities
  │
  ├── activities (user_id ──► users.id, polymorphic: related_type + related_id)
  │     └── Aggregated in Company Account Timeline (company + its contacts + its deals)
  │
  ├── notifications (user_id ──► users.id, is_read, link)
  ├── custom_fields ──► custom_field_values (polymorphic: entity_type + entity_id)
  ├── system_settings (key/value CRM config)
  ├── database_backups (pure-PHP .sql export log)
  └── security_logs (user_id, email, event_type, ip_address, user_agent — powers brute-force throttling)
```

---

## 5. Setup & Quick Start

1. Place this folder inside your web root (e.g., `c:\xampp\htdocs\crm`).
2. Copy `config/env.example.php` to `config/env.php` and configure your database host, port (`3306` or `3307`), name (`crm_db`), user, and password.
3. Import `database/schema.sql` into MySQL (and optionally `database/seed.sql` for local development).
4. Start **Apache** and **MySQL** and visit `http://localhost/crm/`.

> **Note:** Before deploying to production, remove the temporary quick-login block in `views/auth/login.blade.php` and ensure `APP_DEBUG` is `false` in `config/env.php`.

---

## 6. Key Production & Security Features

- **No public installer (`setup.php`)** and **no hardcoded credentials** in source code (`config/env.php` is gitignored).
- **Brute-Force Login Throttling**: Blocks login for 15 minutes after 5 failed attempts in `security_logs`.
- **Direct Access Blocked**: `storage/.htaccess` and `backups/.htaccess` deny all direct HTTP requests (`Require all denied`).
- **PDO Prepared Statements** (`ATTR_EMULATE_PREPARES => false`) on 100% of queries.
- **CSRF Protection** (`@csrf` + `Csrf::verifyOrAbort()`) on every `POST` form and AJAX endpoint.
- **Soft Deletes** (`deleted_at`) across Leads, Contacts, Companies, and Deals.
- **In-App Notifications**, **Global Search**, **CSV Import/Export**, **Reusable Pagination**, **Personal Profile with Avatar Upload**, and **Per-User Night Mode**.
