@extends('layouts.app')

@section('heading', 'Company Management')

@section('actions')
  <a href="{{ route_url('companies/create') }}" class="btn btn-primary btn-sm">+ New Company</a>
@endsection

@section('styles')
<style>
  /* ---- Theme-Synced Company Management Summary & Card Grid ---- */
  .co-summary-strip {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 14px;
    margin-bottom: 16px;
  }
  .co-sum-box {
    background: var(--bg-surface);
    border: 1px solid var(--border);
    border-radius: 16px;
    padding: 15px 18px;
    box-shadow: var(--shadow-xs);
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    position: relative;
    overflow: hidden;
    transition: border-color 0.16s ease, transform 0.16s ease, box-shadow 0.16s ease;
  }
  .co-sum-box:hover {
    border-color: var(--cs-col, var(--border-strong));
    transform: translateY(-2px);
    box-shadow: var(--shadow-sm);
  }
  .co-sum-box::after {
    content: '';
    position: absolute;
    left: 16px; right: 16px; bottom: 0; height: 2.5px;
    border-radius: 999px 999px 0 0;
    background: var(--cs-col, var(--primary));
    opacity: 0.78;
  }
  .co-sum-ico {
    width: 38px; height: 38px; border-radius: 11px;
    display: grid; place-items: center; flex-shrink: 0;
    background: var(--cs-soft, var(--primary-soft));
    color: var(--cs-col, var(--primary));
  }
  .co-sum-lbl {
    font-size: 10.5px;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 0.06em;
    color: var(--text-muted);
  }
  .co-sum-val {
    font-size: 22px;
    font-weight: 800;
    color: var(--text-primary);
    margin-top: 3px;
    font-variant-numeric: tabular-nums;
    letter-spacing: -0.025em;
  }

  .co-toolbar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    flex-wrap: wrap;
    background: var(--bg-surface);
    border: 1px solid var(--border);
    border-radius: 15px;
    padding: 10px 14px;
    margin-bottom: 18px;
    box-shadow: var(--shadow-xs);
  }
  .co-search-form { display: flex; gap: 8px; flex-wrap: wrap; align-items: center; flex: 1 1 320px; }
  .co-search-wrap { position: relative; flex: 1 1 240px; max-width: 480px; }
  .co-search-wrap svg {
    position: absolute; left: 12px; top: 50%; transform: translateY(-50%);
    color: var(--text-muted); pointer-events: none;
  }
  .co-search-wrap .form-control {
    width: 100%; border-radius: 999px; padding: 8px 14px 8px 34px;
    background: var(--bg-canvas);
  }
  .co-toolbar-right { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; }
  .co-tier-tabs {
    display: inline-flex; gap: 3px; padding: 3px; border-radius: 999px;
    background: var(--bg-canvas); border: 1px solid var(--border);
  }
  .co-tier-tab {
    border: 0; background: transparent; padding: 5px 11px; border-radius: 999px;
    font-family: inherit; font-size: 11.5px; font-weight: 700; color: var(--text-muted);
    cursor: pointer; transition: all 0.14s ease;
  }
  .co-tier-tab:hover { color: var(--text-primary); }
  .co-tier-tab.active { background: var(--bg-surface); color: var(--text-primary); box-shadow: var(--shadow-xs); }

  .co-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 16px;
  }
  .co-card {
    background: var(--bg-surface);
    border: 1.5px solid var(--border);
    border-radius: 20px;
    overflow: hidden;
    box-shadow: var(--shadow-xs);
    display: flex;
    flex-direction: column;
    transition: transform 0.2s cubic-bezier(0.2, 0.8, 0.2, 1), box-shadow 0.2s ease, border-color 0.2s ease;
    position: relative;
  }
  .co-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 18px 34px rgba(15, 23, 42, 0.12);
    border-color: var(--card-c1, var(--primary));
  }
  html[data-theme="dark"] .co-card:hover {
    box-shadow: 0 18px 34px rgba(0, 0, 0, 0.45);
  }

  /* Unique Patterned Banner with Giant Watermark Monogram */
  .co-banner {
    height: 62px;
    position: relative;
    overflow: hidden;
    background:
      radial-gradient(circle at 86% 24%, rgba(255,255,255,0.22) 0%, transparent 42%),
      linear-gradient(125deg, var(--card-c1, var(--primary)) 0%, var(--card-c2, var(--accent)) 100%);
  }
  .co-banner::before {
    content: '';
    position: absolute;
    inset: 0;
    background-image: radial-gradient(rgba(255,255,255,0.16) 1px, transparent 1px);
    background-size: 14px 14px;
    pointer-events: none;
  }
  .co-watermark {
    position: absolute;
    right: 14px;
    bottom: -16px;
    font-size: 56px;
    font-weight: 900;
    line-height: 1;
    color: rgba(255, 255, 255, 0.16);
    letter-spacing: -0.05em;
    pointer-events: none;
    user-select: none;
  }
  .co-tier-pill {
    position: absolute;
    top: 11px;
    right: 12px;
    z-index: 2;
    padding: 3px 9px;
    border-radius: 999px;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 0.05em;
    text-transform: uppercase;
    background: rgba(15, 23, 42, 0.28);
    backdrop-filter: blur(6px);
    border: 1px solid rgba(255, 255, 255, 0.3);
    color: #ffffff;
  }

  .co-card-body {
    padding: 0 18px 16px;
    display: flex;
    flex-direction: column;
    gap: 13px;
    flex: 1;
  }
  .co-head {
    display: flex;
    align-items: flex-end;
    gap: 13px;
    margin-top: -26px;
    position: relative;
    z-index: 2;
  }
  .co-logo {
    width: 54px;
    height: 54px;
    border-radius: 16px;
    background: var(--bg-surface);
    color: var(--card-c1, var(--primary));
    border: 3px solid var(--bg-surface);
    box-shadow: 0 8px 18px rgba(15, 23, 42, 0.14);
    font-weight: 900;
    font-size: 17px;
    display: grid;
    place-items: center;
    flex-shrink: 0;
    position: relative;
  }
  .co-logo::before {
    content: '';
    position: absolute;
    inset: 0;
    border-radius: 13px;
    border: 1.5px solid var(--card-c1, var(--primary));
    opacity: 0.28;
  }

  .co-title-wrap { min-width: 0; flex: 1; padding-bottom: 1px; padding-top: 30px; }
  .co-name {
    display: block;
    font-size: 16px;
    font-weight: 800;
    color: var(--text-primary);
    letter-spacing: -0.025em;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
  }
  .co-name:hover { color: var(--card-c1, var(--primary)); opacity: 1; }
  .co-industry {
    display: inline-block;
    margin-top: 4px;
    padding: 2px 9px;
    border-radius: 999px;
    font-size: 10.5px;
    font-weight: 700;
    background: var(--bg-canvas);
    color: var(--text-secondary);
    border: 1px solid var(--border);
  }

  /* Pipeline Share Micro-Bar */
  .co-share-wrap { margin-top: 2px; }
  .co-share-meta {
    display: flex;
    justify-content: space-between;
    font-size: 11px;
    font-weight: 700;
    color: var(--text-muted);
    margin-bottom: 5px;
  }
  .co-share-track {
    height: 6px;
    border-radius: 999px;
    background: var(--bg-subtle);
    overflow: hidden;
  }
  .co-share-fill {
    height: 100%;
    border-radius: 999px;
    background: linear-gradient(90deg, var(--card-c1, var(--primary)), var(--card-c2, var(--accent)));
  }

  /* Ticket-Notch Footer Divider */
  .co-card-foot {
    padding: 12px 18px;
    border-top: 1.5px dashed var(--border-strong);
    background: var(--bg-canvas);
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    position: relative;
  }
  .co-card-foot::before,
  .co-card-foot::after {
    content: '';
    position: absolute;
    top: -8px;
    width: 14px;
    height: 14px;
    border-radius: 50%;
    background: var(--bg-canvas);
    border: 1.5px solid var(--border);
  }
  .co-card-foot::before { left: -8px; }
  .co-card-foot::after  { right: -8px; }

  .co-meta-list {
    display: grid;
    gap: 5px;
    font-size: 12.5px;
    color: var(--text-muted);
  }
  .co-meta-item {
    display: flex;
    align-items: center;
    gap: 7px;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
  }
  .co-meta-item svg { width: 13px; height: 13px; flex-shrink: 0; color: var(--accent, var(--primary)); }

  .co-kpis {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 8px;
  }
  .co-kpi {
    background: var(--bg-canvas);
    border: 1px solid var(--border);
    border-radius: 10px;
    padding: 8px 6px;
    text-align: center;
  }
  .co-kpi-num {
    font-size: 13.5px;
    font-weight: 800;
    color: var(--text-primary);
    font-variant-numeric: tabular-nums;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
  }
  .co-kpi-num.val { color: var(--primary); }
  .co-kpi-lbl {
    font-size: 10px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.04em;
    color: var(--text-muted);
    margin-top: 1px;
  }

  .co-card-foot {
    padding: 11px 18px;
    border-top: 1px dashed var(--border-strong);
    background: var(--bg-canvas);
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
  }
  .co-empty {
    background: var(--bg-surface);
    border: 1.5px dashed var(--border-strong);
    border-radius: 16px;
    padding: 44px 24px;
    text-align: center;
    color: var(--text-muted);
  }

  @media (max-width: 1180px) {
    .co-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    .co-summary-strip { grid-template-columns: repeat(2, minmax(0, 1fr)); }
  }
  @media (max-width: 680px) {
    .co-grid, .co-summary-strip { grid-template-columns: 1fr; }
  }
