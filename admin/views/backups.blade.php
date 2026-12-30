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
                <tr>
                  <td>
                    <span class="badge badge-{{ str_contains($log['event_type'], 'fail') ? 'danger' : 'success' }}">
                      {{ $log['event_type'] }}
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
