@extends('layouts.app')

@section('heading', 'Dashboard')

@section('styles')
<style>
  /* =====================================================================
     MANAGER PANEL — Executive Team Command Hub
     Sapphire Split Hero · Quota Ring · Leaderboard · Tabbed Focus Grid
     ===================================================================== */
  .mgr-hero {
    display: grid;
    grid-template-columns: 1.35fr 1fr;
    gap: 20px;
    padding: 26px 28px;
    border-radius: 22px;
    margin-bottom: 18px;
    position: relative;
    overflow: hidden;
    color: #f8fafc;
    background:
      radial-gradient(circle at 86% 18%, var(--accent-glow, rgba(14, 165, 233, 0.35)) 0%, transparent 44%),
      radial-gradient(circle at 10% 88%, rgba(255, 255, 255, 0.08) 0%, transparent 42%),
      linear-gradient(128deg, #0b192c 0%, var(--primary) 62%, #0f2e4a 100%);
    border: 1px solid rgba(255, 255, 255, 0.14);
    box-shadow: 0 18px 36px -18px rgba(11, 25, 44, 0.45);
  }
  .mgr-hero::after {
    content: '';
    position: absolute;
    inset: 0;
    background-image: radial-gradient(rgba(255, 255, 255, 0.12) 1px, transparent 1px);
    background-size: 20px 20px;
    opacity: 0.32;
    pointer-events: none;
  }
  .mgr-hero-left, .mgr-hero-right { position: relative; z-index: 1; }
  .mgr-hero-left { display: flex; flex-direction: column; justify-content: space-between; gap: 14px; }
  .mgr-badge-row { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }
  .mgr-eyebrow {
    display: inline-flex; align-items: center; gap: 7px;
    padding: 4px 12px; border-radius: 999px;
    font-size: 10.5px; font-weight: 800; letter-spacing: 0.06em; text-transform: uppercase;
    background: rgba(255, 255, 255, 0.14); color: #f8fafc;
    border: 1px solid rgba(255, 255, 255, 0.22); backdrop-filter: blur(8px);
  }
  .mgr-live-dot {
    width: 7px; height: 7px; border-radius: 50%;
    background: #38bdf8; box-shadow: 0 0 0 3px rgba(56, 189, 248, 0.32);
  }
  .mgr-title { margin: 0; font-size: 27px; font-weight: 800; letter-spacing: -0.03em; line-height: 1.15; color: #fff; }
  .mgr-sub { margin: 0; font-size: 13px; color: rgba(241, 245, 249, 0.8); max-width: 480px; line-height: 1.5; }
  .mgr-actions { display: flex; gap: 8px; flex-wrap: wrap; }
  .mgr-actions a.mgr-pill-btn,
  .mgr-actions a.mgr-pill-btn:visited {
    display: inline-flex; align-items: center; gap: 6px;
    padding: 8px 15px; border-radius: 999px; font-size: 12px; font-weight: 700;
    background: rgba(11, 25, 44, 0.38); color: #ffffff !important;
    border: 1px solid rgba(255, 255, 255, 0.32); backdrop-filter: blur(8px);
    text-decoration: none; transition: all 0.16s ease;
  }
  .mgr-actions a.mgr-pill-btn:hover {
    background: rgba(11, 25, 44, 0.58); color: #ffffff !important;
    border-color: rgba(255, 255, 255, 0.55); transform: translateY(-1px); opacity: 1;
  }
  .mgr-actions a.mgr-pill-btn.solid,
  .mgr-actions a.mgr-pill-btn.solid:visited {
    background: #ffffff; color: #0f172a !important; border-color: #ffffff;
    box-shadow: 0 4px 14px rgba(11, 25, 44, 0.2);
  }
  .mgr-actions a.mgr-pill-btn.solid:hover {
    background: #f1f5f9; color: #0f172a !important; border-color: #f1f5f9;
  }

  .mgr-hero-right {
    display: flex; align-items: center; gap: 16px;
    background: rgba(11, 25, 44, 0.34);
    border: 1px solid rgba(255, 255, 255, 0.16);
    border-radius: 18px;
    padding: 16px 18px;
    backdrop-filter: blur(10px);
  }
  .mgr-ring-box { display: flex; flex-direction: column; align-items: center; flex-shrink: 0; }
  .mgr-ring-cap { font-size: 10px; font-weight: 700; letter-spacing: 0.06em; text-transform: uppercase; color: rgba(241, 245, 249, 0.72); margin-top: 4px; }
  .mgr-hero-stats { flex: 1; display: grid; gap: 9px; min-width: 0; }
  .mgr-hstat {
    display: flex; align-items: center; justify-content: space-between; gap: 10px;
    padding: 8px 12px; border-radius: 12px;
    background: rgba(255, 255, 255, 0.08);
    border: 1px solid rgba(255, 255, 255, 0.1);
  }
  .mgr-hstat-lbl { font-size: 11px; color: rgba(241, 245, 249, 0.74); font-weight: 600; }
  .mgr-hstat-val { font-size: 14px; font-weight: 800; color: #fff; font-variant-numeric: tabular-nums; white-space: nowrap; }

  .mgr-kpi-grid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 14px; margin-bottom: 18px; }
  .mgr-kpi {
    display: flex; align-items: center; gap: 14px;
    background: var(--bg-surface); border: 1px solid var(--border);
    border-radius: 18px; padding: 16px 18px; box-shadow: var(--shadow-xs);
    position: relative; overflow: hidden;
    transition: transform 0.18s ease, box-shadow 0.18s ease, border-color 0.18s ease;
  }
  .mgr-kpi::before {
    content: ''; position: absolute; left: 0; top: 14px; bottom: 14px; width: 3.5px;
    border-radius: 0 4px 4px 0; background: var(--mk-accent, var(--primary));
  }
  .mgr-kpi:hover { transform: translateY(-2px); box-shadow: var(--shadow-sm); border-color: var(--mk-accent, var(--primary)); }
  .mgr-kpi-ico {
    width: 44px; height: 44px; border-radius: 14px; display: grid; place-items: center; flex-shrink: 0;
    background: var(--mk-soft, var(--primary-soft)); color: var(--mk-accent, var(--primary));
  }
  .mgr-kpi-body { min-width: 0; flex: 1; }
  .mgr-kpi-lbl { font-size: 10.5px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.06em; color: var(--text-muted); }
  .mgr-kpi-val { font-size: 22px; font-weight: 800; letter-spacing: -0.025em; color: var(--text-primary); font-variant-numeric: tabular-nums; line-height: 1.2; margin-top: 2px; }
  .mgr-kpi-sub { font-size: 11px; color: var(--text-muted); margin-top: 2px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }

  .bento-card, .mgr-lb-card {
    background: var(--bg-surface); border: 1px solid var(--border);
    border-radius: 18px; box-shadow: var(--shadow-xs); overflow: hidden;
  }
  .mgr-lb-card { border-radius: 20px; margin-bottom: 18px; }
  .bento-head {
    padding: 15px 20px; border-bottom: 1px solid var(--border);
    display: flex; align-items: center; justify-content: space-between; gap: 10px; flex-wrap: wrap;
  }
  .bento-title { margin: 0; font-size: 14.5px; font-weight: 800; letter-spacing: -0.02em; color: var(--text-primary); }
  .bento-body { padding: 18px 20px; }

  .mgr-lb-list { display: grid; gap: 10px; padding: 16px 20px 20px; }
  .mgr-rep-row {
    display: grid;
    grid-template-columns: 34px minmax(180px, 1.3fr) minmax(120px, 1.2fr) repeat(3, minmax(66px, 0.55fr)) minmax(96px, 0.8fr) auto;
    align-items: center; gap: 12px; padding: 12px 14px; border-radius: 14px;
    background: var(--bg-canvas); border: 1px solid var(--border);
    transition: border-color 0.16s ease, transform 0.16s ease;
  }
  .mgr-rep-row:hover { border-color: var(--primary-border); transform: translateX(2px); }
  .mgr-rank {
    width: 28px; height: 28px; border-radius: 9px; display: grid; place-items: center;
    font-size: 12px; font-weight: 800; background: var(--bg-subtle); color: var(--text-secondary);
  }
  .mgr-rank.r1 { background: #fef3c7; color: #b45309; border: 1px solid #fcd34d; }
  .mgr-rank.r2 { background: #e2e8f0; color: #334155; border: 1px solid #cbd5e1; }
  .mgr-rank.r3 { background: #ffedd5; color: #c2410c; border: 1px solid #fdba74; }
  html[data-theme="dark"] .mgr-rank.r1 { background: rgba(245, 158, 11, 0.22); color: #fcd34d; border-color: rgba(251, 191, 36, 0.45); }
  html[data-theme="dark"] .mgr-rank.r2 { background: rgba(148, 163, 184, 0.2); color: #e2e8f0; border-color: rgba(148, 163, 184, 0.4); }
  html[data-theme="dark"] .mgr-rank.r3 { background: rgba(249, 115, 22, 0.22); color: #fdba74; border-color: rgba(251, 146, 60, 0.4); }
  .mgr-rep-info { display: flex; align-items: center; gap: 10px; min-width: 0; }
  .mgr-rep-name { font-size: 13px; font-weight: 800; color: var(--text-primary); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
  .mgr-rep-role { font-size: 11px; color: var(--text-muted); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
  .mgr-stat-cell { text-align: center; }
  .mgr-stat-num { font-size: 13.5px; font-weight: 800; color: var(--text-primary); font-variant-numeric: tabular-nums; }
  .mgr-stat-lbl { font-size: 10px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.04em; color: var(--text-muted); }
  .mgr-rev-val { font-size: 14px; font-weight: 800; color: var(--primary); font-variant-numeric: tabular-nums; text-align: right; }

  .rev-bars { display: flex; align-items: flex-end; justify-content: space-between; gap: 12px; height: 196px; padding-top: 18px; }
  .rev-col { flex: 1; display: flex; flex-direction: column; align-items: center; justify-content: flex-end; gap: 6px; height: 100%; }
  .rev-amt { font-size: 11px; font-weight: 700; color: var(--text-secondary); font-variant-numeric: tabular-nums; }
  .rev-track { width: 100%; max-width: 42px; height: 132px; background: var(--bg-subtle); border-radius: 10px; display: flex; align-items: flex-end; overflow: hidden; }
  .rev-fill { width: 100%; border-radius: 10px 10px 4px 4px; background: linear-gradient(180deg, var(--accent), var(--primary)); transition: height 0.4s ease; }
  .rev-lbl { font-size: 11.5px; font-weight: 700; color: var(--text-muted); }

  .donut-legend { width: 100%; display: grid; gap: 8px; }
  .dl-row { display: flex; align-items: center; justify-content: space-between; font-size: 12.5px; padding: 6px 10px; border-radius: 9px; background: var(--bg-canvas); border: 1px solid var(--border); }
  .dl-dot { display: inline-block; width: 9px; height: 9px; border-radius: 3px; margin-right: 7px; }
  .prog-row { margin-bottom: 14px; }
  .prog-row:last-child { margin-bottom: 0; }
  .prog-meta { display: flex; justify-content: space-between; align-items: center; font-size: 12.5px; margin-bottom: 6px; gap: 8px; }
  .prog-track { height: 8px; background: var(--bg-subtle); border-radius: 999px; overflow: hidden; }
  .prog-fill { height: 100%; border-radius: 999px; transition: width 0.4s ease; }

  .task-row {
    display: flex; justify-content: space-between; align-items: center; gap: 10px;
    padding: 10px 12px; border-radius: 11px; background: var(--bg-canvas);
    border: 1px solid var(--border); margin-bottom: 8px;
  }
  .task-row:last-child { margin-bottom: 0; }
  .dash-tl { display: flex; flex-direction: column; }
  .dash-tl-item { display: flex; gap: 11px; padding-bottom: 14px; position: relative; }
  .dash-tl-item:not(:last-child)::before { content: ''; position: absolute; left: 4.5px; top: 16px; bottom: 0; width: 1.5px; background: var(--border); }
  .dash-tl-item:last-child { padding-bottom: 0; }
  .dash-tl-dot { width: 10px; height: 10px; border-radius: 50%; background: var(--accent); box-shadow: 0 0 0 3px var(--primary-soft); margin-top: 5px; flex-shrink: 0; z-index: 1; }

  .mgr-tabs { display: inline-flex; gap: 4px; padding: 3px; border-radius: 999px; background: var(--bg-subtle); border: 1px solid var(--border); }
  .mgr-tab-btn {
    border: 0; background: transparent; color: var(--text-muted);
    font-family: inherit; font-size: 11.5px; font-weight: 700;
    padding: 5px 12px; border-radius: 999px; cursor: pointer; transition: all 0.15s ease;
  }
  .mgr-tab-btn.active { background: var(--bg-surface); color: var(--text-primary); box-shadow: var(--shadow-xs); }
  .mgr-tab-pane { display: none; }
  .mgr-tab-pane.active { display: block; }

  .mgr-analytics { display: grid; grid-template-columns: 1.45fr 1fr; gap: 16px; margin-bottom: 18px; }
  .mgr-focus-grid { display: grid; grid-template-columns: 1fr 1fr 1.15fr; gap: 16px; }

  @media (max-width: 1200px) {
    .mgr-kpi-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    .mgr-analytics, .mgr-focus-grid, .mgr-hero { grid-template-columns: 1fr; }
    .mgr-rep-row { grid-template-columns: 32px 1fr auto; gap: 10px; }
    .mgr-hide-md { display: none; }
  }
  @media (max-width: 680px) {
    .mgr-kpi-grid { grid-template-columns: 1fr; }
    .mgr-hero { padding: 20px; }
    .mgr-hero-right { flex-direction: column; align-items: stretch; }
  }
</style>
@endsection

@section('content')
  @php
    $trend = $revenueTrend ?? [];
    $maxRev = max(1, !empty($trend) ? max(array_column($trend, 'revenue')) : 1);
    $wl = $winLoss ?? ['won' => ['cnt'=>0,'val'=>0], 'open' => ['cnt'=>0,'val'=>0], 'lost' => ['cnt'=>0,'val'=>0], 'win_rate' => 0, 'total_cnt' => 0];
    $totalDeals = max(1, (int)$wl['total_cnt']);
    $circ = 2 * M_PI * 46;
    $wonLen  = ($wl['won']['cnt'] / $totalDeals) * $circ;
    $openLen = ($wl['open']['cnt'] / $totalDeals) * $circ;
    $lostLen = ($wl['lost']['cnt'] / $totalDeals) * $circ;
    $team = $teamPerformance ?? [];
    $teamSize = count($team);
    $totalTarget = array_sum(array_map(fn($r) => (float)($r['target_amount'] ?? 0), $salesTargets ?? []));
    $totalAchieved = array_sum(array_map(fn($r) => (float)($r['achieved_amount'] ?? 0), $salesTargets ?? []));
    $teamAttain = $totalTarget > 0 ? round(($totalAchieved / $totalTarget) * 100) : (int)$wl['win_rate'];
    $teamAttainClamped = min(100, max(0, $teamAttain));
    $ringCirc = 2 * M_PI * 38;
    $ringDash = ($teamAttainClamped / 100) * $ringCirc;
    $maxRepRev = max(1, !empty($team) ? max(array_map(fn($m) => (float)($m['won_revenue'] ?? 0), $team)) : 1);
    $total6mRev = array_sum(array_map(fn($pt) => (float)($pt['revenue'] ?? 0), $trend));
  @endphp

  <!-- 1. Split Command Hero Banner -->
  <div class="mgr-hero">
    <div class="mgr-hero-left">
      <div>
        <div class="mgr-badge-row">
          <span class="mgr-eyebrow"><span class="mgr-live-dot"></span> Team Command Center &middot; Level 2</span>
          <span class="mgr-eyebrow">{{ date('D, M j') }}</span>
        </div>
        <h2 class="mgr-title" style="margin-top:12px;">Welcome back, {{ explode(' ', $user['name'])[0] }}</h2>
        <p class="mgr-sub" style="margin-top:6px;">Monitor direct reports, balance lead assignments, track monthly team quotas, and accelerate open deals from one command hub.</p>
      </div>
      <div class="mgr-actions">
        <a href="{{ route_url('leads') }}" class="mgr-pill-btn solid">+ Manage Leads</a>
        <a href="{{ route_url('deals') }}" class="mgr-pill-btn">Pipeline Board</a>
        <a href="{{ route_url('tasks') }}" class="mgr-pill-btn">Follow-Ups</a>
        <a href="{{ route_url('chat') }}" class="mgr-pill-btn">Team Chat</a>
        <a href="{{ route_url('reports') }}" class="mgr-pill-btn">Team Reports</a>
      </div>
    </div>

    <div class="mgr-hero-right">
      <div class="mgr-ring-box">
        <svg width="96" height="96" viewBox="0 0 96 96" aria-label="Team Quota Attainment">
          <circle cx="48" cy="48" r="38" fill="none" stroke="rgba(255,255,255,0.16)" stroke-width="9"/>
          <circle cx="48" cy="48" r="38" fill="none" stroke="#38bdf8" stroke-width="9" stroke-linecap="round" stroke-dasharray="{{ $ringDash }} {{ $ringCirc }}" transform="rotate(-90 48 48)"/>
          <text x="48" y="47" text-anchor="middle" fill="#ffffff" font-size="18" font-weight="800">{{ $teamAttain }}%</text>
          <text x="48" y="61" text-anchor="middle" fill="rgba(241,245,249,0.75)" font-size="8.5" font-weight="700">{{ $totalTarget > 0 ? 'QUOTA' : 'WIN RATE' }}</text>
        </svg>
        <span class="mgr-ring-cap">{{ $totalTarget > 0 ? format_money($totalAchieved) : 'Team Pulse' }}</span>
      </div>
      <div class="mgr-hero-stats">
        <div class="mgr-hstat">
          <span class="mgr-hstat-lbl">Active Roster</span>
          <span class="mgr-hstat-val">{{ $teamSize }} {{ $teamSize === 1 ? 'Member' : 'Members' }}</span>
        </div>
        <div class="mgr-hstat">
          <span class="mgr-hstat-lbl">Win Rate</span>
          <span class="mgr-hstat-val" style="color:#6ee7b7;">{{ $wl['win_rate'] }}%</span>
        </div>
        <div class="mgr-hstat">
          <span class="mgr-hstat-lbl">6-Mo Won</span>
          <span class="mgr-hstat-val">{{ format_money($total6mRev) }}</span>
        </div>
      </div>
    </div>
  </div>

  <!-- 2. Executive KPI Ribbon -->
  <div class="mgr-kpi-grid">
    <div class="mgr-kpi" style="--mk-accent:var(--primary);--mk-soft:var(--primary-soft);">
      <div class="mgr-kpi-ico">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
      </div>
      <div class="mgr-kpi-body">
        <div class="mgr-kpi-lbl">Team Leads</div>
        <div class="mgr-kpi-val">{{ $kpis['active_leads'] }}</div>
        <div class="mgr-kpi-sub">Active in intake &amp; qualification</div>
      </div>
    </div>

    <div class="mgr-kpi" style="--mk-accent:#0284c7;--mk-soft:var(--info-soft);">
      <div class="mgr-kpi-ico">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="5" height="18" rx="1.5"/><rect x="10" y="3" width="5" height="12" rx="1.5"/><rect x="17" y="3" width="4" height="16" rx="1.5"/></svg>
      </div>
      <div class="mgr-kpi-body">
        <div class="mgr-kpi-lbl">Open Pipeline</div>
        <div class="mgr-kpi-val">{{ format_money($kpis['pipeline_value']) }}</div>
        <div class="mgr-kpi-sub">{{ $kpis['open_deals'] }} deals currently active</div>
      </div>
    </div>

    <div class="mgr-kpi" style="--mk-accent:#059669;--mk-soft:var(--success-soft);">
      <div class="mgr-kpi-ico">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
      </div>
      <div class="mgr-kpi-body">
        <div class="mgr-kpi-lbl">Closed Won</div>
        <div class="mgr-kpi-val" style="color:var(--success);">{{ format_money($kpis['won_value']) }}</div>
        <div class="mgr-kpi-sub">{{ $kpis['won_deals'] }} won deals &middot; {{ $wl['win_rate'] }}% rate</div>
      </div>
    </div>

    <div class="mgr-kpi" style="--mk-accent:{{ $kpis['overdue_tasks'] > 0 ? '#dc2626' : '#d97706' }};--mk-soft:{{ $kpis['overdue_tasks'] > 0 ? 'var(--danger-soft)' : 'var(--warning-soft)' }};">
      <div class="mgr-kpi-ico">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
      </div>
      <div class="mgr-kpi-body">
        <div class="mgr-kpi-lbl">Overdue Tasks</div>
        <div class="mgr-kpi-val" style="color:{{ $kpis['overdue_tasks'] > 0 ? 'var(--danger)' : 'var(--text-primary)' }};">{{ $kpis['overdue_tasks'] }}</div>
        <div class="mgr-kpi-sub">{{ $kpis['total_contacts'] }} team contacts tracked</div>
      </div>
    </div>
  </div>

  <!-- 3. Team Performance Leaderboard -->
  <div class="mgr-lb-card">
    <div class="bento-head">
      <div>
        <h3 class="bento-title">Team Performance Leaderboard</h3>
        <div style="font-size:11.5px;color:var(--text-muted);margin-top:2px;">Live ranking of you and your direct reports by closed revenue &amp; execution.</div>
      </div>
      <div style="display:flex;gap:8px;align-items:center;">
        <span class="badge badge-primary">{{ $teamSize }} Active</span>
        <a href="{{ route_url('reports') }}" class="btn btn-outline btn-sm" style="border-radius:999px;">Export Report</a>
      </div>
    </div>
    @if (empty($team))
      <div class="bento-body"><p style="color:var(--text-muted);margin:0;">No active team members found.</p></div>
    @else
      <div class="mgr-lb-list">
        @foreach ($team as $idx => $rep)
          @php
            $rank = $idx + 1;
            $revPct = ((float)$rep['won_revenue'] > 0) ? max(6, round(((float)$rep['won_revenue'] / $maxRepRev) * 100)) : 2;
            $rankClass = $rank <= 3 ? 'r' . $rank : '';
          @endphp
          <div class="mgr-rep-row">
            <div class="mgr-rank {{ $rankClass }}">{{ $rank }}</div>
            <div class="mgr-rep-info">
              <span class="mini-avatar" style="width:34px;height:34px;font-size:12px;">{{ strtoupper(substr($rep['name'], 0, 2)) }}</span>
              <div style="min-width:0;">
                <div class="mgr-rep-name">{{ $rep['name'] }}</div>
                <div class="mgr-rep-role">{{ $rep['job_title'] ?: role_label($rep['role']) }}</div>
              </div>
            </div>
            <div class="mgr-hide-md">
              <div style="display:flex;justify-content:space-between;font-size:10.5px;color:var(--text-muted);margin-bottom:4px;font-weight:700;">
                <span>Share</span><span>{{ $revPct }}%</span>
              </div>
              <div class="prog-track" style="height:7px;">
                <div class="prog-fill" style="width:{{ $revPct }}%;background:linear-gradient(90deg,var(--primary),var(--accent));"></div>
              </div>
            </div>
            <div class="mgr-stat-cell mgr-hide-md">
              <div class="mgr-stat-num">{{ (int)$rep['leads_count'] }}</div>
              <div class="mgr-stat-lbl">Leads</div>
            </div>
            <div class="mgr-stat-cell mgr-hide-md">
              <div class="mgr-stat-num">{{ (int)$rep['won_deals'] }}</div>
              <div class="mgr-stat-lbl">Won</div>
            </div>
            <div class="mgr-stat-cell mgr-hide-md">
              <div class="mgr-stat-num">{{ (int)$rep['completed_tasks'] }}</div>
              <div class="mgr-stat-lbl">Tasks</div>
            </div>
            <div class="mgr-rev-val">{{ format_money($rep['won_revenue']) }}</div>
            <a href="{{ route_url('chat') }}" class="btn btn-outline btn-sm mgr-hide-md" style="border-radius:999px;padding:5px 11px;">Ping</a>
          </div>
        @endforeach
      </div>
    @endif
  </div>

  <!-- 4. Analytics Deck -->
  <div class="mgr-analytics">
    <div class="bento-card">
      <div class="bento-head">
        <div>
          <h3 class="bento-title">6-Month Team Revenue Velocity</h3>
          <div style="font-size:11.5px;color:var(--text-muted);margin-top:2px;">Total won revenue across the last 6 months: <strong>{{ format_money($total6mRev) }}</strong></div>
        </div>
        <a href="{{ route_url('reports') }}" class="btn btn-outline btn-sm" style="border-radius:999px;">Full Analytics</a>
      </div>
      <div class="bento-body">
        <div class="rev-bars">
          @foreach ($trend as $pt)
            @php $pct = $pt['revenue'] > 0 ? max(12, round(($pt['revenue'] / $maxRev) * 100)) : 4; @endphp
            <div class="rev-col" title="{{ $pt['label'] }}: {{ format_money($pt['revenue']) }} ({{ $pt['deal_count'] }} deals)">
              <span class="rev-amt">{{ $pt['revenue'] > 0 ? '$' . number_format($pt['revenue'] / 1000, 1) . 'k' : '$0' }}</span>
              <div class="rev-track"><div class="rev-fill" style="height:{{ $pct }}%;"></div></div>
              <span class="rev-lbl">{{ $pt['label'] }}</span>
            </div>
          @endforeach
        </div>
      </div>
    </div>

    <div class="bento-card">
      <div class="bento-head">
        <h3 class="bento-title">Pipeline Funnel &amp; Outcomes</h3>
        <span class="badge badge-success">{{ $wl['win_rate'] }}% Win</span>
      </div>
      <div class="bento-body">
        <div style="display:flex;align-items:center;gap:16px;margin-bottom:14px;padding-bottom:14px;border-bottom:1px solid var(--border);flex-wrap:wrap;">
          <svg width="96" height="96" viewBox="0 0 128 128" aria-label="Deal Outcomes" style="flex-shrink:0;">
            <circle cx="64" cy="64" r="46" fill="none" stroke="var(--bg-subtle)" stroke-width="15"/>
            <circle cx="64" cy="64" r="46" fill="none" stroke="#10b981" stroke-width="15" stroke-dasharray="{{ $wonLen }} {{ $circ }}" stroke-dashoffset="0" transform="rotate(-90 64 64)"/>
            <circle cx="64" cy="64" r="46" fill="none" stroke="#0284c7" stroke-width="15" stroke-dasharray="{{ $openLen }} {{ $circ }}" stroke-dashoffset="{{ -$wonLen }}" transform="rotate(-90 64 64)"/>
            <circle cx="64" cy="64" r="46" fill="none" stroke="#e11d48" stroke-width="15" stroke-dasharray="{{ $lostLen }} {{ $circ }}" stroke-dashoffset="{{ -($wonLen + $openLen) }}" transform="rotate(-90 64 64)"/>
            <text x="64" y="64" text-anchor="middle" fill="var(--text-primary)" font-size="20" font-weight="800">{{ $wl['win_rate'] }}%</text>
            <text x="64" y="80" text-anchor="middle" fill="var(--text-muted)" font-size="10" font-weight="700">WIN</text>
          </svg>
          <div class="donut-legend" style="flex:1;min-width:140px;">
            <div class="dl-row" style="padding:4px 9px;font-size:11.5px;"><span><span class="dl-dot" style="background:#10b981;"></span>Won ({{ $wl['won']['cnt'] }})</span><strong>{{ format_money($wl['won']['val']) }}</strong></div>
            <div class="dl-row" style="padding:4px 9px;font-size:11.5px;"><span><span class="dl-dot" style="background:#0284c7;"></span>Open ({{ $wl['open']['cnt'] }})</span><strong>{{ format_money($wl['open']['val']) }}</strong></div>
            <div class="dl-row" style="padding:4px 9px;font-size:11.5px;"><span><span class="dl-dot" style="background:#e11d48;"></span>Lost ({{ $wl['lost']['cnt'] }})</span><strong>{{ format_money($wl['lost']['val']) }}</strong></div>
          </div>
        </div>
        @php $maxStage = max(1, array_sum(array_column($pipelineBreakdown, 'stage_value'))); @endphp
        @foreach (array_slice($pipelineBreakdown, 0, 4) as $stage)
          @php $sPct = min(100, round(((float)$stage['stage_value'] / $maxStage) * 100)); @endphp
          <div class="prog-row" style="margin-bottom:10px;">
            <div class="prog-meta" style="font-size:12px;">
              <span><span style="display:inline-block;width:8px;height:8px;border-radius:50%;background:{{ $stage['color'] }};margin-right:6px;"></span><strong>{{ $stage['name'] }}</strong> <span style="color:var(--text-muted);">&middot; {{ $stage['deal_count'] }}</span></span>
              <strong style="font-variant-numeric:tabular-nums;">{{ format_money($stage['stage_value']) }}</strong>
            </div>
            <div class="prog-track" style="height:6px;"><div class="prog-fill" style="width:{{ $sPct }}%;background:{{ $stage['color'] }};"></div></div>
          </div>
        @endforeach
      </div>
    </div>
  </div>

  <!-- 5. Manager Focus Grid -->
  <div class="mgr-focus-grid">
    <div class="bento-card">
      <div class="bento-head">
        <h3 class="bento-title">Monthly Quotas ({{ date('M') }})</h3>
        <a href="{{ route_url('reports') }}" class="btn btn-outline btn-sm" style="border-radius:999px;">Manage</a>
      </div>
      <div class="bento-body">
        @if (empty($salesTargets))
          <p style="color:var(--text-muted);margin:0;">No sales targets configured for this month.</p>
        @else
          @foreach ($salesTargets as $st)
            @php $qPct = min(100, (float)$st['attainment_pct']); @endphp
            <div class="prog-row">
              <div class="prog-meta">
                <span class="owner-pill">
                  <span class="mini-avatar" style="width:22px;height:22px;font-size:9px;">{{ strtoupper(substr($st['name'], 0, 2)) }}</span>
                  <strong>{{ $st['name'] }}</strong>
                  <span class="badge badge-{{ $qPct >= 100 ? 'success' : 'gray' }}">{{ $st['attainment_pct'] }}%</span>
                </span>
                <strong style="font-variant-numeric:tabular-nums;font-size:11.5px;">{{ format_money($st['achieved_amount']) }} / {{ format_money($st['target_amount']) }}</strong>
              </div>
              <div class="prog-track"><div class="prog-fill" style="width:{{ $qPct }}%;background:linear-gradient(90deg,var(--primary),var(--accent));"></div></div>
            </div>
          @endforeach
        @endif
      </div>
    </div>

    <div class="bento-card">
      <div class="bento-head">
        <h3 class="bento-title">Team Follow-Ups</h3>
        <a href="{{ route_url('tasks') }}" class="btn btn-outline btn-sm" style="border-radius:999px;">All Tasks</a>
      </div>
      <div class="bento-body">
        @if (empty($upcomingTasks))
          <p style="color:var(--text-muted);margin:0;">All caught up! No pending tasks.</p>
        @else
          @foreach ($upcomingTasks as $task)
            @php $isLate = strtotime($task['due_date']) < time(); @endphp
            <div class="task-row">
              <div style="min-width:0;">
                <div style="font-weight:700;font-size:12.5px;color:var(--text-primary);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ $task['title'] }}</div>
                <div style="font-size:11px;color:{{ $isLate ? 'var(--danger)' : 'var(--text-muted)' }};font-weight:{{ $isLate ? '700' : '500' }};">
                  {{ $isLate ? 'Overdue · ' : '' }}{{ format_datetime($task['due_date']) }}
                </div>
              </div>
              <form method="POST" action="{{ route_url('tasks/toggle') }}" style="margin:0;">
                @csrf
                <input type="hidden" name="id" value="{{ $task['id'] }}">
                <input type="hidden" name="status" value="completed">
                <button type="submit" class="btn btn-outline btn-sm" style="border-radius:999px;padding:4px 10px;">Done</button>
              </form>
            </div>
          @endforeach
        @endif
      </div>
    </div>

    <div class="bento-card">
      <div class="bento-head">
        <div class="mgr-tabs" role="tablist">
          <button type="button" class="mgr-tab-btn active" onclick="switchMgrTab(this, 'mgrTabLeads')">Recent Leads</button>
          <button type="button" class="mgr-tab-btn" onclick="switchMgrTab(this, 'mgrTabActivity')">Activity</button>
        </div>
        <a href="{{ route_url('leads') }}" class="btn btn-outline btn-sm" style="border-radius:999px;">View All</a>
      </div>
      <div class="mgr-tab-pane active" id="mgrTabLeads">
        <div class="table-wrap">
          <table class="crm-table">
            <thead><tr><th>Lead</th><th>Status</th><th>Value</th></tr></thead>
            <tbody>
              @foreach ($recentLeads as $lead)
                <tr>
                  <td>
                    <span class="owner-pill">
                      <span class="mini-avatar">{{ strtoupper(substr($lead['full_name'], 0, 2)) }}</span>
                      <div>
                        <a href="{{ route_url('leads/show', ['id' => $lead['id']]) }}"><strong>{{ $lead['full_name'] }}</strong></a>
                        <div style="font-size:11px;color:var(--text-muted);">{{ $lead['company_name'] ?: '—' }}</div>
                      </div>
                    </span>
                  </td>
                  <td><span class="badge badge-primary">{{ ucfirst($lead['status']) }}</span></td>
                  <td><strong>{{ format_money($lead['estimated_value']) }}</strong></td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </div>
      <div class="mgr-tab-pane" id="mgrTabActivity">
        <div class="bento-body">
          <div class="dash-tl">
            @foreach ($recentActivities as $act)
              <div class="dash-tl-item">
                <div class="dash-tl-dot"></div>
                <div style="min-width:0;flex:1;">
                  <div style="font-weight:700;font-size:12.5px;color:var(--text-primary);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ $act['subject'] }}</div>
                  <div style="font-size:11px;color:var(--text-muted);">{{ $act['user_name'] ?? 'System' }} &middot; {{ time_ago($act['created_at']) }}</div>
                </div>
              </div>
            @endforeach
          </div>
        </div>
      </div>
    </div>
  </div>
@endsection

@section('scripts')
<script>
  function switchMgrTab(btn, paneId) {
    var wrap = btn.closest('.bento-card');
    if (!wrap) return;
    wrap.querySelectorAll('.mgr-tab-btn').forEach(function (b) { b.classList.remove('active'); });
    wrap.querySelectorAll('.mgr-tab-pane').forEach(function (p) { p.classList.remove('active'); });
    btn.classList.add('active');
    var target = document.getElementById(paneId);
    if (target) target.classList.add('active');
  }
</script>
@endsection