</style>
@endsection

@section('content')
  @php
    $totalCompanies = count($companies);
    $totalContacts  = array_sum(array_map(static fn($r) => (int)($r['contacts_count'] ?? 0), $companies));
    $totalDeals     = array_sum(array_map(static fn($r) => (int)($r['deals_count'] ?? 0), $companies));
    $totalPipeline  = array_sum(array_map(static fn($r) => (float)($r['total_deal_value'] ?? 0), $companies));
  @endphp

  <!-- Semantic Summary Boxes -->
  <div class="co-summary-strip">
    <div class="co-sum-box" style="--cs-col:var(--primary);--cs-soft:var(--primary-soft);">
      <div>
        <div class="co-sum-lbl">Total Companies</div>
        <div class="co-sum-val">{{ $totalCompanies }}</div>
      </div>
      <span class="co-sum-ico">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 21h18"/><path d="M5 21V7l8-4v18"/><path d="M19 21V11l-6-4"/><path d="M9 9v.01"/><path d="M9 12v.01"/><path d="M9 15v.01"/></svg>
      </span>
    </div>
    <div class="co-sum-box" style="--cs-col:#0284c7;--cs-soft:var(--info-soft);">
      <div>
        <div class="co-sum-lbl">Linked Contacts</div>
        <div class="co-sum-val">{{ $totalContacts }}</div>
      </div>
      <span class="co-sum-ico">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/></svg>
      </span>
    </div>
    <div class="co-sum-box" style="--cs-col:#7c3aed;--cs-soft:var(--purple-soft);">
      <div>
        <div class="co-sum-lbl">Total Deals</div>
        <div class="co-sum-val">{{ $totalDeals }}</div>
      </div>
      <span class="co-sum-ico">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="5" height="18" rx="1.5"/><rect x="10" y="3" width="5" height="12" rx="1.5"/><rect x="17" y="3" width="4" height="16" rx="1.5"/></svg>
      </span>
    </div>
    <div class="co-sum-box" style="--cs-col:#059669;--cs-soft:var(--success-soft);">
      <div>
        <div class="co-sum-lbl">Combined Pipeline</div>
        <div class="co-sum-val">{{ format_money($totalPipeline) }}</div>
      </div>
      <span class="co-sum-ico">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
      </span>
    </div>
  </div>

  <!-- Search & Tier Filter Toolbar -->
  <div class="co-toolbar">
    <form method="GET" action="{{ BASE_URL }}/index.php" class="co-search-form">
      <input type="hidden" name="r" value="companies">
      <div class="co-search-wrap">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
        <input type="text" name="search" class="form-control" value="{{ $search }}" placeholder="Search company, industry, city, or email...">
      </div>
      <button type="submit" class="btn btn-primary btn-sm" style="border-radius:999px;">Search</button>
      @if ($search !== '')
        <a href="{{ route_url('companies') }}" class="btn btn-outline btn-sm" style="border-radius:999px;">Reset</a>
      @endif
    </form>
    <div class="co-toolbar-right">
      <div class="co-tier-tabs" role="tablist" aria-label="Filter account tier">
        <button type="button" class="co-tier-tab active" data-tier="all">All</button>
        <button type="button" class="co-tier-tab" data-tier="key">Key Accounts</button>
        <button type="button" class="co-tier-tab" data-tier="active">Active</button>
      </div>
      <span class="badge badge-gray" id="coCountBadge">{{ $totalCompanies }} {{ $totalCompanies === 1 ? 'Organization' : 'Organizations' }}</span>
    </div>
  </div>

  <!-- Bento Box Company Cards -->
  @if (empty($companies))
    <div class="co-empty">
      <div style="font-size:16px;font-weight:800;color:var(--text-primary);margin-bottom:6px;">No companies found</div>
      <p style="margin:0 0 16px;font-size:13px;">Try a different search or add your first organization profile.</p>
      <a href="{{ route_url('companies/create') }}" class="btn btn-primary btn-sm">+ Create Company</a>
    </div>
  @else
    <div class="co-grid">
      @php
        $palettes = [
          ['#0f4c45', '#10b981'],
          ['#4f46e5', '#0ea5e9'],
          ['#7c3aed', '#ec4899'],
          ['#b45309', '#f59e0b'],
          ['#0284c7', '#14b8a6'],
          ['#be123c', '#f97316'],
        ];
      @endphp
      @foreach ($companies as $idx => $co)
        @php
          $pal = $palettes[$idx % count($palettes)];
          $words = preg_split('/\s+/', trim($co['name']));
          $initials = strtoupper(substr($words[0] ?? 'C', 0, 1) . substr($words[1] ?? ($words[0] ?? ''), 0, 1));
          $location = trim(($co['city'] ?? '') . ($co['country'] ? ', ' . $co['country'] : ''), ', ');
          $ownerName = $co['owner_name'] ?? 'Unassigned';
          $sharePct = $totalPipeline > 0 ? round(((float)$co['total_deal_value'] / $totalPipeline) * 100) : 0;
          $isKeyAccount = (float)$co['total_deal_value'] >= 50000;
        @endphp
        <article class="co-card" data-tier="{{ $isKeyAccount ? 'key' : 'active' }}" style="--card-c1:{{ $pal[0] }};--card-c2:{{ $pal[1] }};">
          <div class="co-banner">
            <span class="co-tier-pill">{{ $isKeyAccount ? 'Key Account' : 'Active' }}</span>
            <span class="co-watermark">{{ $initials }}</span>
          </div>
          <div class="co-card-body">
            <div class="co-head">
              <div class="co-logo">{{ $initials }}</div>
              <div class="co-title-wrap">
                <a href="{{ route_url('companies/show', ['id' => $co['id']]) }}" class="co-name" title="{{ $co['name'] }}">
                  {{ $co['name'] }}
                </a>
                <span class="co-industry">{{ $co['industry'] ?: 'General Business' }}</span>
              </div>
            </div>

            <div class="co-meta-list">
              <div class="co-meta-item">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                <span>{{ $location ?: 'Location not set' }}</span>
              </div>
              <div class="co-meta-item">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                <span>{{ $co['email'] ?: ($co['phone'] ?: 'No contact email') }}</span>
              </div>
            </div>

            <div class="co-kpis">
              <div class="co-kpi">
                <div class="co-kpi-num">{{ $co['contacts_count'] }}</div>
                <div class="co-kpi-lbl">Contacts</div>
              </div>
              <div class="co-kpi">
                <div class="co-kpi-num">{{ $co['deals_count'] }}</div>
                <div class="co-kpi-lbl">Deals</div>
              </div>
              <div class="co-kpi">
                <div class="co-kpi-num val" style="color:var(--card-c1);" title="{{ format_money($co['total_deal_value']) }}">{{ format_money($co['total_deal_value']) }}</div>
                <div class="co-kpi-lbl">Pipeline</div>
              </div>
            </div>

            <div class="co-share-wrap">
              <div class="co-share-meta">
                <span>Pipeline Share</span>
                <span>{{ $sharePct }}%</span>
              </div>
              <div class="co-share-track">
                <div class="co-share-fill" style="width:{{ max(4, min(100, $sharePct)) }}%;"></div>
              </div>
            </div>
          </div>

          <div class="co-card-foot">
            <span class="owner-pill" style="font-size:12px;color:var(--text-secondary);">
              <span class="mini-avatar" style="width:22px;height:22px;font-size:9.5px;background:linear-gradient(135deg,var(--card-c1),var(--card-c2));">{{ strtoupper(substr($ownerName, 0, 2)) }}</span>
              <span>{{ $ownerName }}</span>
            </span>
            <div style="display:flex;gap:6px;">
              <a href="{{ route_url('companies/edit', ['id' => $co['id']]) }}" class="btn btn-outline btn-sm" style="border-radius:999px;padding:4px 10px;">Edit</a>
              <a href="{{ route_url('companies/show', ['id' => $co['id']]) }}" class="btn btn-primary btn-sm" style="border-radius:999px;padding:4px 12px;background:linear-gradient(135deg,var(--card-c1),var(--card-c2));border:none;color:#fff;">View</a>
            </div>
          </div>
        </article>
      @endforeach
    </div>
  @endif
@endsection

@section('scripts')
<script>
  (function () {
    var tabs = document.querySelectorAll('.co-tier-tab');
    var cards = document.querySelectorAll('.co-grid .co-card');
    var badge = document.getElementById('coCountBadge');
    tabs.forEach(function (tab) {
      tab.addEventListener('click', function () {
        var tier = tab.getAttribute('data-tier') || 'all';
        tabs.forEach(function (t) { t.classList.toggle('active', t === tab); });
        var shown = 0;
        cards.forEach(function (card) {
          var match = (tier === 'all' || card.getAttribute('data-tier') === tier);
          card.style.display = match ? '' : 'none';
          if (match) shown++;
        });
        if (badge) {
          badge.textContent = shown + ' ' + (shown === 1 ? 'Organization' : 'Organizations');
        }
      });
    });
  })();
</script>
@endsection
