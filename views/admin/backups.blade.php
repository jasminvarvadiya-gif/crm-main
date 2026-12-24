@extends('layouts.app')

@section('heading', 'Admin · Database Backups & Security Logs')

@section('actions')
  <form method="POST" action="{{ route_url('admin/backups/create') }}" style="display:inline;">
    @csrf
    <button type="submit" class="btn btn-primary btn-sm">Generate SQL Backup Now</button>
  </form>
@endsection

@section('content')
  <div class="grid grid-2">
    <div class="card">
      <div class="card-header"><h3 class="card-title">Database Backups</h3></div>
      <div class="table-wrap">
        <table class="crm-table">
          <thead><tr><th>Filename</th><th>Size</th><th>Created By</th><th>Date</th><th>Action</th></tr></thead>
          <tbody>
            @if (empty($backups))
              <tr><td colspan="5" style="color:var(--text-muted);text-align:center;">No backups generated yet. Click "Generate SQL Backup Now".</td></tr>
            @else
              @foreach ($backups as $b)
                <tr>
                  <td><strong>{{ $b['filename'] }}</strong></td>
                  <td>{{ number_format((float)$b['file_size_bytes'] / 1024, 1) }} KB</td>
                  <td>{{ $b['created_by_name'] ?? 'System' }}</td>
                  <td>{{ format_datetime($b['created_at']) }}</td>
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
      <div class="card-header"><h3 class="card-title">Authentication &amp; Security Audit Log</h3></div>
      <div class="table-wrap">
        <table class="crm-table">
          <thead><tr><th>Event</th><th>User</th><th>IP</th><th>Time</th></tr></thead>
          <tbody>
            @foreach ($securityLogs as $log)
              <tr>
                <td>
                  <span class="badge badge-{{ str_contains($log['event_type'], 'fail') ? 'danger' : 'success' }}">
                    {{ $log['event_type'] }}
                  </span>
                </td>
                <td>{{ $log['user_name'] ?? ($log['details'] ?: 'Guest') }}</td>
                <td>{{ $log['ip_address'] ?: '—' }}</td>
                <td>{{ format_datetime($log['created_at']) }}</td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>
  </div>
@endsection
