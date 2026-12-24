<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ Csrf::token() }}">
  <title>{{ $pageTitle ?? APP_NAME }}</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <style>
    :root {
      --bg-page: #f8fafc;
      --bg-card: #ffffff;
      --bg-sidebar: #0f172a;
      --bg-sidebar-end: #131f38;
      --bg-sidebar-hover: rgba(255, 255, 255, 0.07);
      --border: #e2e8f0;
      --text-main: #0f172a;
      --text-muted: #475569;
      --text-light: #94a3b8;
      --primary: #2563eb;
      --primary-hover: #1d4ed8;
      --primary-soft: #eff6ff;
      --success: #10b981;
      --success-soft: #ecfdf5;
      --warning: #f59e0b;
      --warning-soft: #fffbeb;
      --danger: #ef4444;
      --danger-soft: #fef2f2;
      --info: #0ea5e9;
      --info-soft: #f0f9ff;
      --purple: #7c3aed;
      --purple-soft: #f5f3ff;
      --radius: 12px;
      --radius-sm: 8px;
      --shadow-sm: 0 1px 3px rgba(15, 23, 42, 0.06), 0 1px 2px rgba(15, 23, 42, 0.04);
      --sidebar-w: 268px;
      --sidebar-collapsed-w: 76px;
    }
    *, *::before, *::after { box-sizing: border-box; }
    body {
      margin: 0;
      font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
      font-size: 15px;
      line-height: 1.6;
      color: var(--text-main);
      background: var(--bg-page);
      -webkit-font-smoothing: antialiased;
      -moz-osx-font-smoothing: grayscale;
    }
    a { color: var(--primary); text-decoration: none; }
    a:hover { text-decoration: underline; }

    .crm-shell { display: flex; min-height: 100vh; }

    /* Sidebar */
    .crm-sidebar {
      width: var(--sidebar-w);
      background: linear-gradient(180deg, var(--bg-sidebar) 0%, var(--bg-sidebar-end) 100%);
      color: #e2e8f0;
      display: flex;
      flex-direction: column;
      position: fixed;
      inset: 0 auto 0 0;
      z-index: 40;
      border-right: 1px solid rgba(255, 255, 255, 0.06);
      transition: width 0.22s ease, transform 0.22s ease;
    }
    .sidebar-brand {
      padding: 18px 16px;
      border-bottom: 1px solid rgba(255, 255, 255, 0.08);
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 10px;
      min-height: 70px;
    }
    .brand-left { display: flex; align-items: center; gap: 12px; min-width: 0; }
    .brand-mark {
      width: 38px; height: 38px; border-radius: 10px;
      background: linear-gradient(135deg, #3b82f6, #06b6d4);
      display: grid; place-items: center;
      font-weight: 800; color: #fff; font-size: 15px; flex-shrink: 0;
      box-shadow: 0 4px 12px rgba(37, 99, 235, 0.35);
    }
    .brand-text { min-width: 0; }
    .brand-title { font-weight: 700; font-size: 15.5px; color: #fff; line-height: 1.25; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .brand-sub { font-size: 11.5px; color: var(--text-light); white-space: nowrap; }
    .sidebar-collapse-btn {
      background: rgba(255, 255, 255, 0.07);
      border: 1px solid rgba(255, 255, 255, 0.1);
      color: #cbd5e1;
      width: 28px; height: 28px;
      border-radius: 7px;
      display: grid; place-items: center;
      cursor: pointer; flex-shrink: 0;
      transition: background 0.15s, color 0.15s, transform 0.2s;
    }
    .sidebar-collapse-btn:hover { background: rgba(255, 255, 255, 0.14); color: #fff; }

    .sidebar-nav {
      flex: 1;
      overflow-y: auto;
      padding: 12px 10px 16px;
      scrollbar-width: thin;
      scrollbar-color: rgba(148, 163, 184, 0.25) transparent;
    }
    .nav-section {
      font-size: 11px;
      text-transform: uppercase;
      letter-spacing: 0.08em;
      color: #64748b;
      font-weight: 700;
      padding: 14px 12px 6px;
      white-space: nowrap;
      overflow: hidden;
    }
    .nav-section:first-child { padding-top: 4px; }
    .nav-link {
      display: flex;
      align-items: center;
      gap: 12px;
      padding: 10px 12px;
      border-radius: 9px;
      color: #cbd5e1;
      font-size: 14px;
      font-weight: 500;
      margin-bottom: 3px;
      border-left: 3px solid transparent;
      transition: background 0.15s, color 0.15s, border-color 0.15s;
      white-space: nowrap;
    }
    .nav-link:hover {
      background: var(--bg-sidebar-hover);
      color: #ffffff;
      text-decoration: none;
    }
    .nav-link.active {
      background: linear-gradient(90deg, rgba(37, 99, 235, 0.28) 0%, rgba(37, 99, 235, 0.10) 100%);
      color: #ffffff;
      font-weight: 600;
      border-left-color: #3b82f6;
    }
    .nav-icon {
      width: 20px; height: 20px;
      display: inline-flex; align-items: center; justify-content: center;
      flex-shrink: 0; opacity: 0.85;
    }
    .nav-link.active .nav-icon,
    .nav-link:hover .nav-icon { opacity: 1; color: #60a5fa; }
    .nav-label { overflow: hidden; text-overflow: ellipsis; }

    .sidebar-footer {
      padding: 12px;
      border-top: 1px solid rgba(255, 255, 255, 0.08);
      background: rgba(0, 0, 0, 0.22);
    }
    .user-pill {
      display: flex; align-items: center; gap: 10px;
      padding: 8px; border-radius: 10px;
      background: rgba(255, 255, 255, 0.04);
    }
    .avatar {
      width: 36px; height: 36px; border-radius: 50%; display: grid; place-items: center;
      color: #fff; font-weight: 700; font-size: 13px; flex-shrink: 0;
    }
    .user-meta { min-width: 0; flex: 1; }
    .user-name { font-weight: 600; font-size: 13.5px; color: #fff; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; line-height: 1.3; }
    .user-role { font-size: 11.5px; color: #94a3b8; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .logout-btn {
      display: inline-flex; align-items: center; justify-content: center;
      padding: 6px 9px; border-radius: 7px;
      background: rgba(239, 68, 68, 0.14);
      color: #fca5a5;
      border: 1px solid rgba(239, 68, 68, 0.25);
      font-size: 12px; font-weight: 600;
      transition: background 0.15s, color 0.15s;
      flex-shrink: 0;
    }
    .logout-btn:hover { background: #ef4444; color: #fff; text-decoration: none; }

    /* Collapsed Desktop Sidebar */
    body.sidebar-collapsed .crm-sidebar { width: var(--sidebar-collapsed-w); }
    body.sidebar-collapsed .crm-main { margin-left: var(--sidebar-collapsed-w); }
    body.sidebar-collapsed .brand-text,
    body.sidebar-collapsed .nav-section,
    body.sidebar-collapsed .nav-label,
    body.sidebar-collapsed .user-meta { display: none; }
    body.sidebar-collapsed .sidebar-brand { justify-content: center; padding: 18px 10px; flex-direction: column; gap: 10px; }
    body.sidebar-collapsed .sidebar-collapse-btn { transform: rotate(180deg); }
    body.sidebar-collapsed .nav-link { justify-content: center; padding: 11px; border-left-width: 0; }
    body.sidebar-collapsed .nav-link.active { border-radius: 10px; background: var(--primary); }
    body.sidebar-collapsed .nav-link.active .nav-icon { color: #fff; }
    body.sidebar-collapsed .user-pill { flex-direction: column; gap: 8px; padding: 6px; }

    .sidebar-backdrop {
      display: none;
      position: fixed;
      inset: 0;
      background: rgba(15, 23, 42, 0.55);
      backdrop-filter: blur(2px);
      z-index: 35;
    }
    .sidebar-backdrop.open { display: block; }

    /* Main Content */
    .crm-main { flex: 1; margin-left: var(--sidebar-w); display: flex; flex-direction: column; min-width: 0; transition: margin-left 0.22s ease; }
    .crm-topbar {
      background: var(--bg-card); border-bottom: 1px solid var(--border); padding: 12px 26px;
      display: flex; align-items: center; justify-content: space-between; gap: 16px; position: sticky; top: 0; z-index: 30;
    }
    .topbar-left { display: flex; align-items: center; gap: 12px; min-width: 0; }
    .page-heading { margin: 0; font-size: 19px; font-weight: 700; color: var(--text-main); letter-spacing: -0.01em; white-space: nowrap; }
    .topbar-right { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; }
    .topbar-actions { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }

    /* Global Search */
    .global-search { position: relative; width: 290px; }
    .global-search-input {
      width: 100%; padding: 8px 54px 8px 34px; border: 1px solid var(--border); border-radius: 9px;
      background: #f8fafc; font-size: 13.5px; font-family: inherit; color: var(--text-main); transition: all 0.15s;
    }
    .global-search-input:focus { outline: none; background: #fff; border-color: var(--primary); box-shadow: 0 0 0 3px rgba(37,99,235,0.12); }
    .global-search-icon { position: absolute; left: 10px; top: 50%; transform: translateY(-50%); color: var(--text-light); pointer-events: none; display: flex; }
    .global-search-kbd {
      position: absolute; right: 8px; top: 50%; transform: translateY(-50%); font-size: 11px; font-weight: 600;
      color: var(--text-muted); background: #fff; border: 1px solid var(--border); border-radius: 5px; padding: 1px 6px; pointer-events: none;
    }
    .topbar-dropdown-menu {
      position: absolute; top: calc(100% + 8px); right: 0; min-width: 280px; background: #fff;
      border: 1px solid var(--border); border-radius: 12px; box-shadow: 0 14px 35px rgba(15, 23, 42, 0.12);
      display: none; z-index: 60; overflow: hidden;
    }
    .topbar-dropdown-menu.open { display: block; }
    .search-results-menu { left: 0; right: auto; width: 360px; max-height: 380px; overflow-y: auto; }
    .dropdown-item {
      display: flex; align-items: center; justify-content: space-between; gap: 10px; padding: 10px 14px;
      color: var(--text-main); border-bottom: 1px solid #f1f5f9; font-size: 13.5px; transition: background 0.12s;
    }
    .dropdown-item:last-child { border-bottom: none; }
    .dropdown-item:hover { background: #f8fafc; text-decoration: none; }
    .dropdown-head {
      padding: 10px 14px; font-size: 12px; font-weight: 700; text-transform: uppercase;
      letter-spacing: 0.04em; color: var(--text-muted); background: #f8fafc; border-bottom: 1px solid var(--border);
      display: flex; align-items: center; justify-content: space-between;
    }
    .topbar-dropdown { position: relative; }
    .icon-btn {
      position: relative; width: 36px; height: 36px; border-radius: 9px; border: 1px solid var(--border);
      background: #fff; color: var(--text-muted); display: inline-flex; align-items: center; justify-content: center;
      cursor: pointer; transition: all 0.15s;
    }
    .icon-btn:hover { background: #f8fafc; color: var(--text-main); }
    .notif-dot {
      position: absolute; top: 6px; right: 7px; width: 8px; height: 8px; border-radius: 50%;
      background: var(--danger); border: 2px solid #fff; display: none;
    }
    .notif-dot.visible { display: block; }

    /* Quick Preview Side Drawer */
    .drawer-backdrop {
      position: fixed; inset: 0; background: rgba(15, 23, 42, 0.45); backdrop-filter: blur(2px);
      z-index: 70; display: none;
    }
    .drawer-backdrop.open { display: block; }
    .crm-drawer {
      position: fixed; top: 0; right: 0; bottom: 0; width: 440px; max-width: 94vw; background: #fff;
      z-index: 80; box-shadow: -12px 0 36px rgba(15, 23, 42, 0.16); display: flex; flex-direction: column;
      transform: translateX(100%); transition: transform 0.22s ease;
    }
    .crm-drawer.open { transform: translateX(0); }
    .drawer-header {
      padding: 18px 22px; border-bottom: 1px solid var(--border); display: flex; align-items: flex-start; justify-content: space-between; gap: 12px;
    }
    .drawer-title { margin: 0; font-size: 18px; font-weight: 700; color: var(--text-main); }
    .drawer-sub { font-size: 13px; color: var(--text-muted); margin-top: 2px; }
    .drawer-body { flex: 1; overflow-y: auto; padding: 20px 22px; }
    .drawer-field { padding: 11px 0; border-bottom: 1px solid #f1f5f9; display: flex; justify-content: space-between; gap: 14px; font-size: 14px; }
    .drawer-field-label { color: var(--text-muted); font-weight: 600; font-size: 13px; }
    .drawer-field-val { color: var(--text-main); text-align: right; font-weight: 500; word-break: break-word; }
    .drawer-footer { padding: 14px 22px; border-top: 1px solid var(--border); background: #f8fafc; display: flex; gap: 10px; justify-content: flex-end; }
    .mobile-menu-btn {
      display: none; background: #fff; border: 1px solid var(--border); border-radius: 8px;
      padding: 7px 11px; cursor: pointer; font-size: 16px; color: var(--text-main);
    }
    .crm-content { padding: 26px; max-width: 1440px; width: 100%; margin: 0 auto; }

    /* Cards, Tables, Forms */
    .card { background: var(--bg-card); border: 1px solid var(--border); border-radius: var(--radius); box-shadow: var(--shadow-sm); margin-bottom: 22px; }
    .card-header { padding: 16px 20px; border-bottom: 1px solid var(--border); display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap; }
    .card-title { margin: 0; font-size: 16px; font-weight: 700; color: var(--text-main); }
    .card-body { padding: 20px; }
    .grid { display: grid; gap: 18px; }
    .grid-2 { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    .grid-3 { grid-template-columns: repeat(3, minmax(0, 1fr)); }
    .grid-4 { grid-template-columns: repeat(4, minmax(0, 1fr)); }
    .btn {
      display: inline-flex; align-items: center; justify-content: center; gap: 6px; padding: 9px 15px;
      border-radius: var(--radius-sm); font-size: 13.5px; font-weight: 600; border: 1px solid transparent;
      cursor: pointer; transition: all 0.15s; text-decoration: none; line-height: 1.3; font-family: inherit;
    }
    .btn:hover { text-decoration: none; }
    .btn-primary { background: var(--primary); color: #fff; }
    .btn-primary:hover { background: var(--primary-hover); }
    .btn-success { background: var(--success); color: #fff; }
    .btn-danger { background: var(--danger); color: #fff; }
    .btn-outline { background: #fff; border-color: var(--border); color: var(--text-main); }
    .btn-outline:hover { background: #f8fafc; }
    .btn-sm { padding: 6px 12px; font-size: 12.5px; }
    .table-wrap { overflow-x: auto; }
    table.crm-table { width: 100%; border-collapse: collapse; font-size: 14px; }
    table.crm-table th {
      text-align: left; padding: 12px 16px; font-size: 12px; text-transform: uppercase;
      letter-spacing: 0.04em; color: var(--text-muted); background: #f8fafc; border-bottom: 1px solid var(--border); white-space: nowrap; font-weight: 700;
    }
    table.crm-table td { padding: 14px 16px; border-bottom: 1px solid var(--border); vertical-align: middle; color: var(--text-main); }
    table.crm-table tr:hover td { background: #f8fafc; }
    .badge { display: inline-flex; align-items: center; gap: 4px; padding: 3px 10px; border-radius: 999px; font-size: 12px; font-weight: 600; white-space: nowrap; }
    .badge-primary { background: var(--primary-soft); color: var(--primary); }
    .badge-success { background: var(--success-soft); color: #047857; }
    .badge-warning { background: var(--warning-soft); color: #b45309; }
    .badge-danger  { background: var(--danger-soft); color: #b91c1c; }
    .badge-info    { background: var(--info-soft); color: #0369a1; }
    .badge-purple  { background: var(--purple-soft); color: var(--purple); }
    .badge-gray    { background: #f1f5f9; color: #475569; }
    .form-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 16px; }
    .form-group { margin-bottom: 16px; }
    .form-group.full { grid-column: 1 / -1; }
    .form-label { display: block; font-size: 13.5px; font-weight: 600; color: #334155; margin-bottom: 6px; }
    .form-control {
      width: 100%; padding: 10px 13px; border: 1px solid #cbd5e1; border-radius: var(--radius-sm);
      font-size: 14px; font-family: inherit; background: #fff; color: var(--text-main); line-height: 1.5;
    }
    .form-control:focus { outline: none; border-color: var(--primary); box-shadow: 0 0 0 3px rgba(37,99,235,0.12); }
    .filter-bar { display: flex; gap: 10px; flex-wrap: wrap; align-items: center; margin-bottom: 16px; }
    .filter-bar .form-control { width: auto; min-width: 175px; }
    .alert { padding: 13px 16px; border-radius: var(--radius-sm); margin-bottom: 18px; font-weight: 500; font-size: 14px; border: 1px solid transparent; }
    .alert-success { background: var(--success-soft); border-color: #a7f3d0; color: #065f46; }
    .alert-error   { background: var(--danger-soft); border-color: #fecaca; color: #991b1b; }

    @media (max-width: 960px) {
      .grid-4 { grid-template-columns: repeat(2, minmax(0, 1fr)); }
      .grid-3 { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }
    @media (max-width: 768px) {
      .crm-sidebar { transform: translateX(-100%); width: var(--sidebar-w) !important; }
      .crm-sidebar.open { transform: translateX(0); }
      .sidebar-collapse-btn { display: none; }
      .crm-main { margin-left: 0 !important; }
      .mobile-menu-btn { display: inline-flex; }
      .crm-topbar { padding: 12px 16px; }
      .global-search { display: none; }
      .crm-content { padding: 16px; }
      .grid-2, .grid-3, .grid-4, .form-grid { grid-template-columns: 1fr; }
    }
  </style>
  @yield('styles')
</head>
<body>
<div class="crm-shell">
  <div class="sidebar-backdrop" id="sidebarBackdrop"></div>
  <aside class="crm-sidebar" id="crmSidebar">
    <div class="sidebar-brand">
      <div class="brand-left">
        <div class="brand-mark">SA</div>
        <div class="brand-text">
          <div class="brand-title">Social Amplifiers</div>
          <div class="brand-sub">CRM Platform v{{ APP_VERSION }}</div>
        </div>
      </div>
      <button type="button" class="sidebar-collapse-btn" id="sidebarCollapseBtn" title="Toggle Sidebar" aria-label="Toggle Sidebar">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"/></svg>
      </button>
    </div>

    <nav class="sidebar-nav">
      <div class="nav-section">Workspace</div>
      <a class="nav-link {{ ($activeNav ?? '') === 'dashboard' ? 'active' : '' }}" href="{{ route_url('dashboard') }}" title="Dashboard">
        <span class="nav-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="9" rx="1"/><rect x="14" y="3" width="7" height="5" rx="1"/><rect x="14" y="12" width="7" height="9" rx="1"/><rect x="3" y="16" width="7" height="5" rx="1"/></svg></span>
        <span class="nav-label">Dashboard</span>
      </a>

      <div class="nav-section">Sales &amp; Customers</div>
      <a class="nav-link {{ ($activeNav ?? '') === 'leads' ? 'active' : '' }}" href="{{ route_url('leads') }}" title="Leads">
        <span class="nav-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg></span>
        <span class="nav-label">Leads</span>
      </a>
      <a class="nav-link {{ ($activeNav ?? '') === 'companies' ? 'active' : '' }}" href="{{ route_url('companies') }}" title="Companies">
        <span class="nav-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 21h18"/><path d="M5 21V7l8-4v18"/><path d="M19 21V11l-6-4"/><path d="M9 9v.01"/><path d="M9 12v.01"/><path d="M9 15v.01"/><path d="M9 18v.01"/></svg></span>
        <span class="nav-label">Companies</span>
      </a>
      <a class="nav-link {{ ($activeNav ?? '') === 'contacts' ? 'active' : '' }}" href="{{ route_url('contacts') }}" title="Contacts">
        <span class="nav-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg></span>
        <span class="nav-label">Contacts</span>
      </a>
      <a class="nav-link {{ ($activeNav ?? '') === 'deals' ? 'active' : '' }}" href="{{ route_url('deals') }}" title="Deals &amp; Pipeline">
        <span class="nav-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg></span>
        <span class="nav-label">Deals &amp; Pipeline</span>
      </a>

      <div class="nav-section">Execution &amp; Insights</div>
      <a class="nav-link {{ ($activeNav ?? '') === 'tasks' ? 'active' : '' }}" href="{{ route_url('tasks') }}" title="Tasks &amp; Follow-Ups">
        <span class="nav-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg></span>
        <span class="nav-label">Tasks &amp; Follow-Ups</span>
      </a>
      <a class="nav-link {{ ($activeNav ?? '') === 'activities' ? 'active' : '' }}" href="{{ route_url('activities') }}" title="Activities Timeline">
        <span class="nav-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg></span>
        <span class="nav-label">Activities Timeline</span>
      </a>
      <a class="nav-link {{ ($activeNav ?? '') === 'reports' ? 'active' : '' }}" href="{{ route_url('reports') }}" title="Reports &amp; Analytics">
        <span class="nav-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/></svg></span>
        <span class="nav-label">Reports &amp; Analytics</span>
      </a>

      @if (RBAC::isAdmin($user))
        <div class="nav-section">Level 1 · Administration</div>
        <a class="nav-link {{ ($activeNav ?? '') === 'admin_users' ? 'active' : '' }}" href="{{ route_url('admin/users') }}" title="Users &amp; Hierarchy">
          <span class="nav-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg></span>
          <span class="nav-label">Users &amp; Hierarchy</span>
        </a>
        <a class="nav-link {{ ($activeNav ?? '') === 'admin_settings' ? 'active' : '' }}" href="{{ route_url('admin/settings') }}" title="Settings &amp; Fields">
          <span class="nav-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg></span>
          <span class="nav-label">Settings &amp; Fields</span>
        </a>
        <a class="nav-link {{ ($activeNav ?? '') === 'admin_backups' ? 'active' : '' }}" href="{{ route_url('admin/backups') }}" title="Backups &amp; Security">
          <span class="nav-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg></span>
          <span class="nav-label">Backups &amp; Security</span>
        </a>
      @endif
    </nav>

    <div class="sidebar-footer">
      <div class="user-pill">
        <div class="avatar" style="background: {{ $user['avatar_color'] ?? '#2563eb' }}">
          {{ strtoupper(substr($user['name'], 0, 2)) }}
        </div>
        <div class="user-meta">
          <div class="user-name">{{ $user['name'] }}</div>
          <div class="user-role">{{ role_label($user['role']) }}</div>
        </div>
        <a href="{{ route_url('logout') }}" class="logout-btn" title="Sign Out" aria-label="Sign Out">
          <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
        </a>
      </div>
    </div>
  </aside>

  <main class="crm-main">
    <header class="crm-topbar">
      <div class="topbar-left">
        <button type="button" class="mobile-menu-btn" id="mobileMenuBtn" aria-label="Open menu">&#9776;</button>
        <h1 class="page-heading">@yield('heading', 'CRM Workspace')</h1>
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
          <div class="topbar-dropdown">
            <button type="button" class="btn btn-primary btn-sm" id="quickCreateBtn">+ Quick New &#9662;</button>
            <div class="topbar-dropdown-menu" id="quickCreateMenu" style="min-width:200px;">
              <div class="dropdown-head">Create Record</div>
              <a href="{{ route_url('leads/create') }}" class="dropdown-item"><span>&#9733; New Lead</span></a>
              <a href="{{ route_url('contacts/create') }}" class="dropdown-item"><span>&#9786; New Contact</span></a>
              <a href="{{ route_url('companies/create') }}" class="dropdown-item"><span>&#9962; New Company</span></a>
              <a href="{{ route_url('deals/create') }}" class="dropdown-item"><span>&#9670; New Deal</span></a>
            </div>
          </div>

          <div class="topbar-dropdown">
            <button type="button" class="icon-btn" id="notifBellBtn" title="Tasks &amp; Alerts" data-notif-url="{{ route_url('notifications') }}">
              <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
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
        </div>
      </div>
    </header>

    <div class="crm-content">
      @if (!empty($flash))
        @foreach ($flash as $type => $messages)
          @foreach ($messages as $msg)
            <div class="alert alert-{{ $type === 'error' ? 'error' : 'success' }}">{{ $msg }}</div>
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
    const backdrop = document.getElementById('sidebarBackdrop');
    const collapseBtn = document.getElementById('sidebarCollapseBtn');

    if (localStorage.getItem('crm_sidebar_collapsed') === '1') {
      document.body.classList.add('sidebar-collapsed');
    }

    if (collapseBtn) {
      collapseBtn.addEventListener('click', () => {
        document.body.classList.toggle('sidebar-collapsed');
        localStorage.setItem(
          'crm_sidebar_collapsed',
          document.body.classList.contains('sidebar-collapsed') ? '1' : '0'
        );
      });
    }

    const closeMobileMenu = () => {
      sidebar && sidebar.classList.remove('open');
      backdrop && backdrop.classList.remove('open');
    };

    if (menuBtn && sidebar) {
      menuBtn.addEventListener('click', () => {
        sidebar.classList.toggle('open');
        backdrop && backdrop.classList.toggle('open');
      });
    }
    if (backdrop) {
      backdrop.addEventListener('click', closeMobileMenu);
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
                  <div style="font-weight:600;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">${escapeHtml(item.title)}</div>
                  <div style="font-size:12px;color:${item.is_overdue ? 'var(--danger)' : 'var(--text-muted)'};">
                    ${item.is_overdue ? 'Overdue · ' : 'Due '}${escapeHtml(item.due)}
                  </div>
                </div>
                <span class="badge badge-${item.is_overdue ? 'danger' : 'gray'}">${escapeHtml(item.priority)}</span>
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
        closeCrmDrawer();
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
                    <div style="font-weight:600;">${escapeHtml(r.title)}</div>
                    <div style="font-size:12px;color:var(--text-muted);">${escapeHtml(r.subtitle)}</div>
                  </div>
                  <span class="badge badge-primary">${escapeHtml(r.type)}</span>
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

    window.escapeHtml = (str) => String(str ?? '').replace(/[&<>"']/g, (m) => ({
      '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'
    }[m]));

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
          <span class="drawer-field-label">${escapeHtml(label)}</span>
          <span class="drawer-field-val">${escapeHtml(val || '—')}</span>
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

    drawerClose && drawerClose.addEventListener('click', closeCrmDrawer);
    drawerBackdrop && drawerBackdrop.addEventListener('click', closeCrmDrawer);
  });
</script>
@yield('scripts')
</body>
</html>
