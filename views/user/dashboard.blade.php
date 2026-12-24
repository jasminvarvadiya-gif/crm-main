@extends('layouts.app')

@section('heading', 'Dashboard & Overview')

@section('styles')
<style>
  .kpi-card {
    background: var(--bg-card);
    border: 1px solid var(--border);
    border-radius: var(--radius);
    padding: 18px;
    box-shadow: var(--shadow-sm);
  }
  .kpi-label { font-size: 12px; font-weight: 600; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.04em; }
  .kpi-value { font-size: 26px; font-weight: 800; margin: 6px 0 2px; color: var(--text-main); }
  .kpi-sub { font-size: 12px; color: var(--text-muted); }
  .timeline { display: flex; flex-direction: column; gap: 14px; }
  .timeline-item { display: flex; gap: 12px; padding-bottom: 14px; border-bottom: 1px solid var(--border); }
  .timeline-item:last-child { border-bottom: none; padding-bottom: 0; }
  .timeline-dot { width: 10px; height: 10px; border-radius: 50%; background: var(--primary); margin-top: 6px; flex-shrink: 0; }
</style>
@endsection

@section('content')
  <div class="grid grid-4" style="margin-bottom:20px;">
    <div class="kpi-card">
      <div class="kpi-label">Active Leads</div>
      <div class="kpi-value">{{ $kpis['active_leads'] }}</div>
      <div class="kpi-sub">In intake &amp; qualification</div>
    </div>
    <div class="kpi-card">
      <div class="kpi-label">Open Pipeline</div>
      <div class="kpi-value">{{ format_money($kpis['pipeline_value']) }}</div>
      <div class="kpi-sub">{{ $kpis['open_deals'] }} active opportunities</div>
    </div>
    <div class="kpi-card">
      <div class="kpi-label">Closed Won Revenue</div>
      <div class="kpi-value" style="color:var(--success);">{{ format_money($kpis['won_value']) }}</div>
      <div class="kpi-sub">{{ $kpis['won_deals'] }} won deals</div>
    </div>
    <div class="kpi-card">
      <div class="kpi-label">Overdue Follow-Ups</div>
      <div class="kpi-value" style="color:{{ $kpis['overdue_tasks'] > 0 ? 'var(--danger)' : 'var(--text-main)' }};">
        {{ $kpis['overdue_tasks'] }}
      </div>
      <div class="kpi-sub">{{ $kpis['total_contacts'] }} total contacts</div>
    </div>
  </div>

  <div class="grid grid-2">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">Sales Pipeline Funnel</h3>
        <a href="{{ route_url('deals') }}" class="btn btn-outline btn-sm">Open Kanban</a>
      </div>
      <div class="card-body">
        @foreach ($pipelineBreakdown as $stage)
          <div style="margin-bottom:12px;">
            <div style="display:flex;justify-content:space-between;font-size:13px;margin-bottom:4px;">
              <span>
                <span style="display:inline-block;width:10px;height:10px;border-radius:50%;background:{{ $stage['color'] }};margin-right:6px;"></span>
                <strong>{{ $stage['name'] }}</strong> ({{ $stage['deal_count'] }})
              </span>
              <strong>{{ format_money($stage['stage_value']) }}</strong>
            </div>
            @php
              $maxVal = max(1, array_sum(array_column($pipelineBreakdown, 'stage_value')));
              $pct = min(100, round(((float)$stage['stage_value'] / $maxVal) * 100));
            @endphp
            <div style="height:8px;background:#e2e8f0;border-radius:999px;overflow:hidden;">
              <div style="height:100%;width:{{ $pct }}%;background:{{ $stage['color'] }};"></div>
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
            <div style="display:flex;justify-content:space-between;align-items:center;padding:8px 0;border-bottom:1px solid var(--border);gap:10px;">
              <div>
                <div style="font-weight:600;">{{ $task['title'] }}</div>
                <div style="font-size:12px;color:var(--text-muted);">
                  Due {{ format_datetime($task['due_date']) }} · {{ $task['assigned_to_name'] ?? 'Unassigned' }}
                </div>
              </div>
              <form method="POST" action="{{ route_url('tasks/toggle') }}">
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
            @foreach ($recentLeads as $lead)
              <tr>
                <td><a href="{{ route_url('leads/show', ['id' => $lead['id']]) }}"><strong>{{ $lead['full_name'] }}</strong></a></td>
                <td>{{ $lead['company_name'] ?: '—' }}</td>
                <td><span class="badge badge-primary">{{ ucfirst($lead['status']) }}</span></td>
                <td>{{ format_money($lead['estimated_value']) }}</td>
              </tr>
            @endforeach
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
        <div class="timeline">
          @foreach ($recentActivities as $act)
            <div class="timeline-item">
              <div class="timeline-dot"></div>
              <div>
                <div><strong>{{ $act['subject'] }}</strong> <span class="badge badge-gray">{{ ucfirst($act['related_type']) }}</span></div>
                <div style="font-size:12px;color:var(--text-muted);">{{ $act['user_name'] ?? 'System' }} · {{ format_datetime($act['created_at']) }}</div>
              </div>
            </div>
          @endforeach
        </div>
      </div>
    </div>
  </div>
@endsection
