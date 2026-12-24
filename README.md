# Social Amplifiers CRM

A lightweight, clean, custom **PHP 8 + MySQL (PDO)** Customer Relationship Management platform built with a **Blade-style template engine**, **3-level Role-Based Access Control (RBAC)**, and **10 connected core modules** — with **module-scoped CSS & JS** embedded directly inside each Blade view.

---

## 1. Request & File Connectivity Tree

Every HTTP request flows through one front controller (`index.php`) and connects cleanly across layers:

```text
Browser Request (GET / POST  index.php?r=<route>)
  │
  ├── .htaccess                  (optional clean URL rewrite -> index.php?r=$1)
  │
  └── index.php                  (Front Controller & Route Map)
        ├── config/
        │     ├── app.php        (Constants, route_url(), e(), format_money(), role_label())
        │     └── database.php   (PDO MySQL Singleton — port 3307 default)
        │
        ├── core/
        │     ├── Auth.php       (Login/Logout, session security, security_logs)
        │     ├── RBAC.php       (3-Level hierarchy SQL scoping & access checks)
        │     ├── Csrf.php       (CSRF token field & POST verification)
        │     ├── Validator.php  (Input sanitization & type/enum validation)
        │     ├── Response.php   (Redirects, flash messages, JSON responses)
        │     └── Blade.php      (Template compiler -> storage/views/*.php)
        │
        ├── controllers/         (Validates input, checks CSRF & RBAC, calls Models)
        │     ├── AuthController.php
        │     ├── DashboardController.php
        │     ├── LeadController.php
        │     ├── ContactController.php
        │     ├── CompanyController.php
        │     ├── DealController.php
        │     ├── TaskController.php
        │     ├── ActivityController.php
        │     ├── ReportController.php
        │     └── AdminController.php
        │
        ├── models/              (Prepared PDO queries & relational business logic)
        │     ├── BaseModel.php
        │     ├── User.php
        │     ├── Lead.php            ──► convert() creates Company + Contact + Deal
        │     ├── Company.php         ──► links Contacts, Deals & Account Timeline
        │     ├── Contact.php         ──► links Company, Deals & Timeline
        │     ├── Deal.php            ──► moveStage() logs stage changes in Activities
        │     ├── Task.php            ──► completing logs task_completed in Activities
        │     ├── Activity.php        ──► chronological timeline across all modules
        │     ├── CustomField.php     ──► dynamic fields for Lead/Contact/Company/Deal
        │     └── AdminSettings.php   ──► lead sources, stages, settings, .sql backups
        │
        └── views/               (Blade templates with embedded CSS & JS per module)
              ├── layouts/
              │     ├── app.blade.php       (Sidebar + Topbar + @yield('styles'|'content'|'scripts'))
              │     └── guest.blade.php     (Auth layout)
              ├── auth/
              │     └── login.blade.php     (Embedded demo-login JS)
              ├── components/
              │     ├── custom-fields.blade.php
              │     └── timeline.blade.php  (Embedded timeline CSS + Log Activity form)
              ├── user/
              │     ├── dashboard.blade.php (Embedded KPI & funnel CSS)
              │     ├── leads/      (index, form, show)
              │     ├── contacts/   (index, form, show)
              │     ├── companies/  (index, form, show)
              │     ├── deals/      (index [Kanban CSS + Drag&Drop JS], form, show)
              │     ├── tasks/      (index)
              │     ├── activities/ (index [Embedded timeline CSS])
              │     └── reports/    (index)
              └── admin/
                    ├── users.blade.php
                    ├── settings.blade.php
                    └── backups.blade.php
```

```mermaid
flowchart TD
    Req["Browser Request (index.php?r=...)"] --> Router["index.php (Front Controller)"]
    Router --> Core["config/ + core/ (Auth, RBAC, CSRF, Validator, Blade)"]
    Core --> Ctrl["controllers/*Controller.php"]
    Ctrl --> Model["models/*.php (PDO Prepared Statements)"]
    Model --> DB[("MySQL: crm_db")]
    Ctrl --> View["views/**/*.blade.php (Embedded CSS & JS)"]
    View --> Cache["storage/views/*.php (Auto-recompiled cache)"]
    Cache --> Resp["HTML / JSON Response"]
```

