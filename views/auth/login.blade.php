@extends('layouts.guest')

@section('content')
  <div style="text-align:center;margin-bottom:24px;">
    <div class="brand-mark" style="margin:0 auto 12px;width:48px;height:48px;font-size:18px;">SA</div>
    <h2 style="margin:0 0 4px;font-size:22px;">Social Amplifiers CRM</h2>
    <p style="margin:0;color:#64748b;font-size:13px;">Sign in to your role-based CRM workspace</p>
  </div>

  <form method="POST" action="{{ route_url('login') }}">
    @csrf
    <div class="form-group">
      <label class="form-label" for="loginEmail">Email Address</label>
      <input type="email" id="loginEmail" name="email" class="form-control" required placeholder="you@company.com">
    </div>
    <div class="form-group">
      <label class="form-label" for="loginPassword">Password</label>
      <input type="password" id="loginPassword" name="password" class="form-control" required placeholder="••••••••">
    </div>
    <button type="submit" class="btn btn-primary" style="width:100%;padding:10px;">Sign In</button>
  </form>

  <div style="margin-top:22px;padding-top:16px;border-top:1px solid #e2e8f0;">
    <div style="font-size:11.5px;font-weight:700;color:#64748b;text-transform:uppercase;margin-bottom:8px;">
      Quick Demo Logins (Password: Password@123)
    </div>
    <div style="display:flex;gap:8px;flex-wrap:wrap;">
      <button type="button" class="btn btn-outline btn-sm" onclick="fillDemoLogin('admin@crm.local')">Level 1: Admin</button>
      <button type="button" class="btn btn-outline btn-sm" onclick="fillDemoLogin('manager@crm.local')">Level 2: Manager</button>
      <button type="button" class="btn btn-outline btn-sm" onclick="fillDemoLogin('member@crm.local')">Level 3: Member</button>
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
    }
  }
</script>
@endsection
