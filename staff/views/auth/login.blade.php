@extends('layouts.guest')

@section('styles')
<style>
  .quick-login-box {
    margin-top: 24px;
    padding-top: 18px;
    border-top: 1px dashed #e5e7eb;
  }
  .quick-login-label {
    font-size: 11px;
    font-weight: 700;
    color: #6b7280;
    text-transform: uppercase;
    letter-spacing: 0.06em;
    margin-bottom: 10px;
  }
  .quick-login-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 8px;
  }
  @media (max-width: 380px) {
    .quick-login-grid { grid-template-columns: 1fr; }
  }
  .quick-role-btn {
    padding: 9px 10px;
    border-radius: 9px;
    border: 1px solid #e5e7eb;
    background: #f9fafb;
    color: #111827;
    font-size: 12.5px;
    font-weight: 700;
    font-family: inherit;
    cursor: pointer;
    transition: all 0.15s ease;
  }
  .quick-role-btn:hover {
    background: #eef2ff;
    border-color: #c7d2fe;
    color: #4f46e5;
    transform: translateY(-1px);
  }
</style>
@endsection

@section('content')
  <div style="margin-bottom:26px;">
    <h2 style="margin:0 0 6px;font-size:24px;font-weight:800;letter-spacing:-0.025em;">Welcome back</h2>
    <p style="margin:0;color:#6b7280;font-size:13.5px;">Sign in to access your AmplifyCRM workspace.</p>
  </div>

  <form id="loginForm" method="POST" action="{{ route_url('login') }}" autocomplete="on">
    @csrf
    <div class="form-group">
      <label class="form-label" for="loginEmail">Work Email</label>
      <input type="email" id="loginEmail" name="email" class="form-control" required placeholder="name@company.com" autocomplete="email">
    </div>
    <div class="form-group">
      <label class="form-label" for="loginPassword">Password</label>
      <input type="password" id="loginPassword" name="password" class="form-control" required placeholder="Enter your password" autocomplete="current-password">
    </div>
    <button type="submit" class="btn btn-primary" style="width:100%;margin-top:4px;">Sign in to Workspace</button>
  </form>

  <div class="quick-login-box">
    <div class="quick-login-label">Temporary Quick Login (Remove before go-live)</div>
    <div class="quick-login-grid">
      <button type="button" class="quick-role-btn" onclick="autoLogin('admin@crm.local')">Admin</button>
      <button type="button" class="quick-role-btn" onclick="autoLogin('manager@crm.local')">Manager</button>
      <button type="button" class="quick-role-btn" onclick="autoLogin('member@crm.local')">Member</button>
    </div>
  </div>

  <p style="margin:18px 0 0;font-size:12px;color:#9ca3af;text-align:center;">
    Protected by session hardening, CSRF tokens &amp; brute-force throttling.
  </p>
@endsection

@section('scripts')
<script>
  function autoLogin(email) {
    const emailInput = document.getElementById('loginEmail');
    const passInput = document.getElementById('loginPassword');
    const form = document.getElementById('loginForm');
    if (emailInput && passInput && form) {
      emailInput.value = email;
      passInput.value = 'Password@123';
      form.submit();
    }
  }
</script>
@endsection
