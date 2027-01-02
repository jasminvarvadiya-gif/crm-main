@php
  $__crmSettings = [];
  try {
    $__crmSettings = AdminSettings::getSettings();
  } catch (Throwable) {}
  $__globalTheme = $__crmSettings['project_color_theme'] ?? 'role';
  $__userTheme   = $user['theme_color'] ?? 'auto';

  // Per-user personal color takes priority over Admin's global default!
  if ($__userTheme !== 'auto' && $__userTheme !== '') {
    $__projectTheme = $__userTheme;
    $__rawHex = (string)($user['custom_color'] ?? '');
  } else {
    $__projectTheme = $__globalTheme;
    $__rawHex = (string)($__crmSettings['custom_primary_color'] ?? '');
  }
  $__customColor = preg_match('/^#[0-9a-fA-F]{6}$/', $__rawHex) ? $__rawHex : '#0f4c45';
@endphp
<!DOCTYPE html>
<html lang="en" data-role="{{ $user['role'] ?? 'member' }}" data-project-theme="{{ $__projectTheme }}" data-theme="{{ ($user['theme_mode'] ?? 'light') === 'dark' ? 'dark' : 'light' }}">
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
       Social Amplifiers CRM — Forest Obsidian & Signal Emerald (v4)
       ===================================================================== */
    :root {
      --bg-canvas: #ebe2ca;
      --bg-surface: #f4edd9;
      --bg-subtle: #e2d6b9;
      --border: #d5c7a4;
      --border-strong: #c0b088;

      --text-primary: #2b2416;
      --text-secondary: #4d4129;
      --text-muted: #6f6043;
      --text-faint: #948464;

      --primary: #0f4c45;
      --primary-hover: #0a3631;
      --primary-soft: #e6f4f1;
      --primary-border: #99d5cc;

      --accent: #10b981;
      --accent-soft: #ecfdf5;

      --success: #059669;
      --success-soft: #ecfdf5;
      --success-text: #047857;

      --warning: #d97706;
      --warning-soft: #fffbeb;
      --warning-text: #b45309;

      --danger: #dc2626;
      --danger-soft: #fef2f2;
      --danger-text: #b91c1c;

      --info: #0284c7;
      --info-soft: #f0f9ff;
      --info-text: #0369a1;

      --purple: #6d28d9;
      --purple-soft: #f5f3ff;
      --purple-text: #5b21b6;

      --sidebar-bg: #0c1f1d;
      --sidebar-border: rgba(255, 255, 255, 0.08);
      --sidebar-hover: rgba(255, 255, 255, 0.07);
      --sidebar-text: #b6c7c4;
      --sidebar-active-bg: rgba(16, 185, 129, 0.16);
      --sidebar-active-text: #6ee7b7;

      --radius-lg: 15px;
      --radius: 10px;
      --radius-sm: 8px;
      --shadow-xs: 0 1px 2px rgba(43, 36, 22, 0.05);
      --shadow-sm: 0 4px 12px rgba(43, 36, 22, 0.07), 0 1px 2px rgba(43, 36, 22, 0.04);
      --shadow-md: 0 14px 32px rgba(43, 36, 22, 0.14);
      --sidebar-w: 256px;
      --sidebar-collapsed-w: 74px;
      --text-main: var(--text-primary);
      --bg-card: var(--bg-surface);
      --font-sans: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
    }

    /* ---- Role-Specific Signature Accent Colors ---- */
    /* Level 1: Administrator (Amber Gold) */
    html[data-role="admin"] {
      --primary: #b45309;
      --primary-hover: #92400e;
      --primary-soft: #fffbeb;
      --primary-border: #fcd34d;
      --accent: #f59e0b;
      --accent-soft: #fef3c7;
      --accent-glow: rgba(245, 158, 11, 0.22);
    }
    html[data-role="admin"][data-theme="dark"] {
      --primary: #f59e0b;
      --primary-hover: #d97706;
      --primary-soft: rgba(245, 158, 11, 0.16);
      --primary-border: rgba(251, 191, 36, 0.42);
      --accent: #fbbf24;
      --accent-glow: rgba(251, 191, 36, 0.25);
    }

    /* Level 2: Manager (Sapphire / Ocean Blue) */
    html[data-role="manager"] {
      --primary: #1d4ed8;
      --primary-hover: #1e40af;
      --primary-soft: #eff6ff;
      --primary-border: #93c5fd;
      --accent: #0ea5e9;
      --accent-soft: #e0f2fe;
      --accent-glow: rgba(14, 165, 233, 0.2);
    }
    html[data-role="manager"][data-theme="dark"] {
      --primary: #38bdf8;
      --primary-hover: #0ea5e9;
      --primary-soft: rgba(56, 189, 248, 0.15);
      --primary-border: rgba(56, 189, 248, 0.4);
      --accent: #38bdf8;
      --accent-glow: rgba(56, 189, 248, 0.24);
    }

    /* Level 3: Team Member (Signal Emerald) */
    html[data-role="member"] {
      --accent-glow: rgba(16, 185, 129, 0.2);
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

    /* ---- Clean Floating Light Sidebar (No Heavy BG Color) ---- */
    .crm-sidebar {
      width: var(--sidebar-w);
      background: var(--bg-surface);
      border: 1px solid var(--border);
      border-radius: 18px;
      box-shadow: var(--shadow-sm);
      display: flex;
      flex-direction: column;
      position: fixed;
      top: 12px;
      bottom: 12px;
      left: 12px;
      z-index: 40;
      overflow: hidden;
      transition: transform 0.22s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .sidebar-brand {
      padding: 18px 16px 15px;
      display: flex;
      align-items: center;
      gap: 11px;
      border-bottom: 1px dashed var(--border-strong);
    }

    .brand-logo {
      width: 36px;
      height: 36px;
      flex-shrink: 0;
      border-radius: 10px;
      display: block;
      box-shadow: 0 5px 14px var(--accent-glow, rgba(16, 185, 129, 0.25));
      transition: box-shadow 0.2s ease;
    }

    .brand-text { min-width: 0; }
    .brand-name {
      font-size: 14.5px;
      font-weight: 800;
      color: var(--text-primary);
      letter-spacing: -0.025em;
      line-height: 1.15;
    }
    .brand-tag {
      display: inline-flex;
      align-items: center;
      gap: 5px;
      font-size: 10.5px;
      font-weight: 600;
      color: var(--text-muted);
      letter-spacing: 0.02em;
      margin-top: 2px;
    }
    .brand-dot {
      width: 6px;
      height: 6px;
      border-radius: 50%;
      background: var(--accent, #10b981);
      box-shadow: 0 0 0 3px var(--accent-glow, rgba(16, 185, 129, 0.18));
    }

    .sidebar-nav {
      flex: 1;
      overflow-y: auto;
      padding: 10px 10px 14px;
      scrollbar-width: none;
      -ms-overflow-style: none;
    }
    .sidebar-nav::-webkit-scrollbar { display: none; }

    /* Smooth scrolling & hidden scrollbars across layout while preserving scroll */
    html, body {
      scrollbar-width: none;
      -ms-overflow-style: none;
    }
    html.lenis, html.lenis body { height: auto; }
    .lenis.lenis-smooth { scroll-behavior: auto !important; }
    .lenis.lenis-smooth [data-lenis-prevent] { overscroll-behavior: contain; }
    .lenis.lenis-stopped { overflow: hidden; }
    .lenis.lenis-smooth iframe { pointer-events: none; }
    .sidebar-nav, .table-wrap, .kanban-board, .search-results-menu, .drawer-body {
      scroll-behavior: smooth;
      -webkit-overflow-scrolling: touch;
      scrollbar-width: none;
      -ms-overflow-style: none;
    }
    .sidebar-nav, .drawer-body, .search-results-menu {
      overscroll-behavior: contain;
    }
    html::-webkit-scrollbar,
    body::-webkit-scrollbar,
    .table-wrap::-webkit-scrollbar,
    .kanban-board::-webkit-scrollbar,
    .search-results-menu::-webkit-scrollbar,
    .drawer-body::-webkit-scrollbar { display: none; }

    .nav-section {
      font-size: 9.5px;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.11em;
      color: var(--text-faint);
      padding: 14px 10px 6px;
      display: flex;
      align-items: center;
      gap: 8px;
    }
    .nav-section::after {
      content: '';
      flex: 1;
      height: 1px;
      background: var(--border);
    }

    .nav-link {
      display: flex;
      align-items: center;
      gap: 10px;
      padding: 7.5px 10px;
      border-radius: 11px;
      color: var(--text-secondary);
      font-weight: 500;
      font-size: 13px;
      margin-bottom: 3px;
      border: 1px solid transparent;
      position: relative;
      transition: all 0.16s ease;
    }

    .nav-link svg {
      width: 17px;
      height: 17px;
      flex-shrink: 0;
      stroke: currentColor;
      opacity: 0.72;
      transition: all 0.16s ease;
    }

    .nav-link:hover {
      background: var(--bg-canvas);
      border-color: var(--border);
      color: var(--text-primary);
      transform: translateX(2px);
      opacity: 1;
    }
    .nav-link:hover svg { opacity: 1; color: var(--primary); }

    .nav-link.active {
      background: var(--bg-surface);
      border-color: var(--border-strong);
      color: var(--text-primary);
      font-weight: 700;
      box-shadow: 0 3px 10px rgba(15, 23, 42, 0.06);
    }
    .nav-link.active svg { opacity: 1; stroke: var(--accent, #10b981); }
    .nav-link.active::after {
      content: '';
      width: 6px;
      height: 6px;
      border-radius: 50%;
      background: var(--accent, #10b981);
      margin-left: auto;
      box-shadow: 0 0 0 3px var(--accent-glow, rgba(16, 185, 129, 0.18));
    }

    .sidebar-footer {
      padding: 10px;
      border-top: 1px dashed var(--border-strong);
      background: transparent;
    }

    .user-card {
      display: flex;
      align-items: center;
      gap: 10px;
      padding: 8px;
      border-radius: 12px;
      background: var(--bg-canvas);
      border: 1px solid var(--border);
    }

    .avatar {
      width: 34px;
      height: 34px;
      border-radius: 10px;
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
      border-radius: 8px;
      display: grid;
      place-items: center;
      color: var(--text-muted);
      border: 1px solid transparent;
      transition: all 0.15s ease;
    }
    .logout-icon-btn:hover {
      background: var(--danger-soft);
      color: var(--danger);
      border-color: #fecaca;
      opacity: 1;
    }

    /* ---- Main Column ---- */
    .crm-main {
      flex: 1;
      margin-left: calc(var(--sidebar-w) + 24px);
      display: flex;
      flex-direction: column;
      min-width: 0;
    }

    /* ---- Floating Architectural Topbar ---- */
    .crm-topbar {
      background: rgba(244, 237, 217, 0.94);
      backdrop-filter: blur(12px);
      -webkit-backdrop-filter: blur(12px);
      border: 1px solid var(--border);
      border-radius: 16px;
      box-shadow: var(--shadow-xs);
      margin: 12px 28px 0;
      padding: 8px 14px 8px 18px;
      min-height: 58px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 14px;
      flex-wrap: nowrap;
      position: sticky;
      top: 12px;
      z-index: 30;
    }

    .topbar-left { display: flex; align-items: center; gap: 11px; min-width: 0; flex-shrink: 0; }
    .topbar-left .page-heading {
      display: inline-flex;
      align-items: center;
      gap: 9px;
      font-size: 16px;
      font-weight: 800;
      letter-spacing: -0.025em;
      white-space: nowrap;
      flex-shrink: 0;
    }
    .topbar-left .page-heading::before {
      content: '';
      width: 7px;
      height: 7px;
      border-radius: 2px;
      background: var(--accent, #10b981);
      transform: rotate(45deg);
      flex-shrink: 0;
    }
    .role-chip {
      display: inline-flex;
      align-items: center;
      gap: 5px;
      padding: 4px 11px;
      border-radius: 999px;
      font-size: 11px;
      font-weight: 700;
      background: var(--primary-soft);
      color: var(--primary);
      border: 1px dashed var(--primary-border);
      letter-spacing: 0.01em;
      white-space: nowrap;
      flex-shrink: 0;
    }

    .topbar-right { display: flex; align-items: center; justify-content: flex-end; gap: 10px; flex-wrap: nowrap; min-width: 0; flex-shrink: 0; }
    .topbar-utility-group { display: flex; align-items: center; gap: 8px; flex-shrink: 0; white-space: nowrap; }
    .page-action-bar {
      display: flex;
      align-items: center;
      justify-content: flex-end;
      gap: 8px;
      flex-wrap: wrap;
      margin-bottom: 16px;
    }
    .page-action-bar:empty { display: none; }
    .page-action-bar .btn { border-radius: 999px; white-space: nowrap; }
    .global-search { position: relative; width: clamp(190px, 20vw, 270px); flex-shrink: 1; }
    .global-search-input {
      width: 100%; padding: 7.5px 54px 7.5px 34px; border: 1px solid var(--border); border-radius: 999px;
      background: var(--bg-canvas); font-size: 13px; font-family: inherit; color: var(--text-primary); transition: all 0.16s;
    }
    .global-search-input:focus {
      outline: none; background: var(--bg-surface);
      border-color: var(--accent, #10b981); box-shadow: 0 0 0 3px var(--accent-glow, rgba(16, 185, 129, 0.16));
    }
    .global-search-icon { position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: var(--text-muted); pointer-events: none; display: flex; }
    .global-search-kbd {
      position: absolute; right: 10px; top: 50%; transform: translateY(-50%); font-size: 10.5px; font-weight: 700;
      color: var(--text-muted); background: var(--bg-surface); border: 1px solid var(--border); border-radius: 999px; padding: 1px 7px; pointer-events: none;
    }
    .crm-topbar .btn-primary,
    .crm-topbar .btn-outline { border-radius: 999px; }
    .crm-topbar .theme-toggle-btn,
    .crm-topbar .icon-btn { border-radius: 999px; border-color: var(--border); background: var(--bg-canvas); }
    .crm-topbar .theme-toggle-btn:hover,
    .crm-topbar .icon-btn:hover { background: var(--bg-surface); border-color: var(--border-strong); }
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
      background: var(--bg-surface);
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
    .grid > * { min-width: 0; }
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
    .table-wrap { overflow-x: auto; max-width: 100%; -webkit-overflow-scrolling: touch; }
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
    .form-group { margin-bottom: 14px; min-width: 0; }
    .form-group.full { grid-column: 1 / -1; }
    .form-label { display: block; font-size: 12px; font-weight: 600; color: var(--text-secondary); margin-bottom: 6px; }
    .form-control {
      width: 100%;
      max-width: 100%;
      min-width: 0;
      padding: 9px 12px;
      border: 1px solid var(--border-strong);
      border-radius: var(--radius-sm);
      font-size: 13.5px;
      font-family: inherit;
      background: var(--bg-surface);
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

    /* ---- Night Mode / Obsidian Slate Theme (Per-User Persisted) ---- */
    html[data-theme="dark"] {
      --bg-canvas: #0b100f;
      --bg-surface: #121a18;
      --bg-subtle: #1a2422;
      --border: #23302d;
      --border-strong: #2f3f3c;
      --text-primary: #f1f5f4;
      --text-secondary: #c5d1ce;
      --text-muted: #8ea19c;
      --text-faint: #61736e;
      --primary: #10b981;
      --primary-hover: #059669;
      --primary-soft: rgba(16, 185, 129, 0.16);
      --primary-border: rgba(52, 211, 153, 0.4);
      --success-soft: rgba(16, 185, 129, 0.16);
      --success-text: #6ee7b7;
      --warning-soft: rgba(217, 119, 6, 0.18);
      --warning-text: #fcd34d;
      --danger-soft: rgba(220, 38, 38, 0.18);
      --danger-text: #fca5a5;
      --info-soft: rgba(2, 132, 199, 0.18);
      --info-text: #7dd3fc;
      --purple-soft: rgba(109, 40, 217, 0.22);
      --purple-text: #c4b5fd;
    }
    html[data-theme="dark"] .crm-topbar { background: rgba(18, 26, 24, 0.88); }
    html[data-theme="dark"] .card-header,
    html[data-theme="dark"] .filter-bar,
    html[data-theme="dark"] table.crm-table th { background: #16201e; }
    html[data-theme="dark"] table.crm-table td { border-bottom-color: #1c2725; }
    html[data-theme="dark"] table.crm-table tbody tr:hover td { background: #172321; }
    html[data-theme="dark"] .form-control { background: #0e1513; color: #f1f5f4; border-color: #2c3c39; }
    html[data-theme="dark"] .kanban-col { background: #151e1c; }
    html[data-theme="dark"] .kanban-card { background: #0e1513; border-color: #23302d; }
    html[data-theme="dark"] .kanban-count { background: #1a2422; border-color: #2f3f3c; }

    /* ---- Dark Mode Direct Text Visibility Guarantee ---- */
    html[data-theme="dark"] body,
    html[data-theme="dark"] .card,
    html[data-theme="dark"] .card-title,
    html[data-theme="dark"] .page-heading,
    html[data-theme="dark"] .stat-val,
    html[data-theme="dark"] .kpi-value,
    html[data-theme="dark"] .profile-name,
    html[data-theme="dark"] .pref-title,
    html[data-theme="dark"] .brand-name,
    html[data-theme="dark"] .user-name,
    html[data-theme="dark"] table.crm-table td strong,
    html[data-theme="dark"] .drawer-title,
    html[data-theme="dark"] .drawer-field-val { color: #f8faf9; }

    html[data-theme="dark"] .form-label,
    html[data-theme="dark"] table.crm-table td,
    html[data-theme="dark"] .card-body p,
    html[data-theme="dark"] .pref-desc,
    html[data-theme="dark"] .dropdown-item { color: #dce6e3; }

    html[data-theme="dark"] table.crm-table th,
    html[data-theme="dark"] .stat-label,
    html[data-theme="dark"] .kpi-label,
    html[data-theme="dark"] .kpi-sub,
    html[data-theme="dark"] .user-role,
    html[data-theme="dark"] .brand-tag,
    html[data-theme="dark"] .profile-meta,
    html[data-theme="dark"] .drawer-field-label { color: #a3b5b0; }

    html[data-theme="dark"] .form-control::placeholder,
    html[data-theme="dark"] .global-search-input::placeholder { color: #7c918b; opacity: 1; }

    html[data-theme="dark"] .btn-outline {
      background: #1a2422;
      border-color: #31423e;
      color: #f1f5f4;
    }
    html[data-theme="dark"] .btn-outline:hover {
      background: #22302d;
      border-color: var(--primary-border);
      color: #ffffff;
    }

    html[data-theme="dark"] .btn-primary {
      color: #0b100f;
      font-weight: 700;
    }

    html[data-theme="dark"] .alert-success {
      background: rgba(16, 185, 129, 0.16);
      border-color: rgba(52, 211, 153, 0.45);
      color: #a7f3d0;
    }
    html[data-theme="dark"] .alert-error {
      background: rgba(220, 38, 38, 0.18);
      border-color: rgba(248, 113, 113, 0.45);
      color: #fecaca;
    }
    html[data-theme="dark"] .timeline-box,
    html[data-theme="dark"] form[style*="background:#f9fafb"],
    html[data-theme="dark"] div[style*="background:#f9fafb"] {
      background: #16201e !important;
      border-color: #293834 !important;
    }
    html[data-theme="dark"] .timeline-item div[style*="color:#334155"] { color: #dce6e3 !important; }
    html[data-theme="dark"] code {
      background: #1a2422;
      color: #f1f5f4;
      padding: 2px 5px;
      border-radius: 5px;
    }
    html[data-theme="dark"] a:not(.btn):not(.nav-link):not(.user-meta) { color: var(--accent, #34d399); }

    /* ---- Mini Owner Initials Avatar (used across tables, Kanban & reports) ---- */
    .owner-pill {
      display: inline-flex; align-items: center; gap: 7px; font-weight: 500;
    }
    .mini-avatar {
      width: 24px; height: 24px; border-radius: 7px;
      display: inline-grid; place-items: center;
      color: #fff; font-size: 10px; font-weight: 800; letter-spacing: 0.02em;
      flex-shrink: 0; background: linear-gradient(135deg, var(--primary), var(--accent));
    }

    /* ---- Smooth Page Entrance Animation ---- */
    @keyframes crmFadeUp {
      from { opacity: 0; transform: translateY(6px); }
      to   { opacity: 1; transform: translateY(0); }
    }
    .crm-content > * { animation: crmFadeUp 0.25s ease both; }

    /* ---- Floating Toast Notifications ---- */
    .toast-stack {
      position: fixed; top: 18px; right: 18px; z-index: 120;
      display: flex; flex-direction: column; gap: 10px; max-width: 360px; width: calc(100% - 36px);
      pointer-events: none;
    }
    .toast {
      pointer-events: auto;
      display: flex; align-items: flex-start; gap: 11px;
      padding: 13px 15px; border-radius: 13px;
      background: var(--bg-surface); border: 1px solid var(--border);
      box-shadow: 0 12px 28px rgba(15, 23, 42, 0.14);
      font-size: 13px; font-weight: 600; color: var(--text-primary);
      cursor: pointer; position: relative; overflow: hidden;
      animation: toastIn 0.26s cubic-bezier(0.2, 0.9, 0.3, 1.1) both;
      transition: opacity 0.25s ease, transform 0.25s ease;
    }
    .toast.toast-success { border-left: 4px solid #10b981; }
    .toast.toast-error   { border-left: 4px solid #e11d48; }
    .toast-icon { flex-shrink: 0; margin-top: 1px; }
    .toast-success .toast-icon { color: #10b981; }
    .toast-error .toast-icon   { color: #e11d48; }
    .toast-progress {
      position: absolute; left: 0; bottom: 0; height: 2.5px; width: 100%;
      background: #10b981; transform-origin: left;
      animation: toastBar 4.5s linear forwards;
    }
    .toast-error .toast-progress { background: #e11d48; }
    @keyframes toastIn {
      from { opacity: 0; transform: translateX(30px) scale(0.96); }
      to   { opacity: 1; transform: translateX(0) scale(1); }
    }
    @keyframes toastBar {
      from { transform: scaleX(1); }
      to   { transform: scaleX(0); }
    }

    /* ---- Collapsible Desktop Icon-Rail Sidebar ---- */
    .sidebar-collapse-btn {
      margin-left: auto; width: 26px; height: 26px; border-radius: 7px;
      border: 1px solid var(--border); background: var(--bg-canvas);
      color: var(--text-muted); display: grid; place-items: center; cursor: pointer;
      flex-shrink: 0; transition: all 0.15s ease;
    }
    .sidebar-collapse-btn:hover { color: var(--primary); border-color: var(--primary-border); background: var(--primary-soft); }
    .sidebar-collapse-btn svg { width: 14px; height: 14px; transition: transform 0.2s ease; }

    @media (min-width: 821px) {
      html.sidebar-collapsed .crm-sidebar { width: var(--sidebar-collapsed-w); }
      html.sidebar-collapsed .crm-main { margin-left: calc(var(--sidebar-collapsed-w) + 24px); }
      html.sidebar-collapsed .brand-text,
      html.sidebar-collapsed .nav-section,
      html.sidebar-collapsed .user-meta,
      html.sidebar-collapsed .logout-icon-btn,
      html.sidebar-collapsed .nav-link::after { display: none; }
      html.sidebar-collapsed .sidebar-brand { justify-content: center; flex-direction: column; gap: 8px; padding: 14px 8px; }
      html.sidebar-collapsed .sidebar-collapse-btn { margin-left: 0; }
      html.sidebar-collapsed .sidebar-collapse-btn svg { transform: rotate(180deg); }
      html.sidebar-collapsed .nav-link { justify-content: center; font-size: 0; gap: 0; padding: 10px; }
      html.sidebar-collapsed .nav-link svg { width: 19px; height: 19px; }
      html.sidebar-collapsed .user-card { justify-content: center; padding: 6px; }
    }
    @media (max-width: 820px) {
      .sidebar-collapse-btn { display: none; }
    }

    /* ---- Sleek Cookie & Session Consent Pill ---- */
    .cookie-banner {
      position: fixed; bottom: 18px; left: 50%; transform: translateX(-50%);
      z-index: 110; max-width: 560px; width: calc(100% - 28px);
      background: var(--bg-surface); border: 1px solid var(--border-strong);
      border-radius: 14px; padding: 12px 16px;
      box-shadow: 0 14px 36px rgba(15, 23, 42, 0.16);
      display: none; align-items: center; justify-content: space-between; gap: 14px; flex-wrap: wrap;
      font-size: 12.5px; color: var(--text-secondary);
    }
    .cookie-banner.show { display: flex; }

    /* ---- Subtle App Footer ---- */
    .crm-footer {
      margin-top: auto;
      padding: 16px 28px 22px;
      text-align: center;
      font-size: 12px;
      color: var(--text-muted);
    }
    .crm-footer a {
      font-weight: 700;
      color: var(--primary);
      text-decoration: none;
    }
    .crm-footer a:hover { text-decoration: underline; }

    /* ---- Personal / Project Color Themes (ALWAYS apply in BOTH Light & Dark Mode) ---- */
    html[data-project-theme="role"][data-role="admin"][data-theme="dark"]   { --primary: #f59e0b; --primary-hover: #d97706; --primary-soft: rgba(245,158,11,0.18); --primary-border: rgba(251,191,36,0.45); --accent: #fbbf24; --accent-glow: rgba(251,191,36,0.28); }
    html[data-project-theme="role"][data-role="manager"][data-theme="dark"] { --primary: #38bdf8; --primary-hover: #0ea5e9; --primary-soft: rgba(56,189,248,0.16); --primary-border: rgba(56,189,248,0.42); --accent: #38bdf8; --accent-glow: rgba(56,189,248,0.26); }

    html[data-project-theme="emerald"] { --primary: #0f4c45; --primary-hover: #0a3631; --primary-soft: #e6f4f1; --primary-border: #99d5cc; --accent: #10b981; --accent-glow: rgba(16,185,129,0.22); }
    html[data-project-theme="indigo"]  { --primary: #4f46e5; --primary-hover: #4338ca; --primary-soft: #eef2ff; --primary-border: #c7d2fe; --accent: #6366f1; --accent-glow: rgba(99,102,241,0.22); }
    html[data-project-theme="ocean"]   { --primary: #1d4ed8; --primary-hover: #1e40af; --primary-soft: #eff6ff; --primary-border: #93c5fd; --accent: #0ea5e9; --accent-glow: rgba(14,165,233,0.22); }
    html[data-project-theme="amber"]   { --primary: #b45309; --primary-hover: #92400e; --primary-soft: #fffbeb; --primary-border: #fcd34d; --accent: #f59e0b; --accent-glow: rgba(245,158,11,0.24); }
    html[data-project-theme="rose"]    { --primary: #be123c; --primary-hover: #9f1239; --primary-soft: #fff1f2; --primary-border: #fecdd3; --accent: #f43f5e; --accent-glow: rgba(244,63,94,0.22); }
    html[data-project-theme="violet"]  { --primary: #6d28d9; --primary-hover: #5b21b6; --primary-soft: #f5f3ff; --primary-border: #ddd6fe; --accent: #8b5cf6; --accent-glow: rgba(139,92,246,0.22); }

    html[data-project-theme="emerald"][data-theme="dark"] { --primary: #10b981; --primary-hover: #059669; --primary-soft: rgba(16,185,129,0.18); --primary-border: rgba(52,211,153,0.45); --accent: #34d399; --accent-glow: rgba(52,211,153,0.28); }
    html[data-project-theme="indigo"][data-theme="dark"]  { --primary: #818cf8; --primary-hover: #6366f1; --primary-soft: rgba(99,102,241,0.2);  --primary-border: rgba(129,140,248,0.45); --accent: #818cf8; --accent-glow: rgba(129,140,248,0.28); }
    html[data-project-theme="ocean"][data-theme="dark"]   { --primary: #38bdf8; --primary-hover: #0ea5e9; --primary-soft: rgba(14,165,233,0.2);  --primary-border: rgba(56,189,248,0.45); --accent: #38bdf8; --accent-glow: rgba(56,189,248,0.28); }
    html[data-project-theme="amber"][data-theme="dark"]   { --primary: #fbbf24; --primary-hover: #f59e0b; --primary-soft: rgba(245,158,11,0.2);  --primary-border: rgba(251,191,36,0.45); --accent: #fbbf24; --accent-glow: rgba(251,191,36,0.28); }
    html[data-project-theme="rose"][data-theme="dark"]    { --primary: #fb7185; --primary-hover: #f43f5e; --primary-soft: rgba(244,63,94,0.2);   --primary-border: rgba(251,113,133,0.45); --accent: #fb7185; --accent-glow: rgba(251,113,133,0.28); }
    html[data-project-theme="violet"][data-theme="dark"]  { --primary: #a78bfa; --primary-hover: #8b5cf6; --primary-soft: rgba(139,92,246,0.22); --primary-border: rgba(167,139,250,0.45); --accent: #a78bfa; --accent-glow: rgba(167,139,250,0.28); }

    @if ($__projectTheme === 'custom')
    html[data-project-theme="custom"],
    html[data-project-theme="custom"][data-theme="dark"] {
      --primary: {{ $__customColor }};
      --primary-hover: {{ $__customColor }};
      --accent: {{ $__customColor }};
      --primary-soft: {{ $__customColor }}24;
      --primary-border: {{ $__customColor }}66;
      --accent-glow: {{ $__customColor }}40;
    }
    @endif

    .theme-toggle-btn {
      width: 34px; height: 34px; border-radius: 8px;
      display: grid; place-items: center; cursor: pointer;
      background: var(--bg-surface); border: 1px solid var(--border-strong);
      color: var(--text-secondary); transition: all 0.15s ease;
    }
    .theme-toggle-btn:hover { background: var(--bg-subtle); color: var(--primary); }
    .avatar-img { width: 100%; height: 100%; object-fit: cover; border-radius: inherit; display: block; }

    @media (max-width: 1100px) {
      .grid-2 { grid-template-columns: 1fr; }
    }
    @media (max-width: 1024px) {
      .grid-4 { grid-template-columns: repeat(2, minmax(0, 1fr)); }
      .grid-3 { grid-template-columns: repeat(2, minmax(0, 1fr)); }
      .global-search { display: none; }
    }
    @media (max-width: 820px) {
      .crm-sidebar { top: 0; bottom: 0; left: 0; border-radius: 0; transform: translateX(-100%); box-shadow: var(--shadow-md); }
      .crm-sidebar.open { transform: translateX(0); }
      .sidebar-overlay.open { display: block; }
      .crm-main { margin-left: 0; }
      .crm-topbar { margin: 10px 14px 0; top: 10px; padding: 8px 12px; border-radius: 14px; flex-wrap: nowrap; gap: 10px; }
      .global-search { display: none; }
      .crm-content { padding: 18px 16px 28px; }
      .mobile-menu-btn { display: inline-flex; flex-shrink: 0; }
      .role-chip { display: none; }
      .grid-2, .grid-3, .grid-4, .form-grid { grid-template-columns: 1fr; }
    }
    @media (max-width: 560px) {
      .crm-topbar { margin: 8px 10px 0; padding: 8px 10px; gap: 8px; min-height: 52px; }
      .topbar-left { flex: 1 1 auto; min-width: 0; overflow: hidden; }
      .topbar-left .page-heading { font-size: 14.5px; overflow: hidden; text-overflow: ellipsis; }
      .topbar-utility-group { gap: 6px; }
      .topbar-utility-group .btn-sm { padding: 6px 10px; font-size: 12px; }
      .page-action-bar { justify-content: flex-start; gap: 6px; margin-bottom: 12px; }
      .page-action-bar .btn-sm { padding: 6px 10px; font-size: 12px; }
      .card-header { padding: 14px 16px; }
      .card-body { padding: 16px; }
      .filter-bar { padding: 10px; gap: 8px; }
      .filter-bar .form-control { width: 100%; min-width: 0; }
      .filter-bar .btn { flex: 1 1 auto; }
      .crm-drawer { width: 100vw; max-width: 100vw; }
    }
  </style>
  @yield('styles')
</head>
<body>
<div class="sidebar-overlay" id="sidebarOverlay"></div>
<div class="crm-shell">
  <aside class="crm-sidebar" id="crmSidebar">
    <div class="sidebar-brand">
      <!-- Custom Dynamic Theme Brand Logo -->
      <svg class="brand-logo" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg" aria-label="Social Amplifiers CRM">
        <defs>
          <linearGradient id="saGrad" x1="0" y1="0" x2="40" y2="40" gradientUnits="userSpaceOnUse">
            <stop offset="0%" style="stop-color: var(--accent, #10b981);"/>
            <stop offset="100%" style="stop-color: var(--primary, #0f4c45);"/>
          </linearGradient>
        </defs>
        <rect width="40" height="40" rx="11" fill="url(#saGrad)"/>
        <path d="M9 27L16 20L21 24L31 12" stroke="#ffffff" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"/>
        <circle cx="31" cy="12" r="2.8" fill="#ffffff"/>
        <circle cx="9" cy="27" r="2" fill="#ffffff" fill-opacity="0.75"/>
      </svg>
      <div class="brand-text">
        <div class="brand-name">AmplifyCRM</div>
        <div class="brand-tag"><span class="brand-dot"></span> Social Amplifiers</div>
      </div>
      <button type="button" class="sidebar-collapse-btn" id="sidebarCollapseBtn" title="Collapse / Expand Sidebar" aria-label="Collapse Sidebar">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"/></svg>
      </button>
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
      <a class="nav-link {{ ($activeNav ?? '') === 'calendar' ? 'active' : '' }}" href="{{ route_url('calendar') }}">
        <svg viewBox="0 0 24 24" fill="none" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
        Calendar
      </a>
      <a class="nav-link {{ ($activeNav ?? '') === 'activities' ? 'active' : '' }}" href="{{ route_url('activities') }}">
        <svg viewBox="0 0 24 24" fill="none" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
        Activities Timeline
      </a>
      @php $chatUnread = Chat::totalUnread((int)$user['id']); @endphp
      <a class="nav-link {{ ($activeNav ?? '') === 'chat' ? 'active' : '' }}" href="{{ route_url('chat') }}">
        <svg viewBox="0 0 24 24" fill="none" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
        Team Chat
        @if ($chatUnread > 0)
          <span class="badge badge-danger" style="margin-left:auto;padding:1px 7px;font-size:10px;">{{ $chatUnread }}</span>
        @endif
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
          <input type="text" class="global-search-input" id="globalSearchInput" placeholder="Search CRM..." autocomplete="off" data-search-url="{{ route_url('search/quick') }}">
          <span class="global-search-kbd">Ctrl K</span>
          <div class="topbar-dropdown-menu search-results-menu" id="globalSearchResults"></div>
        </div>

        <div class="topbar-utility-group">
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
      <div class="page-action-bar">@yield('actions')</div>
      @yield('content')
    </div>
    <footer class="crm-footer">
      Powered by <a href="https://socialamplifiers.com/" target="_blank" rel="noopener noreferrer">Social Amplifiers</a>
    </footer>
  </main>
</div>

@if (!empty($flash))
  <div class="toast-stack" id="toastStack">
    @foreach ($flash as $type => $messages)
      @foreach ($messages as $msg)
        <div class="toast toast-{{ $type === 'error' ? 'error' : 'success' }}" role="status">
          <span class="toast-icon">
            @if ($type === 'error')
              <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
            @else
              <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
            @endif
          </span>
          <span style="flex:1;line-height:1.4;">{{ $msg }}</span>
          <span class="toast-progress"></span>
        </div>
      @endforeach
    @endforeach
  </div>
@endif

<div class="cookie-banner" id="cookieBanner" role="dialog" aria-label="Cookie Notice">
  <span style="flex:1;min-width:220px;">
    <strong>Cookie &amp; Session Notice:</strong> We use secure <code>HttpOnly</code> session cookies (<code>AMPLIFY_CRM_SID</code>) to protect your login and preferences.
  </span>
  <div style="display:flex;gap:6px;flex-shrink:0;">
    <button type="button" class="btn btn-outline btn-sm" id="cookieEssentialBtn">Essential Only</button>
    <button type="button" class="btn btn-primary btn-sm" id="cookieAcceptBtn">Accept</button>
  </div>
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

    // Collapsible desktop icon-rail sidebar (persisted in localStorage)
    const collapseBtn = document.getElementById('sidebarCollapseBtn');
    if (localStorage.getItem('crm_sidebar_collapsed') === '1') {
      document.documentElement.classList.add('sidebar-collapsed');
    }
    if (collapseBtn) {
      collapseBtn.addEventListener('click', () => {
        const collapsed = document.documentElement.classList.toggle('sidebar-collapsed');
        localStorage.setItem('crm_sidebar_collapsed', collapsed ? '1' : '0');
      });
    }
    // Auto-populate tooltips for collapsed nav icons
    document.querySelectorAll('.crm-sidebar .nav-link').forEach((link) => {
      if (!link.getAttribute('title')) {
        link.setAttribute('title', link.textContent.trim());
      }
    });

    // Auto-dismiss & click-to-dismiss Toast notifications
    document.querySelectorAll('#toastStack .toast').forEach((toast, idx) => {
      const dismiss = () => {
        toast.style.opacity = '0';
        toast.style.transform = 'translateX(24px) scale(0.95)';
        setTimeout(() => toast.remove(), 260);
      };
      toast.addEventListener('click', dismiss);
      setTimeout(dismiss, 4500 + idx * 450);
    });

    // Cookie consent banner (persisted via SameSite=Lax cookie)
    const cookieBanner = document.getElementById('cookieBanner');
    const setCookieChoice = (choice) => {
      document.cookie = `crm_cookie_consent=${choice}; max-age=31536000; path=/; SameSite=Lax`;
      cookieBanner && cookieBanner.classList.remove('show');
    };
    if (cookieBanner && !document.cookie.includes('crm_cookie_consent=')) {
      cookieBanner.classList.add('show');
    }
    document.getElementById('cookieAcceptBtn')?.addEventListener('click', () => setCookieChoice('accepted'));
    document.getElementById('cookieEssentialBtn')?.addEventListener('click', () => setCookieChoice('essential'));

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
      window.__lenis && window.__lenis.start();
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
      window.__lenis && window.__lenis.stop();
    };

    drawerClose && drawerClose.addEventListener('click', window.closeCrmDrawer);
    drawerBackdrop && drawerBackdrop.addEventListener('click', window.closeCrmDrawer);
  });
</script>
<script src="https://cdn.jsdelivr.net/npm/lenis@1.1.18/dist/lenis.min.js" defer></script>
<script>
  document.addEventListener('DOMContentLoaded', () => {
    // Respect reduced-motion preference & skip on full-viewport locked Chat view
    if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
    if (document.querySelector('.chat-shell')) return;
    if (typeof window.Lenis !== 'function') return;

    // Prevent Lenis from hijacking scroll inside nested scrollable panels
    const preventSelectors = [
      '.sidebar-nav',
      '.drawer-body',
      '.search-results-menu',
      '.dropdown-menu',
      '.kanban-board',
      '.table-wrap',
      '.modal-body',
      '.chat-messages',
      '.roster-list',
      'textarea',
    ];
    document.querySelectorAll(preventSelectors.join(',')).forEach((el) => {
      if (!el.hasAttribute('data-lenis-prevent')) {
        el.setAttribute('data-lenis-prevent', '');
      }
    });

    const lenis = new window.Lenis({
      duration: 1.05,
      easing: (t) => Math.min(1, 1.001 - Math.pow(2, -10 * t)),
      orientation: 'vertical',
      gestureOrientation: 'vertical',
      smoothWheel: true,
      wheelMultiplier: 0.95,
      touchMultiplier: 1.4,
      infinite: false,
    });
    window.__lenis = lenis;

    function raf(time) {
      lenis.raf(time);
      requestAnimationFrame(raf);
    }
    requestAnimationFrame(raf);

    // Smooth scroll for same-page hash anchors
    document.addEventListener('click', (e) => {
      const link = e.target.closest('a[href^="#"]');
      if (!link) return;
      const hash = link.getAttribute('href');
      if (!hash || hash === '#') return;
      const target = document.querySelector(hash);
      if (target) {
        e.preventDefault();
        lenis.scrollTo(target, { offset: -80 });
      }
    });

    // Keep scroll height synced when dynamic DOM updates happen
    if (window.ResizeObserver && document.body) {
      new ResizeObserver(() => lenis.resize()).observe(document.body);
    }
  });
</script>
@yield('scripts')
</body>
</html>
