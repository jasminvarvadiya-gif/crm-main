@extends('layouts.app')

@section('heading', 'Dashboard & Overview')

@section('styles')
<style>
  .kpi-card {
    background: var(--bg-card);
    border: 1px solid var(--border);
    border-radius: var(--radius);
    padding: 20px;
    box-shadow: var(--shadow-sm);
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 14px;
    transition: transform 0.16s ease, box-shadow 0.16s ease;
  }
  .kpi-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(15, 23, 42, 0.06);
  }
  .kpi-label { font-size: 12.5px; font-weight: 700; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.04em; }
  .kpi-value { font-size: 28px; font-weight: 800; margin: 6px 0 4px; color: var(--text-main); line-height: 1.15; letter-spacing: -0.02em; }
  .kpi-sub { font-size: 13px; color: var(--text-muted); }
  .kpi-icon {
    width: 44px; height: 44px; border-radius: 11px;
    display: grid; place-items: center; flex-shrink: 0;
  }
  .kpi-icon.blue   { background: var(--primary-soft); color: var(--primary); }
  .kpi-icon.indigo { background: var(--purple-soft); color: var(--purple); }
  .kpi-icon.green  { background: var(--success-soft); color: var(--success); }
  .kpi-icon.red    { background: var(--danger-soft); color: var(--danger); }

  .timeline { display: flex; flex-direction: column; gap: 14px; }
  .timeline-item { display: flex; gap: 12px; padding-bottom: 14px; border-bottom: 1px solid var(--border); }
  .timeline-item:last-child { border-bottom: none; padding-bottom: 0; }
  .timeline-dot { width: 10px; height: 10px; border-radius: 50%; background: var(--primary); margin-top: 7px; flex-shrink: 0; }
  .task-row {
    display: flex; justify-content: space-between; align-items: center;
    padding: 10px 0; border-bottom: 1px solid var(--border); gap: 12px;
  }
  .task-row:last-child { border-bottom: none; padding-bottom: 0; }
  .task-row:first-child { padding-top: 0; }
</style>
@endsection

