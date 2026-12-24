@extends('layouts.guest')

@section('styles')
<style>
  .demo-grid { display: grid; gap: 8px; margin-top: 10px; }
  .demo-role-btn {
    width: 100%;
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 10px 13px;
    border-radius: 10px;
    border: 1px solid #e5e7eb;
    background: #f9fafb;
    cursor: pointer;
    font-family: inherit;
    text-align: left;
    transition: all 0.15s ease;
  }
  .demo-role-btn:hover {
    background: #eef2ff;
    border-color: #c7d2fe;
    transform: translateX(2px);
  }
  .demo-role-name { font-size: 13px; font-weight: 700; color: #111827; }
  .demo-role-email { font-size: 11.5px; color: #6b7280; }
  .demo-role-pill {
    font-size: 10.5px;
    font-weight: 700;
    padding: 2px 8px;
    border-radius: 999px;
    background: #ffffff;
    border: 1px solid #e5e7eb;
    color: #4f46e5;
  }
</style>
@endsection

@section('content')
  <div style="margin-bottom:26px;">
    <h2 style="margin:0 0 6px;font-size:24px;font-weight:800;letter-spacing:-0.025em;">Welcome back</h2>
    <p style="margin:0;color:#6b7280;font-size:13.5px;">Sign in to access your AmplifyCRM workspace.</p>
  </div>

  <form method="POST" action="{{ route_url('login') }}">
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

  <div style="margin-top:26px;padding-top:20px;border-top:1px solid #e5e7eb;">
    <div style="font-size:11px;font-weight:700;color:#6b7280;text-transform:uppercase;letter-spacing:0.06em;">
      Quick Demo Access &middot; Password: <code style="color:#4f46e5;">Password@123</code>
    </div>
    <div class="demo-grid">
      <button type="button" class="demo-role-btn" onclick="fillDemoLogin('admin@crm.local')">
        <div>
          <div class="demo-role-name">Administrator</div>
          <div class="demo-role-email">admin@crm.local</div>
        </div>
        <span class="demo-role-pill">Level 1</span>
      </button>
      <button type="button" class="demo-role-btn" onclick="fillDemoLogin('manager@crm.local')">
        <div>
          <div class="demo-role-name">Sales Manager</div>
          <div class="demo-role-email">manager@crm.local</div>
        </div>
        <span class="demo-role-pill">Level 2</span>
      </button>
      <button type="button" class="demo-role-btn" onclick="fillDemoLogin('member@crm.local')">
        <div>
          <div class="demo-role-name">Team Member</div>
          <div class="demo-role-email">member@crm.local</div>
        </div>
        <span class="demo-role-pill">Level 3</span>
      </button>
    </div>
  </div>
@endsection

@section('scripts')
<script>
  function fillDemoLogin(email) {
    const emailInput = document.getElementById('loginEmail');
    const passInput = document.getElementById('loginPassword');
    if (emailInput && passInput) {
      emailInput.value = email;
      passInput.value = 'Password@123';
      emailInput.focus();
    }
  }
</script>
@endsection
