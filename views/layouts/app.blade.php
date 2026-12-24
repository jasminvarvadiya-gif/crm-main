<!DOCTYPE html>
<html lang="en" data-theme="{{ ($user['theme_mode'] ?? 'light') === 'dark' ? 'dark' : 'light' }}">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ Csrf::token() }}">
  <title>{{ $pageTitle ?? APP_NAME }}</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <style>
    /* =====================================================================
       Social Amplifiers CRM — Studio Light Design System (v3)
       ===================================================================== */
    :root {
      --bg-canvas: #f6f7f9;
      --bg-surface: #ffffff;
      --bg-subtle: #f1f3f6;
      --border: #e6e8ec;
      --border-strong: #d4d8e0;

      --text-primary: #111827;
      --text-secondary: #4b5563;
      --text-muted: #6b7280;
      --text-faint: #9ca3af;

      --primary: #4f46e5;
      --primary-hover: #4338ca;
      --primary-soft: #eef2ff;
      --primary-border: #c7d2fe;

      --success: #0d9488;
      --success-soft: #f0fdfa;
      --success-text: #0f766e;

      --warning: #d97706;
      --warning-soft: #fffbeb;
      --warning-text: #b45309;

      --danger: #e11d48;
      --danger-soft: #fff1f2;
      --danger-text: #be123c;

      --info: #0284c7;
      --info-soft: #f0f9ff;
      --info-text: #0369a1;

      --purple: #7c3aed;
      --purple-soft: #f5f3ff;
      --purple-text: #6d28d9;

      --radius-lg: 14px;
      --radius: 10px;
      --radius-sm: 7px;
      --shadow-xs: 0 1px 2px rgba(17, 24, 39, 0.04);
      --shadow-sm: 0 2px 6px rgba(17, 24, 39, 0.05), 0 1px 2px rgba(17, 24, 39, 0.03);
      --shadow-md: 0 10px 24px rgba(17, 24, 39, 0.08);
      --sidebar-w: 252px;
      --sidebar-collapsed-w: 74px;
      --text-main: var(--text-primary);
      --bg-card: var(--bg-surface);
      --font-sans: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
    }

    *, *::before, *::after { box-sizing: border-box; }

    body {
      margin: 0;
      font-family: var(--font-sans);
      font-size: 14.5px;
      line-height: 1.6;
      color: var(--text-primary);
      background: var(--bg-canvas);
      -webkit-font-smoothing: antialiased;
    }

    a { color: var(--primary); text-decoration: none; }
    a:hover { text-decoration: none; opacity: 0.9; }

    .crm-shell { display: flex; min-height: 100vh; }

    /* ---- Crisp Light Studio Sidebar ---- */
    .crm-sidebar {
      width: var(--sidebar-w);
      background: var(--bg-surface);
      border-right: 1px solid var(--border);
      display: flex;
      flex-direction: column;
      position: fixed;
      inset: 0 auto 0 0;
      z-index: 40;
      transition: transform 0.22s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .sidebar-brand {
      padding: 18px 18px 16px;
      display: flex;
      align-items: center;
      gap: 11px;
      border-bottom: 1px solid var(--border);
    }

    .brand-logo {
      width: 36px;
      height: 36px;
      flex-shrink: 0;
      border-radius: 10px;
      display: block;
      box-shadow: 0 4px 12px rgba(79, 70, 229, 0.28);
    }

    .brand-text { min-width: 0; }
    .brand-name {
      font-size: 14.5px;
      font-weight: 800;
      color: var(--text-primary);
      letter-spacing: -0.02em;
      line-height: 1.15;
    }
    .brand-tag {
      display: inline-flex;
      align-items: center;
      gap: 4px;
      font-size: 10.5px;
      font-weight: 600;
      color: var(--primary);
      letter-spacing: 0.02em;
      margin-top: 2px;
    }
    .brand-dot {
      width: 6px;
      height: 6px;
      border-radius: 50%;
      background: var(--success);
    }

    .sidebar-nav {
      flex: 1;
      overflow-y: auto;
      padding: 12px 10px 18px;
    }

    .nav-section {
      font-size: 10px;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.08em;
      color: var(--text-faint);
      padding: 14px 12px 6px;
    }

    .nav-link {
      display: flex;
      align-items: center;
      gap: 10px;
      padding: 8.5px 11px;
      border-radius: 8px;
      color: var(--text-secondary);
      font-weight: 500;
      font-size: 13.5px;
      margin-bottom: 2px;
      position: relative;
      transition: background 0.15s ease, color 0.15s ease;
    }

    .nav-link svg {
      width: 17px;
      height: 17px;
      flex-shrink: 0;
      stroke: currentColor;
      opacity: 0.78;
      transition: opacity 0.15s ease;
    }

    .nav-link:hover {
      background: var(--bg-subtle);
      color: var(--text-primary);
      opacity: 1;
    }
    .nav-link:hover svg { opacity: 1; }

    .nav-link.active {
      background: var(--primary-soft);
      color: var(--primary);
      font-weight: 600;
    }
    .nav-link.active svg { opacity: 1; stroke: var(--primary); }
    .nav-link.active::before {
      content: '';
      position: absolute;
      left: -10px;
      top: 7px;
      bottom: 7px;
      width: 3px;
      border-radius: 0 4px 4px 0;
      background: var(--primary);
    }

    .sidebar-footer {
      padding: 12px;
      border-top: 1px solid var(--border);
      background: #fafbfc;
    }

    .user-card {
      display: flex;
      align-items: center;
      gap: 10px;
      padding: 8px;
      border-radius: 10px;
      background: var(--bg-surface);
      border: 1px solid var(--border);
      box-shadow: var(--shadow-xs);
    }

    .avatar {
      width: 34px;
      height: 34px;
      border-radius: 9px;
      display: grid;
      place-items: center;
      color: #fff;
      font-weight: 700;
      font-size: 12px;
      flex-shrink: 0;
      letter-spacing: 0.02em;
    }

    .user-meta { min-width: 0; flex: 1; }
    .user-name {
      font-weight: 700;
      font-size: 12.5px;
      color: var(--text-primary);
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
    }
    .user-role {
      font-size: 10.5px;
      font-weight: 500;
      color: var(--text-muted);
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
    }

    .logout-icon-btn {
      width: 30px;
      height: 30px;
      border-radius: 7px;
      display: grid;
      place-items: center;
      color: var(--text-muted);
      border: 1px solid transparent;
      transition: all 0.15s ease;
    }
    .logout-icon-btn:hover {
      background: var(--danger-soft);
      color: var(--danger);
      border-color: #fecdd3;
      opacity: 1;
    }

    /* ---- Main Column ---- */
    .crm-main {
      flex: 1;
      margin-left: var(--sidebar-w);
      display: flex;
      flex-direction: column;
      min-width: 0;
    }

    .crm-topbar {
      background: rgba(255, 255, 255, 0.88);
      backdrop-filter: blur(10px);
      -webkit-backdrop-filter: blur(10px);
      border-bottom: 1px solid var(--border);
      padding: 12px 28px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 16px;
      position: sticky;
      top: 0;
      z-index: 30;
    }

    .topbar-left { display: flex; align-items: center; gap: 12px; min-width: 0; }
    .topbar-right { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; }
    .global-search { position: relative; width: 260px; }
    .global-search-input {
      width: 100%; padding: 8px 52px 8px 34px; border: 1px solid var(--border); border-radius: 9px;
      background: var(--bg-subtle); font-size: 13.5px; font-family: inherit; color: var(--text-primary); transition: all 0.15s;
    }
    .global-search-input:focus { outline: none; background: var(--bg-surface); border-color: var(--primary); box-shadow: 0 0 0 3px rgba(79,70,229,0.14); }
    .global-search-icon { position: absolute; left: 10px; top: 50%; transform: translateY(-50%); color: var(--text-muted); pointer-events: none; display: flex; }
    .global-search-kbd {
      position: absolute; right: 8px; top: 50%; transform: translateY(-50%); font-size: 11px; font-weight: 600;
      color: var(--text-muted); background: var(--bg-surface); border: 1px solid var(--border); border-radius: 5px; padding: 1px 6px; pointer-events: none;
    }
    .topbar-dropdown { position: relative; }
    .topbar-dropdown-menu {
      position: absolute; top: calc(100% + 8px); right: 0; min-width: 220px; background: var(--bg-surface);
      border: 1px solid var(--border); border-radius: 12px; box-shadow: var(--shadow-md);
      display: none; z-index: 60; overflow: hidden;
    }
    .topbar-dropdown-menu.open { display: block; }
    .search-results-menu { left: 0; right: auto; width: 350px; max-height: 380px; overflow-y: auto; }
    .dropdown-head {
      padding: 10px 14px; font-size: 11.5px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.04em;
      color: var(--text-muted); background: var(--bg-subtle); border-bottom: 1px solid var(--border);
      display: flex; align-items: center; justify-content: space-between;
    }
    .dropdown-item {
      display: flex; align-items: center; justify-content: space-between; gap: 10px; padding: 10px 14px;
      color: var(--text-primary); border-bottom: 1px solid var(--border); font-size: 13.5px; transition: background 0.12s;
    }
    .dropdown-item:last-child { border-bottom: none; }
    .dropdown-item:hover { background: var(--bg-subtle); }
    .icon-btn {
      position: relative; width: 34px; height: 34px; border-radius: 8px; border: 1px solid var(--border);
      background: var(--bg-surface); color: var(--text-secondary); display: inline-flex; align-items: center; justify-content: center;
      cursor: pointer; transition: all 0.15s;
    }
    .icon-btn:hover { background: var(--bg-subtle); color: var(--text-primary); }
    .notif-dot {
      position: absolute; top: 6px; right: 7px; width: 8px; height: 8px; border-radius: 50%;
      background: var(--danger); border: 2px solid var(--bg-surface); display: none;
    }
    .notif-dot.visible { display: block; }
    .drawer-backdrop {
      position: fixed; inset: 0; background: rgba(15, 23, 42, 0.45); backdrop-filter: blur(2px);
      z-index: 70; display: none;
    }
    .drawer-backdrop.open { display: block; }
    .crm-drawer {
      position: fixed; top: 0; right: 0; bottom: 0; width: 440px; max-width: 94vw; background: var(--bg-surface);
      color: var(--text-primary); z-index: 80; box-shadow: -12px 0 36px rgba(15, 23, 42, 0.18); display: flex; flex-direction: column;
      transform: translateX(100%); transition: transform 0.22s ease; border-left: 1px solid var(--border);
    }
    .crm-drawer.open { transform: translateX(0); }
    .drawer-header { padding: 18px 22px; border-bottom: 1px solid var(--border); display: flex; align-items: flex-start; justify-content: space-between; gap: 12px; }
    .drawer-title { margin: 0; font-size: 18px; font-weight: 700; color: var(--text-primary); }
    .drawer-sub { font-size: 13px; color: var(--text-muted); margin-top: 2px; }
    .drawer-body { flex: 1; overflow-y: auto; padding: 20px 22px; }
    .drawer-field { padding: 11px 0; border-bottom: 1px solid var(--border); display: flex; justify-content: space-between; gap: 14px; font-size: 14px; }
    .drawer-field-label { color: var(--text-muted); font-weight: 600; font-size: 13px; }
    .drawer-field-val { color: var(--text-primary); text-align: right; font-weight: 500; word-break: break-word; }
    .drawer-footer { padding: 14px 22px; border-top: 1px solid var(--border); background: var(--bg-subtle); display: flex; gap: 10px; justify-content: flex-end; }
    @media (max-width: 768px) { .global-search { display: none; } }
    .page-heading {
      margin: 0;
      font-size: 17px;
      font-weight: 700;
      letter-spacing: -0.02em;
      color: var(--text-primary);
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
    }
    .role-chip {
      display: inline-flex;
      align-items: center;
      gap: 5px;
      padding: 3px 9px;
      border-radius: 999px;
      font-size: 11px;
      font-weight: 600;
      background: var(--bg-subtle);
      color: var(--text-secondary);
      border: 1px solid var(--border);
    }
    .topbar-actions { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }

    .mobile-menu-btn {
      display: none;
      background: var(--bg-surface);
      border: 1px solid var(--border);
      border-radius: 8px;
      padding: 7px 9px;
      cursor: pointer;
      color: var(--text-primary);
    }

    .sidebar-overlay {
      display: none;
      position: fixed;
      inset: 0;
      background: rgba(15, 23, 42, 0.35);
      backdrop-filter: blur(2px);
      z-index: 35;
    }

    .crm-content {
      padding: 24px 28px 36px;
      max-width: 1460px;
      width: 100%;
      margin: 0 auto;
    }

    /* ---- Cards & Grids ---- */
    .card {
      background: var(--bg-surface);
      border: 1px solid var(--border);
      border-radius: var(--radius-lg);
      box-shadow: var(--shadow-xs);
      margin-bottom: 20px;
      overflow: hidden;
    }
    .card-header {
      padding: 15px 20px;
      border-bottom: 1px solid var(--border);
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 12px;
      flex-wrap: wrap;
      background: #ffffff;
    }
    .card-title {
      margin: 0;
      font-size: 14.5px;
      font-weight: 700;
      letter-spacing: -0.015em;
      color: var(--text-primary);
    }
    .card-body { padding: 20px; }

    .grid { display: grid; gap: 18px; }
    .grid-2 { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    .grid-3 { grid-template-columns: repeat(3, minmax(0, 1fr)); }
    .grid-4 { grid-template-columns: repeat(4, minmax(0, 1fr)); }

    /* ---- Buttons ---- */
    .btn {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 6px;
      padding: 8px 14px;
      border-radius: var(--radius-sm);
      font-size: 13px;
      font-weight: 600;
      font-family: inherit;
      border: 1px solid transparent;
      cursor: pointer;
      transition: all 0.15s ease;
      text-decoration: none;
      line-height: 1.25;
      white-space: nowrap;
    }
    .btn svg { width: 14px; height: 14px; }
    .btn-primary {
      background: var(--primary);
      color: #fff;
      box-shadow: 0 1px 2px rgba(79, 70, 229, 0.25);
    }
    .btn-primary:hover { background: var(--primary-hover); transform: translateY(-1px); opacity: 1; }
    .btn-success { background: var(--success); color: #fff; }
    .btn-success:hover { background: #0f766e; opacity: 1; }
    .btn-danger { background: var(--danger); color: #fff; }
    .btn-danger:hover { background: #be123c; opacity: 1; }
    .btn-outline {
      background: var(--bg-surface);
      border-color: var(--border-strong);
      color: var(--text-primary);
      box-shadow: var(--shadow-xs);
    }
    .btn-outline:hover { background: var(--bg-subtle); border-color: #c1c7d2; opacity: 1; }
    .btn-sm { padding: 6px 11px; font-size: 12px; }

    /* ---- Tables ---- */
    .table-wrap { overflow-x: auto; }
    table.crm-table {
      width: 100%;
      border-collapse: collapse;
      font-size: 13px;
      font-variant-numeric: tabular-nums;
    }
    table.crm-table th {
      text-align: left;
      padding: 11px 16px;
      font-size: 11px;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.05em;
      color: var(--text-muted);
      background: #f9fafb;
      border-bottom: 1px solid var(--border);
      white-space: nowrap;
    }
    table.crm-table td {
      padding: 13px 16px;
      border-bottom: 1px solid #f1f3f6;
      vertical-align: middle;
      color: var(--text-secondary);
    }
    table.crm-table td strong { color: var(--text-primary); }
    table.crm-table tbody tr { transition: background 0.12s ease; }
    table.crm-table tbody tr:hover td { background: #fafbff; }
    table.crm-table tbody tr:last-child td { border-bottom: none; }

    /* ---- Badges ---- */
    .badge {
      display: inline-flex;
      align-items: center;
      gap: 5px;
      padding: 3px 9px;
      border-radius: 999px;
      font-size: 11px;
      font-weight: 600;
      white-space: nowrap;
      letter-spacing: 0.01em;
    }
    .badge-primary { background: var(--primary-soft); color: var(--primary); }
    .badge-success { background: var(--success-soft); color: var(--success-text); }
    .badge-warning { background: var(--warning-soft); color: var(--warning-text); }
    .badge-danger  { background: var(--danger-soft); color: var(--danger-text); }
    .badge-info    { background: var(--info-soft); color: var(--info-text); }
    .badge-purple  { background: var(--purple-soft); color: var(--purple-text); }
    .badge-gray    { background: var(--bg-subtle); color: var(--text-secondary); }

    /* ---- Forms ---- */
    .form-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 16px; }
    .form-group { margin-bottom: 14px; }
    .form-group.full { grid-column: 1 / -1; }
    .form-label { display: block; font-size: 12px; font-weight: 600; color: #374151; margin-bottom: 6px; }
    .form-control {
      width: 100%;
      padding: 9px 12px;
      border: 1px solid var(--border-strong);
      border-radius: var(--radius-sm);
      font-size: 13.5px;
      font-family: inherit;
      background: #fff;
      color: var(--text-primary);
      transition: border-color 0.15s ease, box-shadow 0.15s ease;
    }
    .form-control:focus {
      outline: none;
      border-color: var(--primary);
      box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.12);
    }

    .filter-bar {
      display: flex;
      gap: 10px;
      flex-wrap: wrap;
      align-items: center;
      margin-bottom: 18px;
      padding: 12px;
      background: #f9fafb;
      border: 1px solid var(--border);
      border-radius: var(--radius);
    }
    .filter-bar .form-control { width: auto; min-width: 165px; padding: 7px 11px; }

    /* ---- Alerts ---- */
    .alert {
      display: flex;
      align-items: center;
      gap: 10px;
      padding: 12px 16px;
      border-radius: var(--radius);
      margin-bottom: 18px;
      font-weight: 500;
      font-size: 13px;
      border: 1px solid transparent;
    }
    .alert-success { background: var(--success-soft); border-color: #99f6e4; color: #115e59; }
    .alert-error   { background: var(--danger-soft); border-color: #fecdd3; color: #9f1239; }

    /* ---- Night Mode / Dark Theme (Per-User Persisted) ---- */
    html[data-theme="dark"] {
      --bg-canvas: #0b0f19;
      --bg-surface: #111827;
      --bg-subtle: #1e293b;
      --border: #243044;
      --border-strong: #334155;
      --text-primary: #f1f5f9;
      --text-secondary: #cbd5e1;
      --text-muted: #94a3b8;
      --text-faint: #64748b;
      --primary-soft: rgba(79, 70, 229, 0.22);
      --primary-border: rgba(129, 140, 248, 0.45);
      --success-soft: rgba(13, 148, 136, 0.18);
      --success-text: #5eead4;
      --warning-soft: rgba(217, 119, 6, 0.18);
      --warning-text: #fcd34d;
      --danger-soft: rgba(225, 29, 72, 0.18);
      --danger-text: #fda4af;
      --info-soft: rgba(2, 132, 199, 0.18);
      --info-text: #7dd3fc;
      --purple-soft: rgba(124, 58, 237, 0.2);
      --purple-text: #c4b5fd;
    }
    html[data-theme="dark"] .crm-topbar { background: rgba(17, 24, 39, 0.88); }
    html[data-theme="dark"] .sidebar-footer,
    html[data-theme="dark"] .card-header,
    html[data-theme="dark"] .filter-bar,
    html[data-theme="dark"] table.crm-table th { background: #161f31; }
    html[data-theme="dark"] table.crm-table td { border-bottom-color: #1e293b; }
    html[data-theme="dark"] table.crm-table tbody tr:hover td { background: #1a2438; }
    html[data-theme="dark"] .form-control { background: #0f172a; color: #f1f5f9; border-color: #334155; }
    html[data-theme="dark"] .kanban-col { background: #161f31; }
    html[data-theme="dark"] .kanban-card { background: #0f172a; border-color: #243044; }
    html[data-theme="dark"] .kanban-count { background: #1e293b; border-color: #334155; }

    .theme-toggle-btn {
      width: 34px; height: 34px; border-radius: 8px;
      display: grid; place-items: center; cursor: pointer;
      background: var(--bg-surface); border: 1px solid var(--border-strong);
      color: var(--text-secondary); transition: all 0.15s ease;
    }
    .theme-toggle-btn:hover { background: var(--bg-subtle); color: var(--primary); }
    .avatar-img { width: 100%; height: 100%; object-fit: cover; border-radius: inherit; display: block; }

    @media (max-width: 1024px) {
      .grid-4 { grid-template-columns: repeat(2, minmax(0, 1fr)); }
      .grid-3 { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }
    @media (max-width: 820px) {
      .crm-sidebar { transform: translateX(-100%); box-shadow: var(--shadow-md); }
      .crm-sidebar.open { transform: translateX(0); }
      .sidebar-overlay.open { display: block; }
      .crm-main { margin-left: 0; }
      .crm-topbar { padding: 12px 16px; }
      .crm-content { padding: 18px 16px 28px; }
      .mobile-menu-btn { display: inline-flex; }
      .role-chip { display: none; }
      .grid-2, .grid-3, .grid-4, .form-grid { grid-template-columns: 1fr; }
    }
  </style>
  @yield('styles')
</head>
<body>
<div class="sidebar-overlay" id="sidebarOverlay"></div>
<div class="crm-shell">
  <aside class="crm-sidebar" id="crmSidebar">
    <div class="sidebar-brand">
      <!-- Custom Geometric Brand Logo -->
      <svg class="brand-logo" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg" aria-label="Social Amplifiers CRM">
        <defs>
          <linearGradient id="saGrad" x1="0" y1="0" x2="40" y2="40" gradientUnits="userSpaceOnUse">
            <stop offset="0%" stop-color="#4f46e5"/>
            <stop offset="100%" stop-color="#0d9488"/>
          </linearGradient>
        </defs>
        <rect width="40" height="40" rx="10" fill="url(#saGrad)"/>
        <rect x="9" y="21" width="5" height="10" rx="2.5" fill="#ffffff" fill-opacity="0.72"/>
        <rect x="17.5" y="15" width="5" height="16" rx="2.5" fill="#ffffff" fill-opacity="0.9"/>
        <rect x="26" y="9" width="5" height="22" rx="2.5" fill="#ffffff"/>
        <circle cx="11.5" cy="15.5" r="2.5" fill="#99f6e4"/>
        <path d="M13.8 14.2L19 10.6" stroke="#99f6e4" stroke-width="1.8" stroke-linecap="round"/>
      </svg>
      <div class="brand-text">
        <div class="brand-name">AmplifyCRM</div>
        <div class="brand-tag"><span class="brand-dot"></span> Social Amplifiers</div>
      </div>
    </div>

    <nav class="sidebar-nav">
      <div class="nav-section">Workspace</div>
      <a class="nav-link {{ ($activeNav ?? '') === 'dashboard' ? 'active' : '' }}" href="{{ route_url('dashboard') }}">
        <svg viewBox="0 0 24 24" fill="none" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/></svg>
        Dashboard
      </a>

      <div class="nav-section">Sales &amp; Customers</div>
      <a class="nav-link {{ ($activeNav ?? '') === 'leads' ? 'active' : '' }}" href="{{ route_url('leads') }}">
        <svg viewBox="0 0 24 24" fill="none" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
        Leads
      </a>
      <a class="nav-link {{ ($activeNav ?? '') === 'companies' ? 'active' : '' }}" href="{{ route_url('companies') }}">
        <svg viewBox="0 0 24 24" fill="none" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M3 21h18"/><path d="M5 21V7l8-4v18"/><path d="M19 21V11l-6-4"/><path d="M9 9v.01"/><path d="M9 12v.01"/><path d="M9 15v.01"/><path d="M9 18v.01"/></svg>
        Companies
      </a>
      <a class="nav-link {{ ($activeNav ?? '') === 'contacts' ? 'active' : '' }}" href="{{ route_url('contacts') }}">
        <svg viewBox="0 0 24 24" fill="none" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
        Contacts
      </a>
      <a class="nav-link {{ ($activeNav ?? '') === 'deals' ? 'active' : '' }}" href="{{ route_url('deals') }}">
        <svg viewBox="0 0 24 24" fill="none" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M3 3h18v4H3z" opacity=".2"/><rect x="3" y="3" width="5" height="18" rx="1.5"/><rect x="10" y="3" width="5" height="12" rx="1.5"/><rect x="17" y="3" width="4" height="16" rx="1.5"/></svg>
        Deals &amp; Pipeline
      </a>

      <div class="nav-section">Execution &amp; Insights</div>
      <a class="nav-link {{ ($activeNav ?? '') === 'tasks' ? 'active' : '' }}" href="{{ route_url('tasks') }}">
        <svg viewBox="0 0 24 24" fill="none" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
        Tasks &amp; Follow-Ups
      </a>
      <a class="nav-link {{ ($activeNav ?? '') === 'activities' ? 'active' : '' }}" href="{{ route_url('activities') }}">
        <svg viewBox="0 0 24 24" fill="none" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
        Activities Timeline
      </a>
      <a class="nav-link {{ ($activeNav ?? '') === 'reports' ? 'active' : '' }}" href="{{ route_url('reports') }}">
        <svg viewBox="0 0 24 24" fill="none" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/></svg>
        Reports &amp; Analytics
      </a>
      <a class="nav-link {{ ($activeNav ?? '') === 'profile' ? 'active' : '' }}" href="{{ route_url('profile') }}">
        <svg viewBox="0 0 24 24" fill="none" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
        My Profile
      </a>

      @if (RBAC::isAdmin($user))
        <div class="nav-section">Administration</div>
        <a class="nav-link {{ ($activeNav ?? '') === 'admin_users' ? 'active' : '' }}" href="{{ route_url('admin/users') }}">
          <svg viewBox="0 0 24 24" fill="none" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
          Users &amp; Hierarchy
        </a>
        <a class="nav-link {{ ($activeNav ?? '') === 'admin_settings' ? 'active' : '' }}" href="{{ route_url('admin/settings') }}">
          <svg viewBox="0 0 24 24" fill="none" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 1 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 1 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 1 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9c.26.6.85 1 1.51 1H21a2 2 0 1 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg>
          Settings &amp; Fields
        </a>
        <a class="nav-link {{ ($activeNav ?? '') === 'admin_backups' ? 'active' : '' }}" href="{{ route_url('admin/backups') }}">
          <svg viewBox="0 0 24 24" fill="none" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><ellipse cx="12" cy="5" rx="9" ry="3"/><path d="M21 12c0 1.66-4 3-9 3s-9-1.34-9-3"/><path d="M3 5v14c0 1.66 4 3 9 3s9-1.34 9-3V5"/></svg>
          Backups &amp; Security
        </a>
      @endif
    </nav>

    <div class="sidebar-footer">
      @php $navAvatarUrl = user_avatar_url($user); @endphp
      <div class="user-card">
        <a href="{{ route_url('profile') }}" class="avatar" style="background: linear-gradient(135deg, {{ $user['avatar_color'] ?? '#4f46e5' }}, #0d9488); overflow:hidden;" title="Open My Profile">
          @if ($navAvatarUrl)
            <img src="{{ $navAvatarUrl }}" alt="{{ $user['name'] }}" class="avatar-img">
          @else
            {{ strtoupper(substr($user['name'], 0, 2)) }}
          @endif
        </a>
        <a href="{{ route_url('profile') }}" class="user-meta" style="text-decoration:none;">
          <div class="user-name">{{ $user['name'] }}</div>
          <div class="user-role">{{ role_label($user['role']) }}</div>
        </a>
        <a href="{{ route_url('logout') }}" class="logout-icon-btn" title="Sign Out" aria-label="Sign Out">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
        </a>
      </div>
    </div>
  </aside>

  <main class="crm-main">
    <header class="crm-topbar">
      <div class="topbar-left">
        <button type="button" class="mobile-menu-btn" id="mobileMenuBtn" aria-label="Toggle Menu">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
        </button>
        <h1 class="page-heading">@yield('heading', 'CRM Workspace')</h1>
        <span class="role-chip">{{ role_label($user['role']) }}</span>
      </div>
      <div class="topbar-right">
        <div class="global-search" id="globalSearchWrap">
          <span class="global-search-icon">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
          </span>
          <input type="text" class="global-search-input" id="globalSearchInput" placeholder="Search CRM..." autocomplete="off" data-search-url="{{ route_url('search') }}">
          <span class="global-search-kbd">Ctrl K</span>
          <div class="topbar-dropdown-menu search-results-menu" id="globalSearchResults"></div>
        </div>

        <div class="topbar-actions">
          @yield('actions')
          <button type="button" class="theme-toggle-btn" id="themeToggleBtn" data-toggle-url="{{ route_url('profile/theme') }}" title="Toggle Night Mode" aria-label="Toggle Night Mode">
            <svg id="themeIconMoon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg>
            <svg id="themeIconSun" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display:none;"><circle cx="12" cy="12" r="5"/><line x1="12" y1="1" x2="12" y2="3"/><line x1="12" y1="21" x2="12" y2="23"/><line x1="4.22" y1="4.22" x2="5.64" y2="5.64"/><line x1="18.36" y1="18.36" x2="19.78" y2="19.78"/><line x1="1" y1="12" x2="3" y2="12"/><line x1="21" y1="12" x2="23" y2="12"/><line x1="4.22" y1="19.78" x2="5.64" y2="18.36"/><line x1="18.36" y1="5.64" x2="19.78" y2="4.22"/></svg>
          </button>

          <div class="topbar-dropdown">
            <button type="button" class="icon-btn" id="notifBellBtn" title="Tasks &amp; Alerts" data-notif-url="{{ route_url('notifications') }}">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
              <span class="notif-dot" id="notifDot"></span>
            </button>
            <div class="topbar-dropdown-menu" id="notifMenu" style="width:320px;">
              <div class="dropdown-head">
                <span>Follow-Ups &amp; Alerts</span>
                <a href="{{ route_url('tasks') }}" style="font-size:11.5px;">All Tasks</a>
              </div>
              <div id="notifList"><div class="dropdown-item" style="color:var(--text-muted);">Loading...</div></div>
            </div>
          </div>

          <div class="topbar-dropdown">
            <button type="button" class="btn btn-primary btn-sm" id="quickCreateBtn">+ Quick New &#9662;</button>
            <div class="topbar-dropdown-menu" id="quickCreateMenu" style="min-width:190px;">
              <div class="dropdown-head">Create Record</div>
              <a href="{{ route_url('leads/create') }}" class="dropdown-item"><span>&#9733; New Lead</span></a>
              <a href="{{ route_url('contacts/create') }}" class="dropdown-item"><span>&#9786; New Contact</span></a>
              <a href="{{ route_url('companies/create') }}" class="dropdown-item"><span>&#9962; New Company</span></a>
              <a href="{{ route_url('deals/create') }}" class="dropdown-item"><span>&#9670; New Deal</span></a>
            </div>
          </div>
        </div>
      </div>
    </header>

    <div class="crm-content">
      @if (!empty($flash))
        @foreach ($flash as $type => $messages)
          @foreach ($messages as $msg)
            <div class="alert alert-{{ $type === 'error' ? 'error' : 'success' }}">
              @if ($type === 'error')
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
              @else
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
              @endif
              <span>{{ $msg }}</span>
            </div>
          @endforeach
        @endforeach
      @endif

      @yield('content')
    </div>
  </main>
</div>

<div class="drawer-backdrop" id="crmDrawerBackdrop"></div>
<aside class="crm-drawer" id="crmDrawer" aria-hidden="true">
  <div class="drawer-header">
    <div>
      <h3 class="drawer-title" id="crmDrawerTitle">Details</h3>
      <div class="drawer-sub" id="crmDrawerSub"></div>
    </div>
    <button type="button" class="icon-btn" id="crmDrawerClose" aria-label="Close">&times;</button>
  </div>
  <div class="drawer-body" id="crmDrawerBody"></div>
  <div class="drawer-footer">
    <a href="#" class="btn btn-outline" id="crmDrawerEditLink">Edit</a>
    <a href="#" class="btn btn-primary" id="crmDrawerViewLink">Open Full Page</a>
  </div>
</aside>

<script>
  document.addEventListener('DOMContentLoaded', () => {
    const menuBtn = document.getElementById('mobileMenuBtn');
    const sidebar = document.getElementById('crmSidebar');
    const overlay = document.getElementById('sidebarOverlay');
    const toggle = () => {
      sidebar?.classList.toggle('open');
      overlay?.classList.toggle('open');
    };
    if (menuBtn) menuBtn.addEventListener('click', toggle);
    if (overlay) overlay.addEventListener('click', toggle);

    // Night Mode / Dark Theme toggle synced with database
    const themeBtn = document.getElementById('themeToggleBtn');
    const moonIcon = document.getElementById('themeIconMoon');
    const sunIcon  = document.getElementById('themeIconSun');
    const syncThemeIcons = () => {
      const isDark = document.documentElement.getAttribute('data-theme') === 'dark';
      if (moonIcon) moonIcon.style.display = isDark ? 'none' : 'block';
      if (sunIcon)  sunIcon.style.display  = isDark ? 'block' : 'none';
      const sw = document.getElementById('profileThemeSwitch');
      if (sw) sw.checked = isDark;
    };
    syncThemeIcons();
    window.syncThemeIcons = syncThemeIcons;

    if (themeBtn) {
      themeBtn.addEventListener('click', async () => {
        const current = document.documentElement.getAttribute('data-theme') === 'dark' ? 'dark' : 'light';
        const next = current === 'dark' ? 'light' : 'dark';
        document.documentElement.setAttribute('data-theme', next);
        syncThemeIcons();

        const csrf = document.querySelector('meta[name="csrf-token"]')?.content || '';
        try {
          await fetch(themeBtn.dataset.toggleUrl, {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded', 'X-Requested-With': 'XMLHttpRequest' },
            body: new URLSearchParams({ _csrf_token: csrf }).toString(),
          });
        } catch (err) {
          console.error('Failed to persist theme mode', err);
        }
      });
    }

    // Quick Create & Notifications Dropdowns
    const quickBtn = document.getElementById('quickCreateBtn');
    const quickMenu = document.getElementById('quickCreateMenu');
    const notifBtn = document.getElementById('notifBellBtn');
    const notifMenu = document.getElementById('notifMenu');
    const notifList = document.getElementById('notifList');
    const notifDot = document.getElementById('notifDot');

    const closeMenus = () => {
      quickMenu && quickMenu.classList.remove('open');
      notifMenu && notifMenu.classList.remove('open');
    };

    if (quickBtn && quickMenu) {
      quickBtn.addEventListener('click', (e) => {
        e.stopPropagation();
        const wasOpen = quickMenu.classList.contains('open');
        closeMenus();
        if (!wasOpen) quickMenu.classList.add('open');
      });
    }

    window.escapeHtml = (str) => String(str ?? '').replace(/[&<>"']/g, (m) => ({
      '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'
    }[m]));

    const loadNotifications = async () => {
      if (!notifBtn) return;
      try {
        const res = await fetch(notifBtn.dataset.notifUrl);
        const data = await res.json();
        if (data.overdue_count > 0 && notifDot) {
          notifDot.classList.add('visible');
        }
        if (notifList) {
          if (!data.items || data.items.length === 0) {
            notifList.innerHTML = '<div class="dropdown-item" style="color:var(--text-muted);">All caught up! No pending tasks.</div>';
          } else {
            notifList.innerHTML = data.items.map((item) => `
              <a href="${item.url}" class="dropdown-item">
                <div style="min-width:0;">
                  <div style="font-weight:600;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">${window.escapeHtml(item.title)}</div>
                  <div style="font-size:12px;color:${item.is_overdue ? 'var(--danger)' : 'var(--text-muted)'};">
                    ${item.is_overdue ? 'Overdue · ' : 'Due '}${window.escapeHtml(item.due)}
                  </div>
                </div>
                <span class="badge badge-${item.is_overdue ? 'danger' : 'gray'}">${window.escapeHtml(item.priority)}</span>
              </a>
            `).join('');
          }
        }
      } catch (e) {}
    };

    if (notifBtn && notifMenu) {
      loadNotifications();
      notifBtn.addEventListener('click', (e) => {
        e.stopPropagation();
        const wasOpen = notifMenu.classList.contains('open');
        closeMenus();
        if (!wasOpen) {
          notifMenu.classList.add('open');
          loadNotifications();
        }
      });
    }

    // Global Search
    const searchInput = document.getElementById('globalSearchInput');
    const searchResults = document.getElementById('globalSearchResults');
    let searchTimer = null;

    document.addEventListener('keydown', (e) => {
      if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k') {
        e.preventDefault();
        searchInput && searchInput.focus();
      }
      if (e.key === 'Escape') {
        closeMenus();
        searchResults && searchResults.classList.remove('open');
        window.closeCrmDrawer && window.closeCrmDrawer();
      }
    });

    if (searchInput && searchResults) {
      searchInput.addEventListener('input', () => {
        clearTimeout(searchTimer);
        const q = searchInput.value.trim();
        if (q.length < 2) {
          searchResults.classList.remove('open');
          return;
        }
        searchTimer = setTimeout(async () => {
          try {
            const res = await fetch(`${searchInput.dataset.searchUrl}&q=${encodeURIComponent(q)}`);
            const data = await res.json();
            if (!data.results || data.results.length === 0) {
              searchResults.innerHTML = '<div class="dropdown-item" style="color:var(--text-muted);">No matching records found.</div>';
            } else {
              searchResults.innerHTML = data.results.map((r) => `
                <a href="${r.url}" class="dropdown-item">
                  <div style="min-width:0;">
                    <div style="font-weight:600;">${window.escapeHtml(r.title)}</div>
                    <div style="font-size:12px;color:var(--text-muted);">${window.escapeHtml(r.subtitle)}</div>
                  </div>
                  <span class="badge badge-primary">${window.escapeHtml(r.type)}</span>
                </a>
              `).join('');
            }
            searchResults.classList.add('open');
          } catch (e) {}
        }, 220);
      });
    }

    document.addEventListener('click', (e) => {
      if (!e.target.closest('.topbar-dropdown')) closeMenus();
      if (!e.target.closest('#globalSearchWrap')) searchResults && searchResults.classList.remove('open');
    });

    // Shared Quick Preview Drawer
    const drawer = document.getElementById('crmDrawer');
    const drawerBackdrop = document.getElementById('crmDrawerBackdrop');
    const drawerClose = document.getElementById('crmDrawerClose');

    window.closeCrmDrawer = () => {
      drawer && drawer.classList.remove('open');
      drawerBackdrop && drawerBackdrop.classList.remove('open');
    };

    window.openCrmDrawer = ({ title, subtitle, badgeHtml, fields, viewUrl, editUrl }) => {
      document.getElementById('crmDrawerTitle').textContent = title || 'Record Details';
      document.getElementById('crmDrawerSub').textContent = subtitle || '';
      const body = document.getElementById('crmDrawerBody');
      let html = badgeHtml ? `<div style="margin-bottom:14px;">${badgeHtml}</div>` : '';
      html += (fields || []).map(([label, val]) => `
        <div class="drawer-field">
          <span class="drawer-field-label">${window.escapeHtml(label)}</span>
          <span class="drawer-field-val">${window.escapeHtml(val || '—')}</span>
        </div>
      `).join('');
      body.innerHTML = html;

      const viewLink = document.getElementById('crmDrawerViewLink');
      const editLink = document.getElementById('crmDrawerEditLink');
      viewLink.href = viewUrl || '#';
      editLink.href = editUrl || '#';
      editLink.style.display = editUrl ? 'inline-flex' : 'none';

      drawer.classList.add('open');
      drawerBackdrop.classList.add('open');
    };

    drawerClose && drawerClose.addEventListener('click', window.closeCrmDrawer);
    drawerBackdrop && drawerBackdrop.addEventListener('click', window.closeCrmDrawer);
  });
</script>
@yield('scripts')
</body>
</html>
