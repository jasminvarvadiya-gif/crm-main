@extends('layouts.app')

@section('heading', 'Dashboard')

@section('styles')
<style>
  /* =====================================================================
     STAFF PANEL — Bento Command Center Dashboard
     Zero external libraries · Synced to Light/Dark & Personal Color Theme
     ===================================================================== */
  @keyframes fadeSlideUp {
    from { opacity: 0; transform: translateY(14px); }
    to { opacity: 1; transform: translateY(0); }
  }
  @keyframes pulseRing {
    0%, 100% { box-shadow: 0 0 0 3px var(--accent-glow, rgba(16,185,129,0.22)); }
    50% { box-shadow: 0 0 0 6px rgba(16,185,129,0.08); }
  }
  @keyframes barRise {
    from { transform: scaleY(0); }
    to { transform: scaleY(1); }
  }
  @keyframes barSlide {
    from { transform: scaleX(0); }
    to { transform: scaleX(1); }
  }
  @keyframes sparkDraw {
    from { stroke-dasharray: 200; stroke-dashoffset: 200; }
    to { stroke-dasharray: 200; stroke-dashoffset: 0; }
  }
  .kpi-spark path, .kpi-spark polyline {
    animation: sparkDraw 1s cubic-bezier(0.22, 1, 0.36, 1) 0.25s both;
  }

  .dash-hero {
    background-color: var(--bg-surface);
    background-image:
      radial-gradient(circle at 92% 16%, var(--accent-glow, rgba(16, 185, 129, 0.24)) 0%, transparent 42%),
      radial-gradient(circle at 8% 92%, var(--primary-soft) 0%, transparent 38%),
      radial-gradient(var(--border) 1px, transparent 1px);
    background-size: 100% 100%, 100% 100%, 18px 18px;
    border: 1px solid var(--border);
    border-radius: 20px;
    padding: 24px 26px;
    margin-bottom: 18px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 22px;
    flex-wrap: wrap;
    box-shadow: var(--shadow-sm);
    position: relative;
    overflow: hidden;
    animation: fadeSlideUp 0.42s cubic-bezier(0.22, 1, 0.36, 1) both;
  }
  .dash-hero::before {
    content: '';
    position: absolute;
    left: 0; top: 16px; bottom: 16px; width: 4.5px;
    border-radius: 0 6px 6px 0;
    background: linear-gradient(180deg, var(--accent), var(--primary));
  }
  .hero-eyebrow {
    display: inline-flex; align-items: center; gap: 7px;
    padding: 3.5px 11px; border-radius: 999px;
    font-size: 11px; font-weight: 700; letter-spacing: 0.03em;
    background: var(--primary-soft); color: var(--primary);
    border: 1px solid var(--primary-border); margin-bottom: 10px;
  }
  .hero-pulse {
    width: 7px; height: 7px; border-radius: 50%;
    background: var(--accent);
    box-shadow: 0 0 0 3px var(--accent-glow);
    animation: pulseRing 2.2s ease-in-out infinite;
  }
  .hero-title { margin: 0 0 5px; font-size: 25px; font-weight: 800; letter-spacing: -0.03em; color: var(--text-primary); line-height: 1.18; }
  .hero-sub { margin: 0; font-size: 13px; color: var(--text-muted); max-width: 500px; }
  .hero-right { display: flex; flex-direction: column; align-items: flex-end; gap: 12px; }
  .hero-metrics { display: flex; gap: 9px; flex-wrap: wrap; }
  .hero-metric {
    padding: 9px 14px; border-radius: 13px;
    background: var(--bg-surface); border: 1px solid var(--border);
    box-shadow: var(--shadow-xs); min-width: 102px;
    transition: transform 0.18s ease, border-color 0.18s ease, box-shadow 0.18s ease;
  }
  .hero-metric:hover { transform: translateY(-2px); border-color: var(--primary-border); box-shadow: var(--shadow-sm); }
  .hero-metric-lbl { font-size: 10px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.06em; color: var(--text-muted); }
  .hero-metric-val { font-size: 16px; font-weight: 800; color: var(--text-primary); font-variant-numeric: tabular-nums; margin-top: 2px; }
  .hero-actions { display: flex; gap: 7px; flex-wrap: wrap; }
  .hero-actions a.hero-btn,
  .hero-actions a.hero-btn:visited {
    display: inline-flex; align-items: center;
    padding: 7px 14px; border-radius: 999px; font-size: 12px; font-weight: 700;
    background: var(--bg-surface); color: var(--text-primary) !important;
    border: 1px solid var(--border-strong); text-decoration: none;
    transition: all 0.16s ease;
  }
  .hero-actions a.hero-btn:hover {
    background: var(--primary); color: #ffffff !important; border-color: var(--primary);
    transform: translateY(-1px); opacity: 1;
  }
  .hero-actions a.hero-btn.primary,
  .hero-actions a.hero-btn.primary:visited {
    background: var(--primary); color: #ffffff !important; border-color: var(--primary);
    box-shadow: 0 4px 12px -3px var(--accent-glow, rgba(16, 185, 129, 0.35));
  }
  .hero-actions a.hero-btn.primary:hover {
    filter: brightness(1.07); color: #ffffff !important;
  }
  html[data-theme="dark"] .hero-actions a.hero-btn.primary,
  html[data-theme="dark"] .hero-actions a.hero-btn.primary:visited,
  html[data-theme="dark"] .hero-actions a.hero-btn:hover {
    color: #0b100f !important;
  }

  .kpi-grid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 16px; margin-bottom: 18px; }
  .kpi-grid > *, .bento-charts > *, .bento-bottom > * { min-width: 0; }
  .kpi-card {
    background: var(--bg-surface); border: 1px solid var(--border); border-radius: 18px;
    padding: 18px 20px 14px; box-shadow: var(--shadow-xs); position: relative; overflow: hidden;
    transition: transform 0.22s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.22s ease, border-color 0.22s ease;
    animation: fadeSlideUp 0.45s cubic-bezier(0.22, 1, 0.36, 1) both;
  }
  .kpi-card:nth-child(1) { animation-delay: 0.04s; }
  .kpi-card:nth-child(2) { animation-delay: 0.10s; }
  .kpi-card:nth-child(3) { animation-delay: 0.16s; }
  .kpi-card:nth-child(4) { animation-delay: 0.22s; }
  .kpi-card::after {
    content: ''; position: absolute; left: 0; right: 0; bottom: 0; height: 3px;
    background: var(--kpi-accent, var(--primary)); opacity: 0.8;
    transition: height 0.2s ease, opacity 0.2s ease;
  }
  .kpi-card:hover { transform: translateY(-4px); box-shadow: 0 12px 26px rgba(15, 23, 42, 0.08); border-color: var(--kpi-accent, var(--primary)); }
  .kpi-card:hover::after { height: 4px; opacity: 1; }
  .kpi-top { display: flex; align-items: center; justify-content: space-between; gap: 10px; }
  .kpi-label { font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.06em; color: var(--text-muted); }
  .kpi-icon { width: 36px; height: 36px; border-radius: 11px; display: grid; place-items: center; flex-shrink: 0; transition: transform 0.22s ease; }
  .kpi-card:hover .kpi-icon { transform: scale(1.08) rotate(-4deg); }
  .kpi-bottom { display: flex; align-items: flex-end; justify-content: space-between; gap: 10px; margin-top: 10px; }
  .kpi-value { font-size: 27px; font-weight: 800; letter-spacing: -0.03em; color: var(--text-primary); font-variant-numeric: tabular-nums; line-height: 1.1; }
  .kpi-sub { font-size: 11.5px; color: var(--text-muted); margin-top: 5px; }
  .kpi-spark { width: 82px; height: 34px; flex-shrink: 0; overflow: visible; }

  .bento-charts { display: grid; grid-template-columns: 1.55fr 1fr; gap: 16px; margin-bottom: 18px; }
  .bento-card {
    background: var(--bg-surface); border: 1px solid var(--border); border-radius: 18px; box-shadow: var(--shadow-xs); overflow: hidden;
    transition: box-shadow 0.2s ease, border-color 0.2s ease;
    animation: fadeSlideUp 0.5s cubic-bezier(0.22, 1, 0.36, 1) 0.18s both;
  }
  .bento-card:hover { box-shadow: var(--shadow-sm); }
  .bento-head { padding: 15px 20px; border-bottom: 1px solid var(--border); display: flex; align-items: center; justify-content: space-between; gap: 10px; flex-wrap: wrap; }
  .bento-title { margin: 0; font-size: 14.5px; font-weight: 800; letter-spacing: -0.02em; color: var(--text-primary); }
  .bento-body { padding: 18px 20px; }

  .rev-bars { display: flex; align-items: flex-end; justify-content: space-between; gap: 12px; height: 196px; padding-top: 18px; }
  .rev-col { flex: 1; display: flex; flex-direction: column; align-items: center; justify-content: flex-end; gap: 6px; height: 100%; }
  .rev-amt { font-size: 11px; font-weight: 700; color: var(--text-secondary); font-variant-numeric: tabular-nums; transition: transform 0.18s ease, color 0.18s ease; }
  .rev-track { width: 100%; max-width: 42px; height: 132px; background: var(--bg-subtle); border-radius: 10px; display: flex; align-items: flex-end; overflow: hidden; }
  .rev-fill {
    width: 100%; border-radius: 10px 10px 4px 4px; background: linear-gradient(180deg, var(--accent), var(--primary));
    transform-origin: bottom; animation: barRise 0.6s cubic-bezier(0.22, 1, 0.36, 1) 0.25s both;
    transition: filter 0.18s ease;
  }
  .rev-col:hover .rev-fill { filter: brightness(1.12); }
  .rev-col:hover .rev-amt { transform: translateY(-2px); color: var(--primary); }
  .rev-lbl { font-size: 11.5px; font-weight: 700; color: var(--text-muted); }

  .donut-wrap { display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 14px; padding: 6px 0; }
  .donut-legend { width: 100%; display: grid; gap: 8px; }
  .dl-row { display: flex; align-items: center; justify-content: space-between; font-size: 12.5px; padding: 6px 10px; border-radius: 9px; background: var(--bg-canvas); border: 1px solid var(--border); transition: transform 0.16s ease, border-color 0.16s ease; }
  .dl-row:hover { transform: translateX(3px); border-color: var(--border-strong); }
  .dl-dot { display: inline-block; width: 9px; height: 9px; border-radius: 3px; margin-right: 7px; }

  .prog-row { margin-bottom: 14px; }
  .prog-row:last-child { margin-bottom: 0; }
  .prog-meta { display: flex; justify-content: space-between; align-items: center; font-size: 12.5px; margin-bottom: 6px; gap: 8px; }
  .prog-track { height: 8px; background: var(--bg-subtle); border-radius: 999px; overflow: hidden; }
  .prog-fill { height: 100%; border-radius: 999px; transform-origin: left; animation: barSlide 0.65s cubic-bezier(0.22, 1, 0.36, 1) 0.25s both; }

  .task-row {
    display: flex; justify-content: space-between; align-items: center; gap: 10px;
    padding: 10px 12px; border-radius: 11px; background: var(--bg-canvas);
    border: 1px solid var(--border); margin-bottom: 8px;
    transition: transform 0.16s ease, border-color 0.16s ease, background 0.16s ease;
  }
  .task-row:hover { transform: translateX(3px); border-color: var(--primary-border); background: var(--bg-surface); }
  .task-row:last-child { margin-bottom: 0; }
  .dash-tl { display: flex; flex-direction: column; }
  .dash-tl-item { display: flex; gap: 11px; padding-bottom: 14px; position: relative; }
  .dash-tl-item:not(:last-child)::before { content: ''; position: absolute; left: 4.5px; top: 16px; bottom: 0; width: 1.5px; background: var(--border); }
  .dash-tl-item:last-child { padding-bottom: 0; }
  .dash-tl-dot { width: 10px; height: 10px; border-radius: 50%; background: var(--accent); box-shadow: 0 0 0 3px var(--primary-soft); margin-top: 5px; flex-shrink: 0; z-index: 1; }
  .bento-bottom { display: grid; grid-template-columns: 1.15fr 1fr 1fr; gap: 16px; }

  @media (max-width: 1200px) {
    .kpi-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    .bento-charts, .bento-bottom { grid-template-columns: 1fr; }
  }
  @media (max-width: 680px) {
    .dash-hero { padding: 18px 16px; border-radius: 16px; gap: 16px; }
    .hero-title { font-size: 20px; }
    .kpi-grid { grid-template-columns: 1fr; }
    .hero-right { width: 100%; align-items: stretch; }
    .hero-metrics { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); width: 100%; }
    .hero-metric { min-width: 0; }
    .bento-body { padding: 15px 16px; }
    .rev-bars { gap: 8px; }
  }
  @media (prefers-reduced-motion: reduce) {
    .dash-hero, .kpi-card, .bento-card, .rev-fill, .prog-fill, .hero-pulse {
      animation: none !important; transition: none !important;
    }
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
  @endphp

  <!-- 1. Bento Hero -->
  <div class="dash-hero">
    <div>
      <div class="hero-eyebrow">
        <span class="hero-pulse"></span>
        <span>{{ date('l, M j') }} &middot; <span id="liveDashClock">{{ date('h:i A') }}</span> &middot; {{ role_label($user['role']) }}</span>
      </div>
      <h2 class="hero-title"><span id="liveDashGreeting">Good day</span>, {{ explode(' ', $user['name'])[0] }}</h2>
      <p class="hero-sub">Your personal overview of assigned leads, active deals, follow-ups, and sales progress.</p>
    </div>
    <div class="hero-right">
      <div class="hero-metrics">
        <div class="hero-metric">
          <div class="hero-metric-lbl">Win Rate</div>
          <div class="hero-metric-val" style="color:var(--success);">{{ $wl['win_rate'] }}%</div>
        </div>
        <div class="hero-metric">
          <div class="hero-metric-lbl">Open Deals</div>
          <div class="hero-metric-val">{{ $kpis['open_deals'] }}</div>
        </div>
        <div class="hero-metric">
          <div class="hero-metric-lbl">Won Total</div>
          <div class="hero-metric-val">{{ format_money($kpis['won_value']) }}</div>
        </div>
      </div>
      <div class="hero-actions">
        <a href="{{ route_url('leads') }}" class="hero-btn">Leads</a>
        <a href="{{ route_url('deals') }}" class="hero-btn primary">Pipeline</a>
        <a href="{{ route_url('calendar') }}" class="hero-btn">Calendar</a>
        <a href="{{ route_url('chat') }}" class="hero-btn">Team Chat</a>
        <a href="{{ route_url('tasks') }}" class="hero-btn">Tasks</a>
      </div>
    </div>
  </div>

  <!-- 2. Tactile KPI Cards with Inline SVG Sparklines -->
  <div class="kpi-grid">
    <div class="kpi-card" style="--kpi-accent:var(--primary);">
      <div class="kpi-top">
        <span class="kpi-label">Active Leads</span>
        <span class="kpi-icon" style="background:var(--primary-soft);color:var(--primary);">
          <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
        </span>
      </div>
      <div class="kpi-bottom">
        <div>
          <div class="kpi-value">{{ $kpis['active_leads'] }}</div>
          <div class="kpi-sub">In intake &amp; qualification</div>
        </div>
        <svg class="kpi-spark" viewBox="0 0 82 34" fill="none">
          <path d="M2 26 L18 20 L34 23 L50 13 L66 16 L80 6" stroke="var(--primary)" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/>
          <circle cx="80" cy="6" r="3" fill="var(--accent)"/>
        </svg>
      </div>
    </div>

    <div class="kpi-card" style="--kpi-accent:#0284c7;">
      <div class="kpi-top">
        <span class="kpi-label">Open Pipeline</span>
        <span class="kpi-icon" style="background:var(--info-soft);color:var(--info);">
          <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="5" height="18" rx="1.5"/><rect x="10" y="3" width="5" height="12" rx="1.5"/><rect x="17" y="3" width="4" height="16" rx="1.5"/></svg>
        </span>
      </div>
      <div class="kpi-bottom">
        <div>
          <div class="kpi-value">{{ format_money($kpis['pipeline_value']) }}</div>
          <div class="kpi-sub">{{ $kpis['open_deals'] }} active deals</div>
        </div>
        <svg class="kpi-spark" viewBox="0 0 82 34" fill="none">
          <path d="M2 24 L18 22 L34 15 L50 18 L66 9 L80 11" stroke="#0284c7" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/>
          <circle cx="80" cy="11" r="3" fill="#0ea5e9"/>
        </svg>
      </div>
    </div>

    <div class="kpi-card" style="--kpi-accent:#10b981;">
      <div class="kpi-top">
        <span class="kpi-label">Closed Won</span>
        <span class="kpi-icon" style="background:var(--success-soft);color:var(--success);">
          <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
        </span>
      </div>
      <div class="kpi-bottom">
        <div>
          <div class="kpi-value" style="color:var(--success);">{{ format_money($kpis['won_value']) }}</div>
          <div class="kpi-sub">{{ $kpis['won_deals'] }} won deals</div>
        </div>
        <svg class="kpi-spark" viewBox="0 0 82 34" fill="none">
          <path d="M2 28 L18 25 L34 19 L50 16 L66 10 L80 4" stroke="#10b981" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/>
          <circle cx="80" cy="4" r="3" fill="#34d399"/>
        </svg>
      </div>
    </div>

    <div class="kpi-card" style="--kpi-accent:{{ $kpis['overdue_tasks'] > 0 ? '#dc2626' : '#d97706' }};">
      <div class="kpi-top">
        <span class="kpi-label">Overdue Tasks</span>
        <span class="kpi-icon" style="background:{{ $kpis['overdue_tasks'] > 0 ? 'var(--danger-soft)' : 'var(--warning-soft)' }};color:{{ $kpis['overdue_tasks'] > 0 ? 'var(--danger)' : 'var(--warning)' }};">
          <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
        </span>
      </div>
      <div class="kpi-bottom">
        <div>
          <div class="kpi-value" style="color:{{ $kpis['overdue_tasks'] > 0 ? 'var(--danger)' : 'var(--text-primary)' }};">{{ $kpis['overdue_tasks'] }}</div>
          <div class="kpi-sub">{{ $kpis['total_contacts'] }} total contacts</div>
        </div>
        <svg class="kpi-spark" viewBox="0 0 82 34" fill="none">
          <path d="M2 12 L18 18 L34 14 L50 22 L66 18 L80 26" stroke="{{ $kpis['overdue_tasks'] > 0 ? '#dc2626' : '#d97706' }}" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/>
          <circle cx="80" cy="26" r="3" fill="{{ $kpis['overdue_tasks'] > 0 ? '#f87171' : '#fbbf24' }}"/>
        </svg>
      </div>
    </div>
  </div>

  <!-- 3. Asymmetric Bento Charts Row -->
  <div class="bento-charts">
    <div class="bento-card">
      <div class="bento-head">
        <h3 class="bento-title">6-Month Won Revenue Trend</h3>
        <a href="{{ route_url('reports') }}" class="btn btn-outline btn-sm" style="border-radius:999px;">Full Analytics</a>
      </div>
      <div class="bento-body">
        <div class="rev-bars">
          @foreach ($trend as $pt)
            @php $pct = $pt['revenue'] > 0 ? max(10, round(($pt['revenue'] / $maxRev) * 100)) : 3; @endphp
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
        <h3 class="bento-title">Deal Outcomes</h3>
        <span class="badge badge-success">{{ $wl['win_rate'] }}% Win</span>
      </div>
      <div class="bento-body">
        <div class="donut-wrap">
          <svg width="128" height="128" viewBox="0 0 128 128" aria-label="Deal Outcomes">
            <circle cx="64" cy="64" r="46" fill="none" stroke="var(--bg-subtle)" stroke-width="15"/>
            <circle cx="64" cy="64" r="46" fill="none" stroke="#10b981" stroke-width="15" stroke-dasharray="{{ $wonLen }} {{ $circ }}" stroke-dashoffset="0" transform="rotate(-90 64 64)"/>
            <circle cx="64" cy="64" r="46" fill="none" stroke="#0284c7" stroke-width="15" stroke-dasharray="{{ $openLen }} {{ $circ }}" stroke-dashoffset="{{ -$wonLen }}" transform="rotate(-90 64 64)"/>
            <circle cx="64" cy="64" r="46" fill="none" stroke="#e11d48" stroke-width="15" stroke-dasharray="{{ $lostLen }} {{ $circ }}" stroke-dashoffset="{{ -($wonLen + $openLen) }}" transform="rotate(-90 64 64)"/>
            <text x="64" y="61" text-anchor="middle" fill="var(--text-primary)" font-size="18" font-weight="800">{{ $wl['win_rate'] }}%</text>
            <text x="64" y="76" text-anchor="middle" fill="var(--text-muted)" font-size="10" font-weight="700">WIN RATE</text>
          </svg>
          <div class="donut-legend">
            <div class="dl-row"><span><span class="dl-dot" style="background:#10b981;"></span>Won ({{ $wl['won']['cnt'] }})</span><strong>{{ format_money($wl['won']['val']) }}</strong></div>
            <div class="dl-row"><span><span class="dl-dot" style="background:#0284c7;"></span>Open ({{ $wl['open']['cnt'] }})</span><strong>{{ format_money($wl['open']['val']) }}</strong></div>
            <div class="dl-row"><span><span class="dl-dot" style="background:#e11d48;"></span>Lost ({{ $wl['lost']['cnt'] }})</span><strong>{{ format_money($wl['lost']['val']) }}</strong></div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- 4. Sales Targets & Pipeline Funnel -->
  <div class="grid grid-2" style="margin-bottom:18px;">
    <div class="bento-card">
      <div class="bento-head">
        <h3 class="bento-title">My Sales Target ({{ date('M Y') }})</h3>
        <a href="{{ route_url('reports') }}" class="btn btn-outline btn-sm" style="border-radius:999px;">Quotas</a>
      </div>
      <div class="bento-body">
        @if (empty($salesTargets))
          <p style="color:var(--text-muted);margin:0;">No sales target configured for this month.</p>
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
                <strong style="font-variant-numeric:tabular-nums;font-size:12px;">{{ format_money($st['achieved_amount']) }} / {{ format_money($st['target_amount']) }}</strong>
              </div>
              <div class="prog-track"><div class="prog-fill" style="width:{{ $qPct }}%;background:linear-gradient(90deg,var(--primary),var(--accent));"></div></div>
            </div>
          @endforeach
        @endif
      </div>
    </div>

    <div class="bento-card">
      <div class="bento-head">
        <h3 class="bento-title">Sales Pipeline Funnel</h3>
        <a href="{{ route_url('deals') }}" class="btn btn-outline btn-sm" style="border-radius:999px;">Kanban</a>
      </div>
      <div class="bento-body">
        @php $maxStage = max(1, array_sum(array_column($pipelineBreakdown, 'stage_value'))); @endphp
        @foreach ($pipelineBreakdown as $stage)
          @php $sPct = min(100, round(((float)$stage['stage_value'] / $maxStage) * 100)); @endphp
          <div class="prog-row">
            <div class="prog-meta">
              <span>
                <span style="display:inline-block;width:9px;height:9px;border-radius:50%;background:{{ $stage['color'] }};margin-right:6px;"></span>
                <strong>{{ $stage['name'] }}</strong>
                <span style="color:var(--text-muted);font-size:11.5px;">&middot; {{ $stage['deal_count'] }}</span>
              </span>
              <strong style="font-variant-numeric:tabular-nums;">{{ format_money($stage['stage_value']) }}</strong>
            </div>
            <div class="prog-track"><div class="prog-fill" style="width:{{ $sPct }}%;background:{{ $stage['color'] }};"></div></div>
          </div>
        @endforeach
      </div>
    </div>
  </div>

  <!-- 5. Action Bento Row -->
  <div class="bento-bottom">
    <div class="bento-card">
      <div class="bento-head">
        <h3 class="bento-title">Recent Leads</h3>
        <a href="{{ route_url('leads') }}" class="btn btn-outline btn-sm" style="border-radius:999px;">View All</a>
      </div>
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
                      <div style="font-size:11.5px;color:var(--text-muted);">{{ $lead['company_name'] ?: '—' }}</div>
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

    <div class="bento-card">
      <div class="bento-head">
        <h3 class="bento-title">Upcoming Follow-Ups</h3>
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
        <h3 class="bento-title">Activity Stream</h3>
        <a href="{{ route_url('activities') }}" class="btn btn-outline btn-sm" style="border-radius:999px;">Timeline</a>
      </div>
      <div class="bento-body">
        <div class="dash-tl">
          @foreach ($recentActivities as $act)
            <div class="dash-tl-item">
              <div class="dash-tl-dot"></div>
              <div style="min-width:0;flex:1;">
                <div style="font-weight:700;font-size:12.5px;color:var(--text-primary);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ $act['subject'] }}</div>
                <div style="font-size:11px;color:var(--text-muted);">
                  {{ $act['user_name'] ?? 'System' }} &middot; {{ time_ago($act['created_at']) }}
                </div>
              </div>
            </div>
          @endforeach
        </div>
      </div>
    </div>
  </div>
@endsection

@section('scripts')
<script>
  document.addEventListener('DOMContentLoaded', () => {
    // Dynamic time-of-day greeting & live clock
    const greetEl = document.getElementById('liveDashGreeting');
    const clockEl = document.getElementById('liveDashClock');
    const syncClock = () => {
      const now = new Date();
      const h = now.getHours();
      if (greetEl) {
        greetEl.textContent = h < 12 ? 'Good morning' : (h < 17 ? 'Good afternoon' : 'Good evening');
      }
      if (clockEl) {
        clockEl.textContent = now.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
      }
    };
    syncClock();
    setInterval(syncClock, 30000);

    // Smooth count-up animation for KPI & Hero numbers
    if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
      document.querySelectorAll('.kpi-value, .hero-metric-val').forEach((el) => {
        const raw = el.textContent.trim();
        const match = raw.match(/^([^0-9-]*)(-?[\d,]+(?:\.\d+)?)(.*)$/);
        if (!match) return;
        const prefix = match[1];
        const numStr = match[2].replace(/,/g, '');
        const suffix = match[3];
        const target = parseFloat(numStr);
        if (!Number.isFinite(target) || target === 0) return;

        const decimals = (numStr.split('.')[1] || '').length;
        const duration = 700;
        const start = performance.now();

        const step = (now) => {
          const p = Math.min(1, (now - start) / duration);
          const eased = 1 - Math.pow(1 - p, 3);
          const current = target * eased;
          const formatted = current.toLocaleString(undefined, {
            minimumFractionDigits: decimals,
            maximumFractionDigits: decimals,
          });
          el.textContent = prefix + formatted + suffix;
          if (p < 1) requestAnimationFrame(step);
          else el.textContent = raw;
        };
        requestAnimationFrame(step);
      });
    }
  });
</script>
@endsection
