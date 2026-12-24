@extends('layouts.guest')

@section('content')
  <div style="margin-bottom:26px;">
    <h2 style="margin:0 0 6px;font-size:24px;font-weight:800;letter-spacing:-0.025em;">Welcome back</h2>
    <p style="margin:0;color:#6b7280;font-size:13.5px;">Sign in to access your AmplifyCRM workspace.</p>
  </div>

  <form method="POST" action="{{ route_url('login') }}" autocomplete="on">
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

  <p style="margin:22px 0 0;font-size:12px;color:#9ca3af;text-align:center;">
    Protected by session hardening, CSRF tokens &amp; brute-force throttling.
  </p>
@endsection
