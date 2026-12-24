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
      --primary: #2563eb;
      --primary-hover: #1d4ed8;
      --danger: #ef4444;
      --danger-soft: #fef2f2;
      --success: #10b981;
      --success-soft: #ecfdf5;
      --text-main: #0f172a;
      --radius-sm: 6px;
    }
    *, *::before, *::after { box-sizing: border-box; }
    body {
      margin: 0;
      font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
      font-size: 15px;
      line-height: 1.6;
      color: var(--text-main);
      -webkit-font-smoothing: antialiased;
    }
    .auth-wrap {
      min-height: 100vh;
      display: grid;
      place-items: center;
      padding: 24px;
      background: linear-gradient(135deg, #0f172a 0%, #1e293b 50%, #0f172a 100%);
    }
    .auth-card {
      width: 100%;
      max-width: 440px;
      background: #fff;
      border-radius: 14px;
      padding: 32px;
      box-shadow: 0 20px 50px rgba(0,0,0,0.35);
    }
    .brand-mark {
      border-radius: 9px;
      background: linear-gradient(135deg, #2563eb, #0ea5e9);
      display: grid;
      place-items: center;
      font-weight: 800;
      color: #fff;
    }
    .form-group { margin-bottom: 14px; }
    .form-label { display: block; font-size: 13.5px; font-weight: 600; color: #334155; margin-bottom: 6px; }
    .form-control {
      width: 100%;
      padding: 10px 13px;
      border: 1px solid #cbd5e1;
      border-radius: var(--radius-sm);
      font-size: 14px;
      font-family: inherit;
      background: #fff;
      color: var(--text-main);
      line-height: 1.5;
    }
    .form-control:focus { outline: none; border-color: var(--primary); box-shadow: 0 0 0 3px rgba(37,99,235,0.12); }
    .btn {
      display: inline-flex; align-items: center; justify-content: center; gap: 6px;
      padding: 8px 14px; border-radius: var(--radius-sm); font-size: 13px; font-weight: 600;
      border: 1px solid transparent; cursor: pointer; transition: all 0.15s; text-decoration: none;
    }
    .btn-primary { background: var(--primary); color: #fff; }
    .btn-primary:hover { background: var(--primary-hover); }
    .btn-outline { background: #fff; border-color: #e2e8f0; color: var(--text-main); }
    .btn-outline:hover { background: #f8fafc; }
    .btn-sm { padding: 5px 10px; font-size: 12px; }
    .alert { padding: 12px 16px; border-radius: var(--radius-sm); margin-bottom: 16px; font-weight: 500; border: 1px solid transparent; }
    .alert-success { background: var(--success-soft); border-color: #a7f3d0; color: #065f46; }
    .alert-error { background: var(--danger-soft); border-color: #fecaca; color: #991b1b; }
  </style>
  @yield('styles')
</head>
<body>
  <div class="auth-wrap">
    <div class="auth-card">
      @if (!empty($flash))
        @foreach ($flash as $type => $messages)
          @foreach ($messages as $msg)
            <div class="alert alert-{{ $type === 'error' ? 'error' : 'success' }}">{{ $msg }}</div>
          @endforeach
        @endforeach
      @endif
      @yield('content')
    </div>
  </div>
  @yield('scripts')
</body>
</html>