---

## 2. Complete Folder Tree

```text
c:\xampp\htdocs\crm\
├── .gitignore                 # Ignores compiled view cache & generated .sql backups
├── .htaccess                  # Optional Apache mod_rewrite + disables directory listing
├── index.php                  # Front controller & GET/POST route table
├── setup.php                  # One-click DB installer (creates crm_db & seeds demo data)
├── README.md                  # This architecture & connectivity guide
├── config/
│   ├── app.php                # App constants, URL/escaping/formatting helpers
│   └── database.php           # PDO MySQL connection singleton
├── core/
│   ├── Auth.php               # Session authentication & security audit logger
│   ├── Blade.php              # Lightweight Blade compiler (@extends, @section, @yield, @include, @csrf, @if, @foreach)
│   ├── Csrf.php               # CSRF token generator & validator
│   ├── RBAC.php               # 3-level organizational hierarchy scoping
│   ├── Response.php           # Redirect, flash message & JSON helpers
│   └── Validator.php          # String, text, email, int, float & enum sanitization
├── controllers/               # 10 module controllers
├── models/                    # 10 relational models
├── views/
│   ├── layouts/               # Shared authenticated & guest shells
│   ├── auth/                  # Login view
│   ├── components/            # Reusable custom-fields & timeline partials
│   ├── user/                  # Operational CRM modules (Dashboard, Leads, Companies, Contacts, Deals, Tasks, Activities, Reports)
│   └── admin/                 # Level 1 Admin Panel (Users, Settings & Custom Fields, Backups & Security)
├── database/
│   ├── schema.sql             # 14 relational InnoDB tables with foreign keys & indexes
│   └── seed.sql               # Sample users, sources, stages, companies, contacts, leads, deals, tasks, activities
├── storage/views/             # Auto-generated compiled Blade PHP cache (auto-invalidates on view/Blade.php edit)
└── backups/                   # Generated SQL database backups (Admin Panel)
```

---

## 3. User Role Hierarchy Tree (RBAC)

Access control is enforced in SQL by `RBAC::scopeSql($ownerColumn)` and on record actions by `RBAC::canAccessOwner($ownerId)`:

```text
Level 1: Administrator (`admin`)
  │   • Full visibility across ALL users and ALL records
  │   • Exclusive access to admin/users, admin/settings, admin/backups
  │
  └── Level 2: Manager / Team Leader (`manager`)
        │   • Reports to Administrator
        │   • Sees own records + ALL direct Team Members' records (users.manager_id = manager.id)
        │   • Assigns leads & tasks to their team; tracks team pipeline & performance reports
        │
        └── Level 3: Team Member / Sales Executive (`member`)
              • Reports to Manager
              • Sees and updates only assigned/owned records
              • Works leads, contacts, deals, calls/meetings, and follow-up tasks
```

---

## 4. Database & Module Connectivity Tree

```text
users (role, manager_id ──► users.id)
  │
  ├── leads (lead_source_id ──► lead_sources.id, owner_id ──► users.id)
  │     └── [Convert Lead] ──► companies + contacts + deals (atomic transaction)
  │
  ├── companies (owner_id ──► users.id)
  │     ├── contacts (company_id ──► companies.id, lead_source_id ──► lead_sources.id)
  │     └── deals (company_id ──► companies.id, contact_id ──► contacts.id, stage_id ──► pipeline_stages.id)
  │
  ├── tasks (assigned_to ──► users.id, polymorphic: related_type + related_id)
  │     └── [Mark Completed] ──► logs 'task_completed' in activities
  │
  ├── activities (user_id ──► users.id, polymorphic: related_type + related_id)
  │     └── Aggregated in Company Account Timeline (company + its contacts + its deals)
  │
  ├── custom_fields ──► custom_field_values (polymorphic: entity_type + entity_id)
  ├── system_settings (key/value CRM config)
  ├── database_backups (manual/scheduled .sql export history)
  └── security_logs (login_success, login_failed, logout audit trail)
```

