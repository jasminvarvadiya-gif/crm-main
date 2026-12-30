@extends('layouts.app')

@section('heading', 'Admin · Database Backups & Security Logs')

@section('actions')
  <form method="POST" action="{{ route_url('admin/backups/create') }}" style="display:inline;">
    @csrf
    <button type="submit" class="btn btn-primary btn-sm">Generate SQL Backup Now</button>
  </form>
@endsection

@section('styles')
<style>
  .mnt-card {
    background: var(--bg-surface);
    border: 1px solid var(--border);
    border-radius: 16px;
    padding: 18px 20px;
    margin-bottom: 20px;
    box-shadow: var(--shadow-xs);
    display: flex;
    flex-direction: column;
    gap: 14px;
  }
  .mnt-card.is-on {
    border-color: #f59e0b;
    background: linear-gradient(135deg, var(--warning-soft) 0%, var(--bg-surface) 60%);
  }
  .mnt-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    flex-wrap: wrap;
  }
  .mnt-info { display: flex; align-items: center; gap: 12px; }
  .mnt-ico {
    width: 40px; height: 40px; border-radius: 12px; display: grid; place-items: center; flex-shrink: 0;
  }
  .mnt-ico.live { background: var(--success-soft); color: var(--success); }
  .mnt-ico.on   { background: var(--warning-soft); color: var(--warning); }
  .mnt-title { margin: 0; font-size: 15px; font-weight: 800; color: var(--text-primary); }
  .mnt-sub { margin: 2px 0 0; font-size: 12px; color: var(--text-muted); }
  .mnt-form {
    display: flex;
    gap: 10px;
    align-items: center;
    flex-wrap: wrap;
  }
  .mnt-form .form-control { flex: 1; min-width: 240px; }
  .mnt-note { font-size: 11.5px; color: var(--text-muted); }

  .admin-backups-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 20px;
    align-items: start;
  }
  .admin-backups-grid > .card { min-width: 0; margin-bottom: 0; }
  @media (max-width: 1200px) {
    .admin-backups-grid { grid-template-columns: 1fr; }
  }
</style>
@endsection

@section('content')
  @php
    $isMaintenance = (($settings['maintenance_mode'] ?? '0') === '1');
    $maintenanceMsg = (string)($settings['maintenance_message'] ?? 'We are currently performing scheduled maintenance and database backups. Please check back in a few minutes.');
  @endphp

  <!-- Maintenance Mode Control Card -->
  <div class="mnt-card {{ $isMaintenance ? 'is-on' : '' }}">
    <div class="mnt-top">
      <div class="mnt-info">
        <span class="mnt-ico {{ $isMaintenance ? 'on' : 'live' }}">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            @if ($isMaintenance)
              <path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/>
            @else
              <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
            @endif
          </svg>
        </span>
        <div>
          <h3 class="mnt-title">Maintenance Mode</h3>
          <p class="mnt-sub">
            @if ($isMaintenance)
              Temporarily pauses access for Managers &amp; Staff with a 503 Maintenance page.
            @else
              System is operating normally. Enable during upgrades, imports, or database restores.
            @endif
          </p>
        </div>
      </div>
      <span class="badge badge-{{ $isMaintenance ? 'warning' : 'success' }}" style="font-size:12px;padding:5px 12px;">
        {{ $isMaintenance ? '● MAINTENANCE ON' : '● SYSTEM LIVE' }}
      </span>
    </div>

    <form method="POST" action="{{ route_url('admin/maintenance/toggle') }}" class="mnt-form" onsubmit="return {{ $isMaintenance ? 'true' : "confirm('Enable Maintenance Mode? Managers and Staff will be temporarily blocked until you turn it off.')" }};">
      @csrf
      <input type="hidden" name="maintenance_mode" value="{{ $isMaintenance ? '0' : '1' }}">
      <input type="text" name="maintenance_message" class="form-control" maxlength="300" value="{{ $maintenanceMsg }}" placeholder="Custom maintenance notice shown to users...">
      @if ($isMaintenance)
        <button type="submit" class="btn btn-success">Disable &amp; Go Live</button>
      @else
        <button type="submit" class="btn btn-danger">Enable Maintenance Mode</button>
      @endif
    </form>
    <div class="mnt-note">
      Level 1 Administrators always keep full access while Maintenance Mode is active so you are never locked out. Every toggle is recorded in the Security Audit Log below.
    </div>
  </div>

  <div class="admin-backups-grid">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">Database Backups</h3>
        <span class="badge badge-gray">{{ count($backups) }} Files</span>
      </div>
      <div class="table-wrap">
        <table class="crm-table">
          <thead><tr><th>Filename</th><th>Size</th><th>Created By</th><th>Date</th><th>Action</th></tr></thead>
          <tbody>
            @if (empty($backups))
              <tr><td colspan="5" style="color:var(--text-muted);text-align:center;padding:20px;">No backups generated yet. Click "Generate SQL Backup Now".</td></tr>
            @else
              @foreach ($backups as $b)
                <tr>
                  <td style="word-break:break-word;"><strong>{{ $b['filename'] }}</strong></td>
                  <td style="white-space:nowrap;">{{ number_format((float)$b['file_size_bytes'] / 1024, 1) }} KB</td>
                  <td>{{ $b['created_by_name'] ?? 'System' }}</td>
                  <td style="white-space:nowrap;">{{ format_datetime($b['created_at']) }}</td>
                  <td>
                    <a href="{{ route_url('admin/backups/download', ['file' => $b['filename']]) }}" class="btn btn-outline btn-sm">Download .sql</a>
                  </td>
                </tr>
              @endforeach
            @endif
          </tbody>
        </table>
      </div>
    </div>

    <div class="card">
      <div class="card-header">
        <h3 class="card-title">Authentication &amp; Security Audit Log</h3>
        <span class="badge badge-gray">{{ count($securityLogs) }} Events</span>
      </div>
      <div class="table-wrap">
        <table class="crm-table">
          <thead><tr><th>Event</th><th>User</th><th>IP</th><th>Time</th></tr></thead>
          <tbody>
            @if (empty($securityLogs))
              <tr><td colspan="4" style="color:var(--text-muted);text-align:center;padding:20px;">No security events recorded yet.</td></tr>
            @else
              @foreach ($securityLogs as $log)
                @php
                  $evt = (string)($log['event_type'] ?? '');
                  $badgeType = str_contains($evt, 'fail') ? 'danger'
                    : (str_contains($evt, 'maintenance_enabled') ? 'warning'
                    : (str_contains($evt, 'maintenance_disabled') ? 'info' : 'success'));
                @endphp
                <tr>
                  <td>
                    <span class="badge badge-{{ $badgeType }}">
                      {{ $evt }}
                    </span>
                  </td>
                  <td style="word-break:break-word;">{{ $log['user_name'] ?? ($log['details'] ?: 'Guest') }}</td>
                  <td style="white-space:nowrap;">{{ $log['ip_address'] ?: '—' }}</td>
                  <td style="white-space:nowrap;">{{ format_datetime($log['created_at']) }}</td>
                </tr>
              @endforeach
            @endif
          </tbody>
        </table>
      </div>
    </div>
  </div>
@endsection
