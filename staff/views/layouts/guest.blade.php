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
      --primary: #0f4c45;
      --primary-hover: #0a3631;
      --success: #059669;
      --success-soft: #ecfdf5;
      --danger: #dc2626;
      --danger-soft: #fef2f2;
      --text-primary: #141a18;
      --text-muted: #66706c;
      --border: #e5e2da;
    }
    *, *::before, *::after { box-sizing: border-box; }
    html.lenis, html.lenis body { height: auto; }
    .lenis.lenis-smooth { scroll-behavior: auto !important; }
    .lenis.lenis-stopped { overflow: hidden; }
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
      min-height: 100dvh;
      display: grid;
      grid-template-columns: 1.05fr 1fr;
    }
    .auth-showcase {
      background: radial-gradient(circle at 18% 18%, #134e4a 0%, #0c1f1d 55%, #071211 100%);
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
      width: 440px;
      height: 440px;
      right: -140px;
      bottom: -140px;
      border-radius: 50%;
      background: radial-gradient(circle, rgba(16, 185, 129, 0.28) 0%, transparent 70%);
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
      background: #f4edd9;
    }
    .auth-box { width: 100%; max-width: 400px; }
    .form-group { margin-bottom: 16px; }
    .form-label { display: block; font-size: 13.5px; font-weight: 600; color: #4d4129; margin-bottom: 6px; }
    .form-control {
      width: 100%; max-width: 100%; min-width: 0; padding: 11px 13px; border: 1px solid #c0b088; border-radius: 9px;
      font-size: 15px; font-family: inherit; background: #f4edd9; color: var(--text-primary);
      transition: border-color 0.15s, box-shadow 0.15s;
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
    .mobile-auth-brand { display: none; align-items: center; gap: 10px; margin-bottom: 20px; }
    @media (max-width: 1024px) {
      .auth-showcase { padding: 36px; }
      .showcase-title { font-size: 32px; }
    }
    @media (max-width: 900px) {
      .auth-split { grid-template-columns: 1fr; }
      .auth-showcase { display: none; }
      .auth-panel { min-height: 100vh; min-height: 100dvh; background: #ebe2ca; padding: 24px 16px; }
      .auth-box { background: #f4edd9; padding: 28px 24px; border-radius: 16px; border: 1px solid var(--border); box-shadow: 0 10px 28px rgba(43,36,22,0.08); }
      .mobile-auth-brand { display: flex; }
    }
    @media (max-width: 480px) {
      .auth-panel { padding: 16px 12px; }
      .auth-box { padding: 22px 18px; border-radius: 14px; }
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
              <stop offset="0%" stop-color="#10b981"/>
              <stop offset="100%" stop-color="#0f766e"/>
            </linearGradient>
          </defs>
          <rect width="40" height="40" rx="11" fill="url(#saAuthGrad)"/>
          <path d="M9 27L16 20L21 24L31 12" stroke="#ffffff" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"/>
          <circle cx="31" cy="12" r="2.8" fill="#fde68a"/>
          <circle cx="9" cy="27" r="2" fill="#d1fae5"/>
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

      <div style="font-size:12px;color:#94a3b8;position:relative;z-index:1;">
        &copy; 2026 &middot; Powered by <a href="https://socialamplifiers.com/" target="_blank" rel="noopener noreferrer" style="color:#6ee7b7;font-weight:700;text-decoration:none;">Social Amplifiers</a>
      </div>
    </section>

    <section class="auth-panel">
      <div class="auth-box">
        <div class="mobile-auth-brand">
          <svg width="34" height="34" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
            <defs>
              <linearGradient id="saAuthMobGrad" x1="0" y1="0" x2="40" y2="40" gradientUnits="userSpaceOnUse">
                <stop offset="0%" stop-color="#10b981"/>
                <stop offset="100%" stop-color="#0f766e"/>
              </linearGradient>
            </defs>
            <rect width="40" height="40" rx="11" fill="url(#saAuthMobGrad)"/>
            <path d="M9 27L16 20L21 24L31 12" stroke="#ffffff" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"/>
            <circle cx="31" cy="12" r="2.8" fill="#fde68a"/>
            <circle cx="9" cy="27" r="2" fill="#d1fae5"/>
          </svg>
          <div>
            <div style="font-size:16px;font-weight:800;letter-spacing:-0.02em;color:var(--text-primary);line-height:1.2;">AmplifyCRM</div>
            <div style="font-size:11.5px;color:var(--text-muted);">Social Amplifiers</div>
          </div>
        </div>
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
  <script src="https://cdn.jsdelivr.net/npm/lenis@1.1.18/dist/lenis.min.js" defer></script>
  <script>
    document.addEventListener('DOMContentLoaded', () => {
      if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
      if (typeof window.Lenis !== 'function') return;
      const lenis = new window.Lenis({
        duration: 1.05,
        easing: (t) => Math.min(1, 1.001 - Math.pow(2, -10 * t)),
        smoothWheel: true,
      });
      function raf(time) {
        lenis.raf(time);
        requestAnimationFrame(raf);
      }
      requestAnimationFrame(raf);
    });
  </script>
  @yield('scripts')
</body>
</html>
