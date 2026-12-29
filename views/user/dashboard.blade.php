@extends('layouts.app')

@section('heading', 'Dashboard')

@section('styles')
  <style>
    .hero-strip {
      background: var(--bg-surface);
      color: var(--text-primary);
      border: 1px solid var(--border);
      border-radius: var(--radius-lg);
      padding: 20px 24px;
      margin-bottom: 20px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 18px;
      flex-wrap: wrap;
      box-shadow: var(--shadow-xs);
      position: relative;
      overflow: hidden;
    }

    .hero-strip::before {
      content: '';
      position: absolute;
      left: 0;
      top: 0;
      bottom: 0;
      width: 4px;
      background: linear-gradient(180deg, var(--accent, #10b981), var(--primary, #0f4c45));
    }

    .hero-title {
      margin: 0 0 3px;
      font-size: 21px;
      font-weight: 800;
      letter-spacing: -0.025em;
      color: var(--text-primary);
    }

    .hero-sub {
      margin: 0;
      font-size: 13px;
      color: var(--text-muted);
    }

    .hero-actions {
      display: flex;
      gap: 8px;
      flex-wrap: wrap;
    }

    .hero-btn {
      padding: 8px 14px;
      border-radius: 9px;
      font-size: 12.5px;
      font-weight: 600;
      background: var(--bg-subtle);
      color: var(--text-primary);
      border: 1px solid var(--border);
      transition: all 0.15s ease;
    }

    .hero-btn:hover {
      background: var(--primary);
      color: #fff;
      border-color: var(--primary);
      opacity: 1;
    }

    .kpi-card {
      background: var(--bg-surface);
      border: 1px solid var(--border);
      border-top: 3px solid var(--kpi-accent, var(--primary));
      border-radius: var(--radius-lg);
      padding: 18px 20px;
      box-shadow: var(--shadow-xs);
      transition: transform 0.15s ease, box-shadow 0.15s ease;
    }

    .kpi-card:hover {
      transform: translateY(-2px);
      box-shadow: var(--shadow-sm);
    }

    .kpi-top {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 10px;
    }

    .kpi-label {
      font-size: 11.5px;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.05em;
      color: var(--text-muted);
    }

    .kpi-icon {
      width: 36px;
      height: 36px;
      border-radius: 10px;
      display: grid;
      place-items: center;
      flex-shrink: 0;
    }

    .kpi-value {
      font-size: 28px;
      font-weight: 800;
      letter-spacing: -0.03em;
      margin: 10px 0 3px;
      color: var(--text-primary);
      font-variant-numeric: tabular-nums;
    }

    .kpi-sub {
      font-size: 12px;
      color: var(--text-muted);
    }

    .funnel-row {
      margin-bottom: 14px;
    }

    .funnel-row:last-child {
      margin-bottom: 0;
    }

    .funnel-meta {
      display: flex;
      justify-content: space-between;
      align-items: center;
      font-size: 13px;
      margin-bottom: 6px;
    }

    .funnel-dot {
      display: inline-block;
      width: 9px;
      height: 9px;
      border-radius: 50%;
      margin-right: 7px;
    }

    .funnel-track {
      height: 8px;
      background: var(--bg-subtle);
      border-radius: 999px;
      overflow: hidden;
    }

    .funnel-fill {
      height: 100%;
      border-radius: 999px;
      transition: width 0.35s ease;
    }

    .task-item {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 11px 0;
      border-bottom: 1px solid #f1f3f6;
      gap: 12px;
    }

    .task-item:first-child {
      padding-top: 2px;
    }

    .task-item:last-child {
      border-bottom: none;
      padding-bottom: 2px;
    }

    .timeline {
      display: flex;
      flex-direction: column;
    }

    .timeline-item {
      display: flex;
      gap: 12px;
      padding-bottom: 14px;
      position: relative;
    }

    .timeline-item:not(:last-child)::before {
      content: '';
      position: absolute;
      left: 4.5px;
      top: 16px;
      bottom: 0;
      width: 1.5px;
      background: var(--border);
    }

    .timeline-item:last-child {
      padding-bottom: 0;
    }

    .timeline-dot {
      width: 10px;
      height: 10px;
      border-radius: 50%;
      background: var(--primary);
      box-shadow: 0 0 0 3px var(--primary-soft);
      margin-top: 5px;
      flex-shrink: 0;
      z-index: 1;
    }
  </style>
@endsection

@section('content')
  <div class="hero-strip">
    <div>
      <h2 class="hero-title">Good day, {{ explode(' ', $user['name'])[0] }}</h2>
      <p class="hero-sub">Here is your live CRM snapshot across leads, deals, follow-ups, and team activity.</p>
    </div>
    <div class="hero-actions">
      <a href="{{ route_url('leads') }}" class="hero-btn">Manage Leads</a>
      <a href="{{ route_url('deals') }}" class="hero-btn">Open Pipeline</a>
      <a href="{{ route_url('reports') }}" class="hero-btn">View Reports</a>
    </div>
  </div>

  <div class="grid grid-4" style="margin-bottom:20px;">
    <div class="kpi-card" style="--kpi-accent:#0f4c45;">
      <div class="kpi-top">
        <span class="kpi-label">Active Leads</span>
        <span class="kpi-icon" style="background:var(--primary-soft);color:var(--primary);">
          <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <polygon
              points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2" />
          </svg>
        </span>
      </div>
      <div class="kpi-value">{{ $kpis['active_leads'] }}</div>
      <div class="kpi-sub">In intake &amp; qualification</div>
    </div>

    <div class="kpi-card" style="--kpi-accent:#0284c7;">
      <div class="kpi-top">
        <span class="kpi-label">Open Pipeline</span>
        <span class="kpi-icon" style="background:var(--info-soft);color:var(--info);">
          <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <rect x="3" y="3" width="5" height="18" rx="1.5" />
            <rect x="10" y="3" width="5" height="12" rx="1.5" />
            <rect x="17" y="3" width="4" height="16" rx="1.5" />
          </svg>
        </span>
      </div>
      <div class="kpi-value">{{ format_money($kpis['pipeline_value']) }}</div>
      <div class="kpi-sub">{{ $kpis['open_deals'] }} active opportunities</div>
    </div>

    <div class="kpi-card" style="--kpi-accent:#10b981;">
      <div class="kpi-top">
        <span class="kpi-label">Closed Won Revenue</span>
        <span class="kpi-icon" style="background:var(--success-soft);color:var(--success);">
          <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14" />
            <polyline points="22 4 12 14.01 9 11.01" />
          </svg>
        </span>
      </div>
      <div class="kpi-value" style="color:var(--success);">{{ format_money($kpis['won_value']) }}</div>
      <div class="kpi-sub">{{ $kpis['won_deals'] }} deals won</div>
    </div>

    <div class="kpi-card" style="--kpi-accent:{{ $kpis['overdue_tasks'] > 0 ? '#dc2626' : '#d97706' }};">
      <div class="kpi-top">
        <span class="kpi-label">Overdue Follow-Ups</span>
        <span class="kpi-icon"
          style="background:{{ $kpis['overdue_tasks'] > 0 ? 'var(--danger-soft)' : 'var(--bg-subtle)' }};color:{{ $kpis['overdue_tasks'] > 0 ? 'var(--danger)' : 'var(--text-muted)' }};">
          <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <circle cx="12" cy="12" r="10" />
            <polyline points="12 6 12 12 16 14" />
          </svg>
        </span>
      </div>
      <div class="kpi-value" style="color:{{ $kpis['overdue_tasks'] > 0 ? 'var(--danger)' : 'var(--text-primary)' }};">
        {{ $kpis['overdue_tasks'] }}
      </div>
      <div class="kpi-sub">{{ $kpis['total_contacts'] }} total contacts</div>
    </div>
  </div>

  <div class="grid grid-2">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">Sales Targets ({{ date('M Y') }})</h3>
        <a href="{{ route_url('reports') }}" class="btn btn-outline btn-sm">Manage Quotas</a>
      </div>
      <div class="card-body">
        @if (empty($salesTargets))
          <p style="color:var(--text-muted);margin:0;">No sales targets configured for this month.</p>
        @else
          @foreach ($salesTargets as $st)
            @php $qPct = min(100, (float) $st['attainment_pct']); @endphp
            <div class="funnel-row">
              <div class="funnel-meta">
                <span><strong>{{ $st['name'] }}</strong> <span
                    style="color:var(--text-muted);font-size:12px;">({{ $st['attainment_pct'] }}%)</span></span>
                <strong style="font-variant-numeric:tabular-nums;">{{ format_money($st['achieved_amount']) }} /
                  {{ format_money($st['target_amount']) }}</strong>
              </div>
              <div class="funnel-track">
                <div class="funnel-fill"
                  style="width:{{ $qPct }}%;background:linear-gradient(90deg,var(--primary),var(--accent));"></div>
              </div>
            </div>
          @endforeach
        @endif
      </div>
    </div>

    <div class="card">
      <div class="card-header">
        <h3 class="card-title">Sales Pipeline Funnel</h3>
        <a href="{{ route_url('deals') }}" class="btn btn-outline btn-sm">Open Kanban</a>
      </div>
      <div class="card-body">
        @foreach ($pipelineBreakdown as $stage)
          @php
            $maxVal = max(1, array_sum(array_column($pipelineBreakdown, 'stage_value')));
            $pct = min(100, round(((float) $stage['stage_value'] / $maxVal) * 100));
          @endphp
          <div class="funnel-row">
            <div class="funnel-meta">
              <span>
                <span class="funnel-dot" style="background:{{ $stage['color'] }};"></span>
                <strong>{{ $stage['name'] }}</strong>
                <span style="color:var(--text-muted);font-size:12px;"> &middot; {{ $stage['deal_count'] }} deals</span>
              </span>
              <strong style="font-variant-numeric:tabular-nums;">{{ format_money($stage['stage_value']) }}</strong>
            </div>
            <div class="funnel-track">
              <div class="funnel-fill" style="width:{{ $pct }}%;background:{{ $stage['color'] }};"></div>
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
            <div class="task-item">
              <div style="min-width:0;">
                <div style="font-weight:600;color:var(--text-primary);">{{ $task['title'] }}</div>
                <div style="font-size:12px;color:var(--text-muted);">
                  Due {{ format_datetime($task['due_date']) }} &middot; {{ $task['assigned_to_name'] ?? 'Unassigned' }}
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
            <tr>
              <th>Lead</th>
              <th>Company</th>
              <th>Status</th>
              <th>Est. Value</th>
            </tr>
          </thead>
          <tbody>
            @foreach ($recentLeads as $lead)
              <tr>
                <td><a
                    href="{{ route_url('leads/show', ['id' => $lead['id']]) }}"><strong>{{ $lead['full_name'] }}</strong></a>
                </td>
                <td>{{ $lead['company_name'] ?: '—' }}</td>
                <td><span class="badge badge-primary">{{ ucfirst($lead['status']) }}</span></td>
                <td><strong>{{ format_money($lead['estimated_value']) }}</strong></td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>

    <div class="card">
      <div class="card-header">
        <h3 class="card-title">Recent Activity Stream</h3>
        <a href="{{ route_url('activities') }}" class="btn btn-outline btn-sm">Full Timeline</a>
      </div>
      <div class="card-body">
        <div class="timeline">
          @foreach ($recentActivities as $act)
            <div class="timeline-item">
              <div class="timeline-dot"></div>
              <div style="flex:1;">
                <div style="display:flex;justify-content:space-between;gap:8px;align-items:center;">
                  <strong style="font-size:13px;">{{ $act['subject'] }}</strong>
                  <span class="badge badge-gray">{{ ucfirst($act['related_type']) }}</span>
                </div>
                <div style="font-size:11.5px;color:var(--text-muted);margin-top:2px;">
                  {{ $act['user_name'] ?? 'System' }} &middot; {{ format_datetime($act['created_at']) }}
                </div>
              </div>
            </div>
          @endforeach
        </div>
      </div>
    </div>
  </div>
@endsection