---

## 5. Core Modules Reference (10 Modules)

| # | Module | Route(s) | Controller | Model | View(s) |
|---|--------|----------|------------|-------|---------|
| 01 | **Authentication & Security** | `login`, `logout` | `AuthController` | `User` | `views/auth/login.blade.php` |
| 02 | **Dashboard** | `dashboard` | `DashboardController` | `Lead`, `Task`, `Activity` | `views/user/dashboard.blade.php` |
| 03 | **Lead Management** | `leads`, `leads/create`, `leads/show`, `leads/edit`, `leads/convert` | `LeadController` | `Lead` | `views/user/leads/*` |
| 04 | **Contact Management** | `contacts`, `contacts/create`, `contacts/show`, `contacts/edit` | `ContactController` | `Contact` | `views/user/contacts/*` |
| 05 | **Company Management** | `companies`, `companies/create`, `companies/show`, `companies/edit` | `CompanyController` | `Company` | `views/user/companies/*` |
| 06 | **Deals & Sales Pipeline** | `deals`, `deals/create`, `deals/show`, `deals/edit`, `deals/move-stage` | `DealController` | `Deal` | `views/user/deals/*` |
| 07 | **Tasks & Follow-Ups** | `tasks`, `tasks/store`, `tasks/toggle`, `tasks/delete` | `TaskController` | `Task` | `views/user/tasks/index.blade.php` |
| 08 | **Activities & Timeline** | `activities`, `activities/store` | `ActivityController` | `Activity` | `views/user/activities/index.blade.php` + `components/timeline.blade.php` |
| 09 | **Reports & Analytics** | `reports` | `ReportController` | Direct PDO aggregates | `views/user/reports/index.blade.php` |
| 10 | **Admin Panel & Settings** | `admin/users`, `admin/settings`, `admin/backups` | `AdminController` | `User`, `CustomField`, `AdminSettings` | `views/admin/*` |

---

## 6. Setup & Quick Start (XAMPP)

1. Place this folder at `c:\xampp\htdocs\crm`.
2. Start **Apache** and **MySQL** in the XAMPP Control Panel.
3. Verify `DB_PORT` in `config/database.php` matches your MySQL port:
   - Default in this project: **`3307`** (standard XAMPP MariaDB uses `3306` or `3307`).
4. Run the one-click installer once:
   - Browser: `http://localhost/crm/setup.php`
   - Or CLI: `c:\xampp\php\php.exe setup.php`
5. Open `http://localhost/crm/` and sign in with any demo account:

| Level | Role | Email | Password |
|-------|------|-------|----------|
| Level 1 | Administrator | `admin@crm.local` | `Password@123` |
| Level 2 | Manager | `manager@crm.local` | `Password@123` |
| Level 3 | Team Member | `member@crm.local` | `Password@123` |

---

## 7. Security Safeguards

- **PDO Prepared Statements** (`ATTR_EMULATE_PREPARES => false`) everywhere.
- **CSRF Protection** (`@csrf` + `Csrf::verifyOrAbort()`) on every `POST` route and Kanban AJAX call.
- **Output Escaping** (`{{ $var }}` compiles to `e()` / `htmlspecialchars()`).
- **Password Hashing** (`password_hash()` / `password_verify()`).
- **Session Hardening** (`session_regenerate_id(true)`, `httponly`, `samesite=Lax`, `use_strict_mode`).
- **RBAC Isolation** at both controller and SQL query levels.
- **Pure-PHP SQL Backups** downloadable directly from **Admin → Backups & Security** without requiring `mysqldump`.
