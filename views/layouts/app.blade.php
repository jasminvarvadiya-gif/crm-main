<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ Csrf::token() }}">
  <title>{{ $pageTitle ?? APP_NAME }}</title>
  <style>
    :root {
      --bg-page: #f1f5f9;
      --bg-card: #ffffff;
      --bg-sidebar: #0f172a;
      --bg-sidebar-hover: #1e293b;
      --border: #e2e8f0;
      --text-main: #0f172a;
      --text-muted: #64748b;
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
      --radius: 10px;
      --radius-sm: 6px;
      --shadow-sm: 0 1px 2px rgba(15, 23, 42, 0.05);
      --sidebar-w: 256px;
    }
    *, *::before, *::after { box-sizing: border-box; }
    body {
      margin: 0;
      font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
      font-size: 14px;
      line-height: 1.5;
      color: var(--text-main);
      background: var(--bg-page);
    }
    a { color: var(--primary); text-decoration: none; }
    a:hover { text-decoration: underline; }
    .crm-shell { display: flex; min-height: 100vh; }
    .crm-sidebar {
      width: var(--sidebar-w); background: var(--bg-sidebar); color: #e2e8f0;
      display: flex; flex-direction: column; position: fixed; inset: 0 auto 0 0; z-index: 40; transition: transform 0.2s ease;
    }
    .sidebar-brand { padding: 20px 18px; border-bottom: 1px solid rgba(255,255,255,0.08); display: flex; align-items: center; gap: 12px; }
    .brand-mark {
      width: 36px; height: 36px; border-radius: 9px; background: linear-gradient(135deg, #2563eb, #0ea5e9);
      display: grid; place-items: center; font-weight: 800; color: #fff; font-size: 15px; flex-shrink: 0;
    }
    .brand-title { font-weight: 700; font-size: 15px; color: #fff; line-height: 1.2; }
    .brand-sub { font-size: 11px; color: var(--text-light); }
    .sidebar-nav { flex: 1; overflow-y: auto; padding: 14px 10px; }
    .nav-section { font-size: 10.5px; text-transform: uppercase; letter-spacing: 0.08em; color: #64748b; font-weight: 700; padding: 12px 12px 6px; }
    .nav-link {
      display: flex; align-items: center; gap: 10px; padding: 9px 12px; border-radius: 8px;
      color: #cbd5e1; font-weight: 500; margin-bottom: 2px; transition: background 0.15s, color 0.15s;
    }
    .nav-link:hover { background: var(--bg-sidebar-hover); color: #fff; text-decoration: none; }
    .nav-link.active { background: var(--primary); color: #fff; }
    .nav-icon { width: 18px; text-align: center; font-size: 14px; opacity: 0.9; }
    .sidebar-footer { padding: 14px; border-top: 1px solid rgba(255,255,255,0.08); background: rgba(0,0,0,0.18); }
    .user-pill { display: flex; align-items: center; gap: 10px; }
    .avatar {
      width: 34px; height: 34px; border-radius: 50%; display: grid; place-items: center;
      color: #fff; font-weight: 700; font-size: 13px; flex-shrink: 0;
    }
    .user-meta { min-width: 0; flex: 1; }
    .user-name { font-weight: 600; font-size: 13px; color: #fff; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .user-role { font-size: 11px; color: #94a3b8; }
    .crm-main { flex: 1; margin-left: var(--sidebar-w); display: flex; flex-direction: column; min-width: 0; }
    .crm-topbar {
      background: var(--bg-card); border-bottom: 1px solid var(--border); padding: 12px 24px;
      display: flex; align-items: center; justify-content: space-between; gap: 16px; position: sticky; top: 0; z-index: 30;
    }
    .topbar-left { display: flex; align-items: center; gap: 12px; }
    .page-heading { margin: 0; font-size: 18px; font-weight: 700; color: var(--text-main); }
    .topbar-actions { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; }
    .mobile-menu-btn { display: none; background: none; border: 1px solid var(--border); border-radius: 6px; padding: 6px 10px; cursor: pointer; font-size: 16px; }
    .crm-content { padding: 24px; max-width: 1440px; width: 100%; margin: 0 auto; }
    .card { background: var(--bg-card); border: 1px solid var(--border); border-radius: var(--radius); box-shadow: var(--shadow-sm); margin-bottom: 20px; }
    .card-header { padding: 14px 18px; border-bottom: 1px solid var(--border); display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap; }
    .card-title { margin: 0; font-size: 15px; font-weight: 700; }
    .card-body { padding: 18px; }
    .grid { display: grid; gap: 18px; }
    .grid-2 { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    .grid-3 { grid-template-columns: repeat(3, minmax(0, 1fr)); }
    .grid-4 { grid-template-columns: repeat(4, minmax(0, 1fr)); }
    .btn {
      display: inline-flex; align-items: center; justify-content: center; gap: 6px; padding: 8px 14px;
      border-radius: var(--radius-sm); font-size: 13px; font-weight: 600; border: 1px solid transparent;
      cursor: pointer; transition: all 0.15s; text-decoration: none; line-height: 1.3;
    }
    .btn:hover { text-decoration: none; }
    .btn-primary { background: var(--primary); color: #fff; }
    .btn-primary:hover { background: var(--primary-hover); }
    .btn-success { background: var(--success); color: #fff; }
    .btn-danger { background: var(--danger); color: #fff; }
    .btn-outline { background: #fff; border-color: var(--border); color: var(--text-main); }
    .btn-outline:hover { background: #f8fafc; }
    .btn-sm { padding: 5px 10px; font-size: 12px; }
    .table-wrap { overflow-x: auto; }
    table.crm-table { width: 100%; border-collapse: collapse; font-size: 13.5px; }
    table.crm-table th {
      text-align: left; padding: 10px 14px; font-size: 11.5px; text-transform: uppercase;
      letter-spacing: 0.04em; color: var(--text-muted); background: #f8fafc; border-bottom: 1px solid var(--border); white-space: nowrap;
    }
    table.crm-table td { padding: 12px 14px; border-bottom: 1px solid var(--border); vertical-align: middle; }
    table.crm-table tr:hover td { background: #f8fafc; }
    .badge { display: inline-flex; align-items: center; gap: 4px; padding: 2px 9px; border-radius: 999px; font-size: 11.5px; font-weight: 600; white-space: nowrap; }
    .badge-primary { background: var(--primary-soft); color: var(--primary); }
    .badge-success { background: var(--success-soft); color: #047857; }
    .badge-warning { background: var(--warning-soft); color: #b45309; }
    .badge-danger  { background: var(--danger-soft); color: #b91c1c; }
    .badge-info    { background: var(--info-soft); color: #0369a1; }
    .badge-purple  { background: var(--purple-soft); color: var(--purple); }
    .badge-gray    { background: #f1f5f9; color: #475569; }
    .form-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 16px; }
    .form-group { margin-bottom: 14px; }
    .form-group.full { grid-column: 1 / -1; }
    .form-label { display: block; font-size: 12.5px; font-weight: 600; color: #334155; margin-bottom: 5px; }
    .form-control {
      width: 100%; padding: 8px 11px; border: 1px solid #cbd5e1; border-radius: var(--radius-sm);
      font-size: 13.5px; font-family: inherit; background: #fff; color: var(--text-main);
    }
    .form-control:focus { outline: none; border-color: var(--primary); box-shadow: 0 0 0 3px rgba(37,99,235,0.12); }
    .filter-bar { display: flex; gap: 10px; flex-wrap: wrap; align-items: center; margin-bottom: 16px; }
    .filter-bar .form-control { width: auto; min-width: 170px; }
    .alert { padding: 12px 16px; border-radius: var(--radius-sm); margin-bottom: 16px; font-weight: 500; border: 1px solid transparent; }
    .alert-success { background: var(--success-soft); border-color: #a7f3d0; color: #065f46; }
    .alert-error   { background: var(--danger-soft); border-color: #fecaca; color: #991b1b; }
    @media (max-width: 960px) {
      .grid-4 { grid-template-columns: repeat(2, minmax(0, 1fr)); }
      .grid-3 { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }
    @media (max-width: 768px) {
      .crm-sidebar { transform: translateX(-100%); }
      .crm-sidebar.open { transform: translateX(0); }
      .crm-main { margin-left: 0; }
      .mobile-menu-btn { display: inline-flex; }
      .grid-2, .grid-3, .grid-4, .form-grid { grid-template-columns: 1fr; }
    }
  </style>
  @yield('styles')
</head>
<body>
<div class="crm-shell">
  <aside class="crm-sidebar" id="crmSidebar">
    <div class="sidebar-brand">
      <div class="brand-mark">SA</div>
      <div>
        <div class="brand-title">Social Amplifiers</div>
        <div class="brand-sub">CRM Platform v{{ APP_VERSION }}</div>
      </div>
    </div>

    <nav class="sidebar-nav">
      <div class="nav-section">Workspace</div>
      <a class="nav-link {{ ($activeNav ?? '') === 'dashboard' ? 'active' : '' }}" href="{{ route_url('dashboard') }}">
        <span class="nav-icon">&#9635;</span> Dashboard
      </a>

      <div class="nav-section">Sales &amp; Customers</div>
      <a class="nav-link {{ ($activeNav ?? '') === 'leads' ? 'active' : '' }}" href="{{ route_url('leads') }}">
        <span class="nav-icon">&#9733;</span> Leads
      </a>
      <a class="nav-link {{ ($activeNav ?? '') === 'companies' ? 'active' : '' }}" href="{{ route_url('companies') }}">
        <span class="nav-icon">&#9962;</span> Companies
      </a>
      <a class="nav-link {{ ($activeNav ?? '') === 'contacts' ? 'active' : '' }}" href="{{ route_url('contacts') }}">
        <span class="nav-icon">&#9786;</span> Contacts
      </a>
      <a class="nav-link {{ ($activeNav ?? '') === 'deals' ? 'active' : '' }}" href="{{ route_url('deals') }}">
        <span class="nav-icon">&#9670;</span> Deals &amp; Pipeline
      </a>

      <div class="nav-section">Execution &amp; Insights</div>
      <a class="nav-link {{ ($activeNav ?? '') === 'tasks' ? 'active' : '' }}" href="{{ route_url('tasks') }}">
        <span class="nav-icon">&#10003;</span> Tasks &amp; Follow-Ups
      </a>
      <a class="nav-link {{ ($activeNav ?? '') === 'activities' ? 'active' : '' }}" href="{{ route_url('activities') }}">
        <span class="nav-icon">&#9201;</span> Activities Timeline
      </a>
      <a class="nav-link {{ ($activeNav ?? '') === 'reports' ? 'active' : '' }}" href="{{ route_url('reports') }}">
        <span class="nav-icon">&#9783;</span> Reports &amp; Analytics
      </a>

      @if (RBAC::isAdmin($user))
        <div class="nav-section">Level 1 · Administration</div>
        <a class="nav-link {{ ($activeNav ?? '') === 'admin_users' ? 'active' : '' }}" href="{{ route_url('admin/users') }}">
          <span class="nav-icon">&#9881;</span> Users &amp; Hierarchy
        </a>
        <a class="nav-link {{ ($activeNav ?? '') === 'admin_settings' ? 'active' : '' }}" href="{{ route_url('admin/settings') }}">
          <span class="nav-icon">&#9874;</span> Settings &amp; Fields
        </a>
        <a class="nav-link {{ ($activeNav ?? '') === 'admin_backups' ? 'active' : '' }}" href="{{ route_url('admin/backups') }}">
          <span class="nav-icon">&#9729;</span> Backups &amp; Security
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
        <a href="{{ route_url('logout') }}" class="btn btn-sm btn-outline" style="padding:4px 8px;" title="Sign Out">Exit</a>
      </div>
    </div>
  </aside>

  <main class="crm-main">
    <header class="crm-topbar">
      <div class="topbar-left">
        <button type="button" class="mobile-menu-btn" id="mobileMenuBtn">&#9776;</button>
        <h1 class="page-heading">@yield('heading', 'CRM Workspace')</h1>
      </div>
      <div class="topbar-actions">
        @yield('actions')
        <a href="{{ route_url('leads/create') }}" class="btn btn-outline btn-sm">+ Lead</a>
        <a href="{{ route_url('deals/create') }}" class="btn btn-primary btn-sm">+ Deal</a>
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

<script>
  document.addEventListener('DOMContentLoaded', () => {
    const menuBtn = document.getElementById('mobileMenuBtn');
    const sidebar = document.getElementById('crmSidebar');
    if (menuBtn && sidebar) {
      menuBtn.addEventListener('click', () => sidebar.classList.toggle('open'));
    }
  });
</script>
@yield('scripts')
</body>
</html>