@section('content')
  <div class="grid grid-4" style="margin-bottom:22px;">
    <div class="kpi-card">
      <div>
        <div class="kpi-label">Active Leads</div>
        <div class="kpi-value">{{ $kpis['active_leads'] }}</div>
        <div class="kpi-sub">In intake &amp; qualification</div>
      </div>
      <div class="kpi-icon blue">
        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
      </div>
    </div>

    <div class="kpi-card">
      <div>
        <div class="kpi-label">Open Pipeline</div>
        <div class="kpi-value">{{ format_money($kpis['pipeline_value']) }}</div>
        <div class="kpi-sub">{{ $kpis['open_deals'] }} active opportunities</div>
      </div>
      <div class="kpi-icon indigo">
        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
      </div>
    </div>

    <div class="kpi-card">
      <div>
        <div class="kpi-label">Closed Won</div>
        <div class="kpi-value" style="color:var(--success);">{{ format_money($kpis['won_value']) }}</div>
        <div class="kpi-sub">{{ $kpis['won_deals'] }} won deals</div>
      </div>
      <div class="kpi-icon green">
        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
      </div>
    </div>

    <div class="kpi-card">
      <div>
        <div class="kpi-label">Overdue Follow-Ups</div>
        <div class="kpi-value" style="color:{{ $kpis['overdue_tasks'] > 0 ? 'var(--danger)' : 'var(--text-main)' }};">
          {{ $kpis['overdue_tasks'] }}
        </div>
        <div class="kpi-sub">{{ $kpis['total_contacts'] }} total contacts</div>
      </div>
      <div class="kpi-icon red">
        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
      </div>
    </div>
  </div>

  <div class="grid grid-2">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">Sales Pipeline Funnel</h3>
        <a href="{{ route_url('deals') }}" class="btn btn-outline btn-sm">Open Kanban</a>
      </div>
      <div class="card-body">
        @php $maxVal = max(1, array_sum(array_column($pipelineBreakdown, 'stage_value'))); @endphp
        @foreach ($pipelineBreakdown as $stage)
          @php $pct = min(100, round(((float)$stage['stage_value'] / $maxVal) * 100)); @endphp
          <div style="margin-bottom:14px;">
            <div style="display:flex;justify-content:space-between;font-size:14px;margin-bottom:5px;align-items:center;">
              <span>
                <span style="display:inline-block;width:10px;height:10px;border-radius:50%;background:{{ $stage['color'] }};margin-right:7px;"></span>
                <strong>{{ $stage['name'] }}</strong>
                <span style="color:var(--text-muted);font-size:13px;">({{ $stage['deal_count'] }} · {{ $pct }}%)</span>
              </span>
              <strong>{{ format_money($stage['stage_value']) }}</strong>
            </div>
            <div style="height:9px;background:#e2e8f0;border-radius:999px;overflow:hidden;">
              <div style="height:100%;width:{{ $pct }}%;background:{{ $stage['color'] }};border-radius:999px;"></div>
            </div>
          </div>
        @endforeach
      </div>
    </div>

    <div class="card">
      <div class="card-header">
        <h3 class="card-title">Pending Tasks &amp; Follow-Ups</h3>
        <a href="{{ route_url('tasks') }}" class="btn btn-outline btn-sm">All Tasks</a>
      </div>
      <div class="card-body">
        @if (empty($upcomingTasks))
          <p style="color:var(--text-muted);margin:0;">All caught up! No pending follow-up tasks.</p>
        @else
          @foreach ($upcomingTasks as $task)
            <div class="task-row">
              <div style="min-width:0;">
                <div style="font-weight:600;">{{ $task['title'] }}</div>
                <div style="font-size:13px;color:var(--text-muted);">
                  Due {{ format_datetime($task['due_date']) }} · {{ $task['assigned_to_name'] ?? 'Unassigned' }}
                </div>
              </div>
              <form method="POST" action="{{ route_url('tasks/toggle') }}" style="flex-shrink:0;">
                @csrf
                <input type="hidden" name="id" value="{{ $task['id'] }}">
                <input type="hidden" name="status" value="completed">
                <button type="submit" class="btn btn-outline btn-sm">Done</button>
              </form>
            </div>
          @endforeach
        @endif
      </div>
    </div>
  </div>

  <div class="grid grid-2">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">Recent Leads</h3>
        <a href="{{ route_url('leads') }}" class="btn btn-outline btn-sm">View All</a>
      </div>
      <div class="table-wrap">
        <table class="crm-table">
          <thead>
            <tr><th>Lead</th><th>Company</th><th>Status</th><th>Est. Value</th></tr>
          </thead>
          <tbody>
            @if (empty($recentLeads))
              <tr><td colspan="4" style="text-align:center;color:var(--text-muted);padding:20px;">No leads yet.</td></tr>
            @else
              @foreach ($recentLeads as $lead)
                <tr>
                  <td><a href="{{ route_url('leads/show', ['id' => $lead['id']]) }}"><strong>{{ $lead['full_name'] }}</strong></a></td>
                  <td>{{ $lead['company_name'] ?: '—' }}</td>
                  <td><span class="badge badge-primary">{{ ucfirst($lead['status']) }}</span></td>
                  <td><strong>{{ format_money($lead['estimated_value']) }}</strong></td>
                </tr>
              @endforeach
            @endif
          </tbody>
        </table>
      </div>
    </div>

    <div class="card">
      <div class="card-header">
        <h3 class="card-title">Recent Activity Stream</h3>
        <a href="{{ route_url('activities') }}" class="btn btn-outline btn-sm">Timeline</a>
      </div>
      <div class="card-body">
        @if (empty($recentActivities))
          <p style="color:var(--text-muted);margin:0;">No recent activities logged.</p>
        @else
          <div class="timeline">
            @foreach ($recentActivities as $act)
              <div class="timeline-item">
                <div class="timeline-dot"></div>
                <div>
                  <div><strong>{{ $act['subject'] }}</strong> <span class="badge badge-gray">{{ ucfirst($act['related_type']) }}</span></div>
                  <div style="font-size:13px;color:var(--text-muted);">{{ $act['user_name'] ?? 'System' }} · {{ format_datetime($act['created_at']) }}</div>
                </div>
              </div>
            @endforeach
          </div>
        @endif
      </div>
    </div>
  </div>
@endsection
