@extends('layouts.app')

@section('heading', 'Tasks & Follow-Ups')

@section('content')
  <div class="grid grid-2">
    <div class="card">
      <div class="card-header"><h3 class="card-title">Schedule New Task / Follow-Up</h3></div>
      <div class="card-body">
        <form method="POST" action="{{ route_url('tasks/store') }}">
          @csrf
          <div class="form-grid">
            <div class="form-group full">
              <label class="form-label">Task Title *</label>
              <input type="text" name="title" class="form-control" required placeholder="e.g. Call prospect regarding proposal">
            </div>
            <div class="form-group">
              <label class="form-label">Type</label>
              <select name="task_type" class="form-control">
                @foreach (['follow_up','call','meeting','email','proposal','other'] as $tt)
                  <option value="{{ $tt }}">{{ ucfirst(str_replace('_', ' ', $tt)) }}</option>
                @endforeach
              </select>
            </div>
            <div class="form-group">
              <label class="form-label">Priority</label>
              <select name="priority" class="form-control">
                @foreach (['low','medium','high','urgent'] as $pr)
                  <option value="{{ $pr }}" {{ $pr === 'medium' ? 'selected' : '' }}>{{ ucfirst($pr) }}</option>
                @endforeach
              </select>
            </div>
            <div class="form-group">
              <label class="form-label">Due Date &amp; Time *</label>
              <input type="datetime-local" name="due_date" class="form-control" required value="{{ date('Y-m-d\TH:i', strtotime('+1 day')) }}">
            </div>
            <div class="form-group">
              <label class="form-label">Assign To</label>
              <select name="assigned_to" class="form-control">
                @foreach ($owners as $own)
                  <option value="{{ $own['id'] }}" {{ (int)$user['id'] === (int)$own['id'] ? 'selected' : '' }}>{{ $own['name'] }}</option>
                @endforeach
              </select>
            </div>
            <div class="form-group full">
              <label class="form-label">Description</label>
              <textarea name="description" class="form-control" rows="2"></textarea>
            </div>
          </div>
          <button type="submit" class="btn btn-primary">Schedule Task</button>
        </form>
      </div>
    </div>

    <div class="card">
      <div class="card-header"><h3 class="card-title">Task Queue</h3></div>
      <div class="card-body">
        <form method="GET" action="{{ BASE_URL }}/index.php" class="filter-bar">
          <input type="hidden" name="r" value="tasks">
          <select name="status" class="form-control">
            <option value="">All Statuses</option>
            @foreach (['pending','in_progress','completed','cancelled'] as $st)
              <option value="{{ $st }}" {{ $filters['status'] === $st ? 'selected' : '' }}>{{ ucfirst(str_replace('_', ' ', $st)) }}</option>
            @endforeach
          </select>
          <button type="submit" class="btn btn-outline">Filter</button>
        </form>

        <div class="table-wrap">
          <table class="crm-table">
            <thead><tr><th>Task</th><th>Due</th><th>Assigned</th><th>Status</th><th>Action</th></tr></thead>
            <tbody>
              @if (empty($tasks))
                <tr><td colspan="5" style="color:var(--text-muted);text-align:center;">No tasks found.</td></tr>
              @else
                @foreach ($tasks as $t)
                  @php $isOverdue = in_array($t['status'], ['pending','in_progress'], true) && strtotime($t['due_date']) < time(); @endphp
                  <tr>
                    <td style="min-width:170px;">
                      <strong style="word-break:break-word;">{{ $t['title'] }}</strong>
                      <div style="font-size:12px;color:var(--text-muted);">{{ ucfirst(str_replace('_', ' ', $t['task_type'])) }} · {{ ucfirst($t['priority']) }}</div>
                    </td>
                    <td style="color:{{ $isOverdue ? 'var(--danger)' : 'inherit' }};font-weight:{{ $isOverdue ? '700' : '400' }};">
                      {{ format_datetime($t['due_date']) }}
                    </td>
                    <td>{{ $t['assigned_to_name'] ?? '—' }}</td>
                    <td><span class="badge badge-{{ $t['status'] === 'completed' ? 'success' : ($isOverdue ? 'danger' : 'warning') }}">{{ ucfirst(str_replace('_', ' ', $t['status'])) }}</span></td>
                    <td>
                      @if ($t['status'] !== 'completed')
                        <form method="POST" action="{{ route_url('tasks/toggle') }}" style="display:inline;">
                          @csrf
                          <input type="hidden" name="id" value="{{ $t['id'] }}">
                          <input type="hidden" name="status" value="completed">
                          <button type="submit" class="btn btn-success btn-sm">Complete</button>
                        </form>
                      @endif
                    </td>
                  </tr>
                @endforeach
              @endif
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
@endsection
