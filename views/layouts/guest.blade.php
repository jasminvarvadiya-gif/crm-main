<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>{{ $pageTitle ?? APP_NAME }}</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <style>
    :root {
      --primary: #4f46e5;
      --primary-hover: #4338ca;
      --success: #0d9488;
      --success-soft: #f0fdfa;
      --danger: #e11d48;
      --danger-soft: #fff1f2;
      --text-primary: #111827;
      --text-muted: #6b7280;
      --border: #e5e7eb;
    }
    *, *::before, *::after { box-sizing: border-box; }
    body {
      margin: 0;
      font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
      font-size: 15px;
      line-height: 1.6;
      color: var(--text-primary);
      background: #f6f7f9;
      -webkit-font-smoothing: antialiased;
    }
    .auth-split {
      min-height: 100vh;
      display: grid;
      grid-template-columns: 1.05fr 1fr;
    }
    .auth-showcase {
      background: radial-gradient(circle at 20% 20%, #312e81 0%, #111827 58%, #090d16 100%);
      color: #fff;
      padding: 52px;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      position: relative;
      overflow: hidden;
    }
    .auth-showcase::after {
      content: '';
      position: absolute;
      width: 420px;
      height: 420px;
      right: -140px;
      bottom: -140px;
      border-radius: 50%;
      background: radial-gradient(circle, rgba(13,148,136,0.32) 0%, transparent 70%);
      pointer-events: none;
    }
    .showcase-brand { display: flex; align-items: center; gap: 12px; position: relative; z-index: 1; }
    .showcase-title { font-size: 38px; font-weight: 800; line-height: 1.12; letter-spacing: -0.03em; margin: 0 0 16px; }
    .showcase-sub { font-size: 15px; color: #cbd5e1; max-width: 440px; margin: 0 0 32px; line-height: 1.65; }
    .feature-list { display: grid; gap: 14px; position: relative; z-index: 1; }
    .feature-item {
      display: flex; align-items: flex-start; gap: 12px;
      padding: 13px 16px; border-radius: 12px;
      background: rgba(255,255,255,0.06); border: 1px solid rgba(255,255,255,0.1);
    }
    .feature-icon {
      width: 30px; height: 30px; border-radius: 8px;
      background: rgba(79,70,229,0.35); color: #a5b4fc;
      display: grid; place-items: center; flex-shrink: 0;
    }
    .auth-panel {
      display: grid;
      place-items: center;
      padding: 36px;
      background: #ffffff;
    }
    .auth-box { width: 100%; max-width: 400px; }
    .form-group { margin-bottom: 16px; }
    .form-label { display: block; font-size: 13.5px; font-weight: 600; color: #374151; margin-bottom: 6px; }
    .form-control {
      width: 100%; padding: 11px 13px; border: 1px solid #d1d5db; border-radius: 9px;
      font-size: 14px; font-family: inherit; background: #fff; color: var(--text-primary);
      transition: border-color 0.15s, box-shadow 0.15s;
    }
    }
    .form-control:focus { outline: none; border-color: var(--primary); box-shadow: 0 0 0 3px rgba(79,70,229,0.14); }
    .btn {
      display: inline-flex; align-items: center; justify-content: center; gap: 8px;
      padding: 11px 16px; border-radius: 9px; font-size: 14px; font-weight: 600; font-family: inherit;
      border: 1px solid transparent; cursor: pointer; transition: all 0.15s; text-decoration: none;
    }
    .btn-primary { background: var(--primary); color: #fff; box-shadow: 0 4px 12px rgba(79,70,229,0.28); }
    .btn-primary:hover { background: var(--primary-hover); transform: translateY(-1px); }
    .alert { padding: 11px 14px; border-radius: 9px; margin-bottom: 16px; font-weight: 500; font-size: 13px; border: 1px solid transparent; }
    .alert-success { background: var(--success-soft); border-color: #99f6e4; color: #115e59; }
    .alert-error { background: var(--danger-soft); border-color: #fecdd3; color: #9f1239; }
    @media (max-width: 900px) {
      .auth-split { grid-template-columns: 1fr; }
      .auth-showcase { display: none; }
      .auth-panel { min-height: 100vh; background: #f6f7f9; }
      .auth-box { background: #fff; padding: 30px; border-radius: 16px; border: 1px solid var(--border); box-shadow: 0 10px 28px rgba(17,24,39,0.06); }
    }
  </style>
  @yield('styles')
</head>
<body>
  <div class="auth-split">
    <section class="auth-showcase">
      <div class="showcase-brand">
        <svg width="40" height="40" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
          <defs>
            <linearGradient id="saAuthGrad" x1="0" y1="0" x2="40" y2="40" gradientUnits="userSpaceOnUse">
              <stop offset="0%" stop-color="#6366f1"/>
              <stop offset="100%" stop-color="#14b8a6"/>
            </linearGradient>
          </defs>
          <rect width="40" height="40" rx="10" fill="url(#saAuthGrad)"/>
          <rect x="9" y="21" width="5" height="10" rx="2.5" fill="#fff" fill-opacity="0.72"/>
          <rect x="17.5" y="15" width="5" height="16" rx="2.5" fill="#fff" fill-opacity="0.9"/>
          <rect x="26" y="9" width="5" height="22" rx="2.5" fill="#fff"/>
          <circle cx="11.5" cy="15.5" r="2.5" fill="#99f6e4"/>
          <path d="M13.8 14.2L19 10.6" stroke="#99f6e4" stroke-width="1.8" stroke-linecap="round"/>
        </svg>
        <div>
          <div style="font-size:18px;font-weight:800;letter-spacing:-0.02em;">AmplifyCRM</div>
          <div style="font-size:12px;color:#94a3b8;">Social Amplifiers</div>
        </div>
      </div>

      <div style="position:relative;z-index:1;">
        <h1 class="showcase-title">Close more deals with total clarity.</h1>
        <p class="showcase-sub">A unified customer relationship platform built around your 3-level organizational hierarchy — from lead intake to closed-won revenue.</p>

        <div class="feature-list">
          <div class="feature-item">
            <div class="feature-icon">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
            </div>
            <div>
              <div style="font-weight:700;font-size:13.5px;">3-Level RBAC Hierarchy</div>
              <div style="font-size:12px;color:#94a3b8;">Admin, Manager, and Team Member record isolation.</div>
            </div>
          </div>
          <div class="feature-item">
            <div class="feature-icon">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="5" height="18" rx="1.5"/><rect x="10" y="3" width="5" height="12" rx="1.5"/><rect x="17" y="3" width="4" height="16" rx="1.5"/></svg>
            </div>
            <div>
              <div style="font-weight:700;font-size:13.5px;">Visual Sales Pipeline</div>
              <div style="font-size:12px;color:#94a3b8;">Drag-and-drop Kanban stages with weighted forecasting.</div>
            </div>
          </div>
          <div class="feature-item">
            <div class="feature-icon">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
            </div>
            <div>
              <div style="font-weight:700;font-size:13.5px;">Connected Timeline &amp; Reports</div>
              <div style="font-size:12px;color:#94a3b8;">Every lead conversion, call, task, and stage shift tracked live.</div>
            </div>
          </div>
        </div>
      </div>

      <div style="font-size:12px;color:#64748b;position:relative;z-index:1;">
        &copy; 2026 Social Amplifiers CRM &middot; Custom PHP &amp; MySQL Core
      </div>
    </section>

    <section class="auth-panel">
      <div class="auth-box">
        @if (!empty($flash))
          @foreach ($flash as $type => $messages)
            @foreach ($messages as $msg)
              <div class="alert alert-{{ $type === 'error' ? 'error' : 'success' }}">{{ $msg }}</div>
            @endforeach
          @endforeach
        @endif
        @yield('content')
      </div>
    </section>
  </div>
  @yield('scripts')
</body>
</html>
