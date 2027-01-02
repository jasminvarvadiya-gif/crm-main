@extends('layouts.app')

@section('heading', 'Admin · Users & 3-Level Role Hierarchy')

@section('styles')
<style>
  .admin-users-grid {
    display: grid;
    grid-template-columns: minmax(0, 1fr) minmax(0, 1.35fr);
    gap: 20px;
    align-items: start;
  }
  .admin-users-grid > .card { min-width: 0; margin-bottom: 0; }
  .active-toggle-group {
    display: flex;
    align-items: center;
    padding-top: 24px;
  }
  @media (max-width: 1100px) {
    .admin-users-grid { grid-template-columns: 1fr; }
  }
  @media (max-width: 768px) {
    .active-toggle-group { padding-top: 4px; }
    .admin-users-submit { width: 100%; }
  }
</style>
@endsection

@section('content')
  <div class="admin-users-grid">
    <div class="card">
      <div class="card-header"><h3 class="card-title">Create User Account</h3></div>
      <div class="card-body">
        <form method="POST" action="{{ route_url('admin/users/store') }}">
          @csrf
          <div class="form-grid">
            <div class="form-group">
              <label class="form-label">Full Name *</label>
              <input type="text" name="name" class="form-control" required>
            </div>
            <div class="form-group">
              <label class="form-label">Email *</label>
              <input type="email" name="email" class="form-control" required>
            </div>
            <div class="form-group">
              <label class="form-label">Password (min 6 chars) *</label>
              <input type="password" name="password" class="form-control" required minlength="6">
            </div>
            <div class="form-group">
              <label class="form-label">Hierarchy Role</label>
              <select name="role" class="form-control">
                <option value="member">Level 3 · Team Member (Sales Executive)</option>
                <option value="manager">Level 2 · Manager (Team Leader)</option>
                <option value="admin">Level 1 · Administrator</option>
              </select>
            </div>
            <div class="form-group">
              <label class="form-label">Reports To (Manager / Admin)</label>
              <select name="manager_id" class="form-control">
                <option value="">— None (Top Level) —</option>
                @foreach ($managers as $m)
                  <option value="{{ $m['id'] }}">{{ $m['name'] }} ({{ ucfirst($m['role']) }})</option>
                @endforeach
              </select>
            </div>
            <div class="form-group">
              <label class="form-label">Job Title</label>
              <input type="text" name="job_title" class="form-control" placeholder="Sales Executive">
            </div>
            <div class="form-group">
              <label class="form-label">Phone</label>
              <input type="text" name="phone" class="form-control">
            </div>
            <div class="form-group active-toggle-group">
              <label style="display:flex;align-items:center;gap:8px;font-weight:600;cursor:pointer;">
                <input type="checkbox" name="is_active" value="1" checked> Active Account
              </label>
            </div>
          </div>
          <button type="submit" class="btn btn-primary admin-users-submit">Create User</button>
        </form>
      </div>
    </div>

    <div class="card">
      <div class="card-header">
        <h3 class="card-title">Organizational Hierarchy Tree</h3>
        <span class="badge badge-gray">{{ count($users) }} Users</span>
      </div>
      <div class="card-body">
        <div class="table-wrap">
          <table class="crm-table">
            <thead><tr><th>User</th><th>Hierarchy Level</th><th>Reports To</th><th>Status</th><th>Action</th></tr></thead>
            <tbody>
              @foreach ($users as $u)
                <tr>
                  <td style="min-width:170px;">
                    <strong>{{ $u['name'] }}</strong>
                    <div style="font-size:12px;color:var(--text-muted);word-break:break-word;">{{ $u['email'] }}{{ $u['job_title'] ? ' · ' . $u['job_title'] : '' }}</div>
                  </td>
                  <td>
                    <span class="badge badge-{{ $u['role'] === 'admin' ? 'warning' : ($u['role'] === 'manager' ? 'info' : 'primary') }}">
                      {{ role_label($u['role']) }}
                    </span>
                  </td>
                  <td>{{ $u['manager_name'] ?: 'System Owner' }}</td>
                  <td>
                    <span class="badge badge-{{ $u['is_active'] ? 'success' : 'danger' }}">
                      {{ $u['is_active'] ? 'Active' : 'Disabled' }}
                    </span>
                  </td>
                  <td>
                    @if ((int)$u['id'] !== 1)
                      <form method="POST" action="{{ route_url('admin/users/delete') }}" onsubmit="return confirm('Delete user?');" style="display:inline;">
                        @csrf
                        <input type="hidden" name="id" value="{{ $u['id'] }}">
                        <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                      </form>
                    @else
                      <span style="font-size:12px;color:var(--text-muted);">Primary</span>
                    @endif
                  </td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
@endsection
