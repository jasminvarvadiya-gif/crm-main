@extends('layouts.guest')

@section('styles')
<style>
  .mnt-wrap { text-align: center; padding: 12px 6px; }
  .mnt-icon {
    width: 68px; height: 68px; border-radius: 20px; margin: 0 auto 18px;
    display: grid; place-items: center;
    background: #fffbeb; border: 1px solid #fcd34d; color: #b45309;
    box-shadow: 0 10px 26px -10px rgba(217, 119, 6, 0.35);
  }
  .mnt-pill {
    display: inline-flex; align-items: center; gap: 7px;
    padding: 4px 12px; border-radius: 999px;
    background: #fef3c7; color: #92400e; border: 1px solid #fcd34d;
    font-size: 11px; font-weight: 800; letter-spacing: 0.06em; text-transform: uppercase;
    margin-bottom: 14px;
  }
  .mnt-dot {
    width: 7px; height: 7px; border-radius: 50%; background: #d97706;
  }
  .mnt-title {
    margin: 0 0 8px; font-size: 24px; font-weight: 800; letter-spacing: -0.025em; color: #1f1c18;
  }
  .mnt-msg {
    margin: 0 auto 22px; font-size: 14px; line-height: 1.6; color: #4a443c; max-width: 360px;
  }
  .mnt-meta {
    padding: 12px 14px; border-radius: 12px; background: #ece7dc; border: 1px solid #e2dcd0;
    font-size: 12px; color: #4a443c; margin-bottom: 20px;
  }
  .mnt-actions { display: flex; gap: 10px; justify-content: center; flex-wrap: wrap; }
  .mnt-btn-outline {
    background: #faf7f2; color: #1f1c18; border: 1px solid #cfc7b8;
  }
  .mnt-btn-outline:hover { background: #ece7dc; }
</style>
@endsection

@section('content')
  <div class="mnt-wrap">
    <div class="mnt-icon">
      <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
        <path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/>
      </svg>
    </div>
    <span class="mnt-pill"><span class="mnt-dot"></span> Scheduled Maintenance &middot; 503</span>
    <h1 class="mnt-title">We&rsquo;ll Be Right Back</h1>
    <p class="mnt-msg">{{ $maintenanceMessage ?? 'We are currently performing scheduled maintenance and database backups. Please check back in a few minutes.' }}</p>
    <div class="mnt-meta">
      Access for Managers and Staff is temporarily paused while Administrators complete system updates.
    </div>
    <div class="mnt-actions">
      <a href="{{ route_url('dashboard') }}" class="btn btn-primary">Check Again</a>
      @if (Auth::check())
        <a href="{{ route_url('logout') }}" class="btn mnt-btn-outline">Sign Out</a>
      @else
        <a href="{{ route_url('login') }}" class="btn mnt-btn-outline">Admin Sign In</a>
      @endif
    </div>
  </div>
@endsection
