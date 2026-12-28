@extends('layouts.app')

@section('heading', 'Reports & Analytics')

@section('actions')
  <form method="GET" action="{{ BASE_URL }}/index.php" style="display:inline-flex;align-items:center;gap:6px;margin:0;">
    <input type="hidden" name="r" value="reports">
    <input type="month" name="month" class="form-control" style="padding:5px 10px;width:auto;font-size:12px;" value="{{ $selectedMonth }}" onchange="this.form.submit()">
  </form>
  <a href="{{ route_url('reports/export') }}" class="btn btn-outline btn-sm">Export CSV</a>
@endsection

@section('styles')
<style>
  .chart-wrap { width: 100%; overflow-x: auto; }
  .bar-chart { display: flex; align-items: flex-end; justify-content: space-between; gap: 12px; height: 210px; padding: 18px 8px 8px; }
  .bar-col { flex: 1; display: flex; flex-direction: column; align-items: center; gap: 6px; min-width: 44px; height: 100%; justify-content: flex-end; }
  .bar-val { font-size: 11px; font-weight: 700; color: var(--text-secondary); font-variant-numeric: tabular-nums; white-space: nowrap; }
  .bar-track { width: 100%; max-width: 44px; height: 140px; background: var(--bg-subtle); border-radius: 9px; display: flex; align-items: flex-end; overflow: hidden; }
  .bar-fill { width: 100%; background: linear-gradient(180deg, var(--accent, #10b981), var(--primary, #0f4c45)); border-radius: 9px 9px 4px 4px; transition: height 0.35s ease; }
  .bar-lbl { font-size: 11.5px; font-weight: 600; color: var(--text-muted); }

  .donut-layout { display: flex; align-items: center; justify-content: center; gap: 28px; flex-wrap: wrap; padding: 10px 0; }
  .donut-legend { display: grid; gap: 10px; min-width: 170px; }
  .legend-row { display: flex; align-items: center; justify-content: space-between; gap: 14px; font-size: 13px; }
  .legend-dot { width: 10px; height: 10px; border-radius: 3px; display: inline-block; margin-right: 7px; }

  .quota-track { height: 9px; background: var(--bg-subtle); border-radius: 999px; overflow: hidden; margin-top: 6px; }
  .quota-fill { height: 100%; border-radius: 999px; background: linear-gradient(90deg, var(--primary), var(--accent)); transition: width 0.35s ease; }
</style>
@endsection

@section('content')
  @php
    $maxRev = max(1, max(array_column($revenueTrend, 'revenue')));
    $totalDeals = max(1, (int)$winLoss['total_cnt']);
    $circ = 2 * M_PI * 52;
    $wonLen  = ($winLoss['won']['cnt'] / $totalDeals) * $circ;
    $openLen = ($winLoss['open']['cnt'] / $totalDeals) * $circ;
    $lostLen = ($winLoss['lost']['cnt'] / $totalDeals) * $circ;
  @endphp

  <!-- Top Row: Charts -->
  <div class="grid grid-2">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">6-Month Won Revenue Trend</h3>
        <span class="badge badge-success">Live Won Deals</span>
      </div>
      <div class="card-body">
        <div class="bar-chart">
          @foreach ($revenueTrend as $pt)
            @php $pct = $pt['revenue'] > 0 ? max(8, round(($pt['revenue'] / $maxRev) * 100)) : 2; @endphp
            <div class="bar-col" title="{{ $pt['label'] }}: {{ format_money($pt['revenue']) }} ({{ $pt['deal_count'] }} deals)">
              <div class="bar-val">{{ $pt['revenue'] > 0 ? '$' . number_format($pt['revenue'] / 1000, 1) . 'k' : '$0' }}</div>
              <div class="bar-track">
                <div class="bar-fill" style="height:{{ $pct }}%;"></div>
              </div>
              <div class="bar-lbl">{{ $pt['label'] }}</div>
            </div>
          @endforeach
        </div>
      </div>
    </div>

    <div class="card">
      <div class="card-header">
        <h3 class="card-title">Deal Outcome &amp; Win Rate</h3>
        <span class="badge badge-primary">{{ $winLoss['win_rate'] }}% Win Rate</span>
      </div>
      <div class="card-body">
        <div class="donut-layout">
          <svg width="144" height="144" viewBox="0 0 144 144" aria-label="Win Loss Donut Chart">
            <circle cx="72" cy="72" r="52" fill="none" stroke="var(--bg-subtle)" stroke-width="18"/>
            <circle cx="72" cy="72" r="52" fill="none" stroke="#10b981" stroke-width="18"
              stroke-dasharray="{{ $wonLen }} {{ $circ }}" stroke-dashoffset="0" transform="rotate(-90 72 72)"/>
            <circle cx="72" cy="72" r="52" fill="none" stroke="#0284c7" stroke-width="18"
              stroke-dasharray="{{ $openLen }} {{ $circ }}" stroke-dashoffset="{{ -$wonLen }}" transform="rotate(-90 72 72)"/>
            <circle cx="72" cy="72" r="52" fill="none" stroke="#e11d48" stroke-width="18"
              stroke-dasharray="{{ $lostLen }} {{ $circ }}" stroke-dashoffset="{{ -($wonLen + $openLen) }}" transform="rotate(-90 72 72)"/>
            <text x="72" y="68" text-anchor="middle" fill="var(--text-primary)" font-size="20" font-weight="800">{{ $winLoss['win_rate'] }}%</text>
            <text x="72" y="86" text-anchor="middle" fill="var(--text-muted)" font-size="11" font-weight="600">Win Rate</text>
          </svg>
          <div class="donut-legend">
            <div class="legend-row">
              <span><span class="legend-dot" style="background:#10b981;"></span>Won ({{ $winLoss['won']['cnt'] }})</span>
              <strong>{{ format_money($winLoss['won']['val']) }}</strong>
            </div>
            <div class="legend-row">
              <span><span class="legend-dot" style="background:#0284c7;"></span>Open ({{ $winLoss['open']['cnt'] }})</span>
              <strong>{{ format_money($winLoss['open']['val']) }}</strong>
            </div>
            <div class="legend-row">
              <span><span class="legend-dot" style="background:#e11d48;"></span>Lost ({{ $winLoss['lost']['cnt'] }})</span>
              <strong>{{ format_money($winLoss['lost']['val']) }}</strong>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Middle Row: Monthly Sales Targets / Quotas -->
  <div class="card">
    <div class="card-header">
      <h3 class="card-title">Monthly Sales Targets &amp; Quotas ({{ $selectedMonth }})</h3>
      <span class="badge badge-info">{{ RBAC::isManagerOrAdmin($user) ? 'Editable by Manager/Admin' : 'Personal Target' }}</span>
    </div>
    <div class="table-wrap">
      <table class="crm-table">
        <thead>
          <tr><th>Team Member</th><th>Achieved (Won)</th><th>Monthly Target</th><th>Attainment</th>@if (RBAC::isManagerOrAdmin($user))<th>Set Target</th>@endif</tr>
        </thead>
        <tbody>
          @foreach ($salesTargets as $st)
            @php $barPct = min(100, (float)$st['attainment_pct']); @endphp
            <tr>
              <td>
                <strong>{{ $st['name'] }}</strong>
                <div style="font-size:11.5px;color:var(--text-muted);">{{ role_label($st['role']) }}</div>
              </td>
              <td><strong style="color:var(--success);">{{ format_money($st['achieved_amount']) }}</strong></td>
              <td>{{ format_money($st['target_amount']) }}</td>
              <td style="min-width:170px;">
                <div style="display:flex;justify-content:space-between;font-size:12px;font-weight:700;">
                  <span>{{ $st['attainment_pct'] }}%</span>
                  <span style="color:var(--text-muted);">{{ $barPct >= 100 ? 'Goal Hit' : 'In Progress' }}</span>
                </div>
                <div class="quota-track"><div class="quota-fill" style="width:{{ $barPct }}%;"></div></div>
              </td>
              @if (RBAC::isManagerOrAdmin($user))
                <td>
                  <form method="POST" action="{{ route_url('reports/targets/save') }}" style="display:flex;gap:6px;align-items:center;margin:0;">
                    @csrf
                    <input type="hidden" name="user_id" value="{{ $st['user_id'] }}">
                    <input type="hidden" name="target_month" value="{{ $selectedMonth }}">
                    <input type="number" step="0.01" min="0" name="target_amount" class="form-control" style="width:120px;padding:5px 8px;font-size:12px;" value="{{ $st['target_amount'] }}">
                    <button type="submit" class="btn btn-primary btn-sm">Save</button>
                  </form>
                </td>
              @endif
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>

  <!-- Funnel & Lead Sources -->
  <div class="grid grid-2">
    <div class="card">
      <div class="card-header"><h3 class="card-title">Pipeline Stage Funnel &amp; Weighted Forecast</h3></div>
      <div class="table-wrap">
        <table class="crm-table">
          <thead><tr><th>Stage</th><th>Deals</th><th>Total Value</th><th>Weighted</th></tr></thead>
          <tbody>
            @foreach ($pipelineFunnel as $row)
              <tr>
                <td>
                  <span style="display:inline-block;width:10px;height:10px;border-radius:50%;background:{{ $row['color'] }};margin-right:6px;"></span>
                  <strong>{{ $row['name'] }}</strong> ({{ $row['probability'] }}%)
                </td>
                <td>{{ $row['deal_count'] }}</td>
                <td>{{ format_money($row['total_value']) }}</td>
                <td><strong>{{ format_money($row['weighted_value']) }}</strong></td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>

    <div class="card">
      <div class="card-header"><h3 class="card-title">Lead Conversion by Source</h3></div>
      <div class="table-wrap">
        <table class="crm-table">
          <thead><tr><th>Source</th><th>Total</th><th>Converted</th><th>Conv. %</th><th>Est. Value</th></tr></thead>
          <tbody>
            @foreach ($leadsBySource as $src)
              @php $convRate = (int)$src['total_leads'] > 0 ? round(((int)$src['converted_leads'] / (int)$src['total_leads']) * 100, 1) : 0; @endphp
              <tr>
                <td><strong>{{ $src['source_name'] }}</strong></td>
                <td>{{ $src['total_leads'] }}</td>
                <td><span class="badge badge-success">{{ $src['converted_leads'] }}</span></td>
                <td><strong>{{ $convRate }}%</strong></td>
                <td>{{ format_money($src['est_value']) }}</td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <!-- Team Performance Leaderboard -->
  <div class="card">
    <div class="card-header"><h3 class="card-title">Team Performance Leaderboard</h3></div>
    <div class="table-wrap">
      <table class="crm-table">
        <thead>
          <tr><th>Team Member</th><th>Role</th><th>Leads</th><th>Won Deals</th><th>Won Revenue</th><th>Completed Tasks</th><th>Activities</th></tr>
        </thead>
        <tbody>
          @foreach ($teamPerformance as $tp)
            <tr>
              <td>
                <span class="owner-pill">
                  <span class="mini-avatar" style="width:28px;height:28px;font-size:11px;">{{ strtoupper(substr($tp['name'], 0, 2)) }}</span>
                  <div><strong>{{ $tp['name'] }}</strong><div style="font-size:12px;color:var(--text-muted);">{{ $tp['job_title'] ?: '' }}</div></div>
                </span>
              </td>
              <td><span class="badge badge-primary">{{ role_label($tp['role']) }}</span></td>
              <td>{{ $tp['leads_count'] }}</td>
              <td>{{ $tp['won_deals'] }}</td>
              <td><strong style="color:var(--success);">{{ format_money($tp['won_revenue']) }}</strong></td>
              <td>{{ $tp['completed_tasks'] }}</td>
              <td>{{ $tp['activities_logged'] }}</td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>
@endsection
