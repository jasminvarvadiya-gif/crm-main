@extends('layouts.app')

@section('heading', 'Deals & Sales Pipeline')

@section('actions')
  <a href="{{ route_url('deals/create') }}" class="btn btn-primary btn-sm">+ New Deal</a>
@endsection

@section('styles')
<style>
  /* =====================================================================
     Deals & Sales Pipeline — Executive Kanban Board
     Warm-White Light & Dark Native · Semantic Priority · Drag & Drop
     ===================================================================== */
  .dl-wrap {
    display: grid;
    gap: 14px;
    color: var(--text-primary);
  }

  /* ---- 1. Pipeline Summary Strip ---- */
  .dl-stats {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 12px;
  }
  .dl-stat {
    background: var(--bg-surface);
    border: 1px solid var(--border);
    border-radius: 14px;
    padding: 13px 16px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    box-shadow: var(--shadow-xs);
  }
  .dl-stat-lbl {
    font-size: 10.5px;
    font-weight: 800;
    letter-spacing: 0.06em;
    text-transform: uppercase;
    color: var(--text-muted);
  }
  .dl-stat-val {
    font-size: 20px;
    font-weight: 800;
    letter-spacing: -0.025em;
    font-variant-numeric: tabular-nums;
    color: var(--text-primary);
    margin-top: 2px;
  }
  .dl-stat-ico {
    width: 34px;
    height: 34px;
    border-radius: 10px;
    display: grid;
    place-items: center;
    background: var(--ds-soft, var(--bg-subtle));
    color: var(--ds-col, var(--text-secondary));
    flex-shrink: 0;
  }

  /* ---- 2. Modern Toolbar Filter Bar ---- */
  .dl-toolbar {
    background: var(--bg-surface);
    border: 1px solid var(--border);
    border-radius: 14px;
    padding: 10px 14px;
    display: flex;
    align-items: center;
    gap: 10px;
    flex-wrap: wrap;
    box-shadow: var(--shadow-xs);
  }
  .dl-search {
    position: relative;
    flex: 1 1 260px;
    min-width: 220px;
  }
  .dl-search svg {
    position: absolute;
    left: 12px;
    top: 50%;
    transform: translateY(-50%);
    color: var(--text-muted);
    pointer-events: none;
  }
  .dl-search input {
    width: 100%;
    padding: 8px 14px 8px 34px;
    border-radius: 999px;
    border: 1px solid var(--border-strong);
    background: var(--bg-canvas);
    color: var(--text-primary);
    font-family: inherit;
    font-size: 13px;
  }
  .dl-search input:focus {
    outline: none;
    border-color: var(--primary);
    box-shadow: 0 0 0 3px var(--primary-soft);
    background: var(--bg-surface);
  }
  .dl-toolbar select {
    width: auto;
    min-width: 148px;
    padding: 7.5px 12px;
    border-radius: 999px;
    font-size: 12.5px;
    background: var(--bg-canvas);
  }
  .dl-toolbar .btn {
    border-radius: 999px;
    padding: 7.5px 15px;
  }

  /* ---- 3. Kanban Board & Columns ---- */
  .kanban-board {
    display: flex;
    gap: 13px;
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
    padding: 2px 2px 14px;
    align-items: stretch;
  }
  .kanban-col {
    flex: 1 0 258px;
    max-width: 320px;
    background: var(--bg-surface);
    border: 1px solid var(--border);
    border-radius: 16px;
    padding: 12px;
    display: flex;
    flex-direction: column;
    box-shadow: var(--shadow-xs);
    transition: background 0.16s ease, border-color 0.16s ease, box-shadow 0.16s ease;
  }
  @media (max-width: 560px) {
    .kanban-col { flex: 0 0 264px; }
  }
  .kanban-col-head {
    padding: 2px 2px 10px;
    margin-bottom: 10px;
  }
  .kanban-col-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
  }
  .kanban-stage-title {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    font-weight: 800;
    font-size: 13px;
    color: var(--text-primary);
    min-width: 0;
  }
  .stage-dot {
    width: 9px;
    height: 9px;
    border-radius: 50%;
    background: var(--stage-color, var(--primary));
    box-shadow: 0 0 0 3px color-mix(in srgb, var(--stage-color, var(--primary)) 22%, transparent);
    flex-shrink: 0;
  }
  .kanban-count {
    background: var(--bg-canvas);
    border: 1px solid var(--border);
    border-radius: 999px;
    padding: 1px 7.5px;
    font-size: 11px;
    font-weight: 700;
    color: var(--text-secondary);
    font-variant-numeric: tabular-nums;
  }
  .kanban-total {
    font-size: 12px;
    font-weight: 800;
    color: var(--text-primary);
    font-variant-numeric: tabular-nums;
    white-space: nowrap;
  }
  .kanban-share-track {
    height: 4px;
    border-radius: 999px;
    background: var(--bg-subtle);
    margin-top: 9px;
    overflow: hidden;
  }
  .kanban-share-fill {
    height: 100%;
    border-radius: 999px;
    background: var(--stage-color, var(--primary));
  }

  /* ---- 4. Cards & Drop Zone ---- */
  .kanban-cards {
    min-height: 112px;
    display: flex;
    flex-direction: column;
    gap: 9px;
    flex: 1;
  }
  .kanban-empty {
    border: 1.5px dashed var(--border);
    border-radius: 12px;
    padding: 20px 12px;
    text-align: center;
    font-size: 11.5px;
    font-weight: 600;
    color: var(--text-faint);
  }
  .kanban-card {
    background: var(--bg-canvas);
    border-radius: 13px;
    padding: 13px 14px 12px;
    border: 1px solid var(--border);
    border-left: 3px solid var(--prio-color, var(--border-strong));
    box-shadow: var(--shadow-xs);
    cursor: grab;
    transition: transform 0.15s ease, box-shadow 0.15s ease, border-color 0.15s ease, background 0.15s ease;
  }
  .kanban-card.prio-urgent { --prio-color: #e11d48; }
  .kanban-card.prio-high   { --prio-color: #d97706; }
  .kanban-card.prio-medium { --prio-color: #0284c7; }
  .kanban-card.prio-low    { --prio-color: #64748b; }
  .kanban-card:hover {
    background: var(--bg-surface);
    transform: translateY(-2px);
    box-shadow: var(--shadow-sm);
    border-color: var(--border-strong);
    border-left-color: var(--prio-color, var(--primary));
  }
  .kanban-card:active { cursor: grabbing; }
  .kanban-card.is-dragging {
    opacity: 0.4;
    transform: scale(0.98);
  }
  .kanban-col.drag-over {
    background: var(--primary-soft);
    border: 1.5px dashed var(--primary);
    box-shadow: 0 0 0 3px var(--accent-glow, rgba(16, 185, 129, 0.16));
  }

  .kc-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
    margin-bottom: 6px;
  }
  .kc-company {
    font-size: 11px;
    font-weight: 700;
    color: var(--text-muted);
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
  }
  .kc-title {
    display: block;
    font-weight: 700;
    font-size: 13.5px;
    line-height: 1.35;
    color: var(--text-primary) !important;
    text-decoration: none;
    margin-bottom: 11px;
    word-break: break-word;
  }
  .kc-title:hover {
    color: var(--primary) !important;
  }
  .kc-value-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
  }
  .kc-amount {
    font-size: 15.5px;
    font-weight: 800;
    letter-spacing: -0.02em;
    color: var(--text-primary);
    font-variant-numeric: tabular-nums;
  }
  .kc-prio {
    display: inline-flex;
    align-items: center;
    padding: 2px 8px;
    border-radius: 999px;
    font-size: 10.5px;
    font-weight: 700;
    background: var(--bg-surface);
    border: 1px solid var(--border);
    color: var(--text-secondary);
  }
  .kc-prio.urgent { background: var(--danger-soft); color: var(--danger-text); border-color: transparent; }
  .kc-prio.high   { background: var(--warning-soft); color: var(--warning-text); border-color: transparent; }
  .kc-prio.medium { background: var(--info-soft); color: var(--info-text); border-color: transparent; }

  .closing-pill {
    display: inline-flex;
    align-items: center;
    padding: 1.5px 7px;
    border-radius: 999px;
    font-size: 10px;
    font-weight: 700;
    background: var(--warning-soft);
    color: var(--warning-text);
    white-space: nowrap;
  }
  .kc-foot {
    margin-top: 10px;
    padding-top: 9px;
    border-top: 1px solid var(--border);
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
    font-size: 11.5px;
    color: var(--text-muted);
  }
  .kc-avatar {
    width: 22px;
    height: 22px;
    border-radius: 50%;
    display: inline-grid;
    place-items: center;
    font-size: 9px;
    font-weight: 800;
    color: #ffffff;
    background: var(--av-bg, #475569);
    flex-shrink: 0;
  }

  @media (max-width: 1080px) {
    .dl-stats { grid-template-columns: repeat(2, minmax(0, 1fr)); }
  }
  @media (max-width: 560px) {
    .dl-stats { grid-template-columns: 1fr; }
    .dl-toolbar select, .dl-toolbar .btn { flex: 1 1 auto; }
  }
</style>
@endsection

@section('content')
  @php
    $totalDeals = 0;
    $totalBoardVal = 0.0;
    $openVal = 0.0;
    $wonVal = 0.0;
    $weightedVal = 0.0;
    $avatarPalette = ['#0f766e', '#2563eb', '#7c3aed', '#b45309', '#be123c', '#0369a1'];

    foreach ($board as $col) {
        $st = $col['stage'];
        $cnt = count($col['deals']);
        $val = (float)$col['total'];
        $prob = (float)($st['probability'] ?? 0) / 100;
        $totalDeals += $cnt;
        $totalBoardVal += $val;
        if (($st['stage_type'] ?? '') === 'won') {
            $wonVal += $val;
        } elseif (($st['stage_type'] ?? '') === 'open') {
            $openVal += $val;
            $weightedVal += $val * $prob;
        }
    }
    $maxBoardVal = max(1, $totalBoardVal);
  @endphp

  <div class="dl-wrap">
    <!-- 1. Compact Pipeline KPI Strip -->
    <div class="dl-stats">
      <div class="dl-stat" style="--ds-col:#0284c7;--ds-soft:var(--info-soft);">
        <div>
          <div class="dl-stat-lbl">Open Pipeline</div>
          <div class="dl-stat-val">{{ format_money($openVal) }}</div>
        </div>
        <span class="dl-stat-ico">
          <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="5" height="18" rx="1.5"/><rect x="10" y="3" width="5" height="12" rx="1.5"/><rect x="17" y="3" width="4" height="16" rx="1.5"/></svg>
        </span>
      </div>

      <div class="dl-stat" style="--ds-col:#059669;--ds-soft:var(--success-soft);">
        <div>
          <div class="dl-stat-lbl">Closed Won</div>
          <div class="dl-stat-val" style="color:var(--success);">{{ format_money($wonVal) }}</div>
        </div>
        <span class="dl-stat-ico">
          <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
        </span>
      </div>

      <div class="dl-stat" style="--ds-col:#7c3aed;--ds-soft:var(--purple-soft);">
        <div>
          <div class="dl-stat-lbl">Weighted Forecast</div>
          <div class="dl-stat-val">{{ format_money($weightedVal) }}</div>
        </div>
        <span class="dl-stat-ico">
          <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
        </span>
      </div>

      <div class="dl-stat" style="--ds-col:var(--primary);--ds-soft:var(--primary-soft);">
        <div>
          <div class="dl-stat-lbl">Total Deals</div>
          <div class="dl-stat-val">{{ $totalDeals }}</div>
        </div>
        <span class="dl-stat-ico">
          <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 7h-9"/><path d="M14 17H5"/><circle cx="17" cy="17" r="3"/><circle cx="7" cy="7" r="3"/></svg>
        </span>
      </div>
    </div>

    <!-- 2. Sleek Full-Width Filter Toolbar -->
    <form method="GET" action="{{ BASE_URL }}/index.php" class="dl-toolbar">
      <input type="hidden" name="r" value="deals">
      <div class="dl-search">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
        <input type="text" name="search" value="{{ $filters['search'] }}" placeholder="Search deal title, company, or contact...">
      </div>
      <select name="priority" class="form-control">
        <option value="">All Priorities</option>
        @foreach (['low','medium','high','urgent'] as $pr)
          <option value="{{ $pr }}" {{ $filters['priority'] === $pr ? 'selected' : '' }}>{{ ucfirst($pr) }}</option>
        @endforeach
      </select>
      <button type="submit" class="btn btn-primary btn-sm">Filter</button>
      <a href="{{ route_url('deals') }}" class="btn btn-outline btn-sm">Reset</a>
    </form>

    <!-- 3. Kanban Pipeline Board -->
    <div class="kanban-board">
      @foreach ($board as $col)
        @php
          $stage = $col['stage'];
          $colVal = (float)$col['total'];
          $sharePct = $colVal > 0 ? max(5, round(($colVal / $maxBoardVal) * 100)) : 0;
        @endphp
        <div class="kanban-col" data-stage-id="{{ $stage['id'] }}" data-move-url="{{ route_url('deals/move-stage') }}">
          <div class="kanban-col-head" style="--stage-color: {{ $stage['color'] }};">
            <div class="kanban-col-top">
              <div class="kanban-stage-title">
                <span class="stage-dot"></span>
                <span>{{ $stage['name'] }}</span>
                <span class="kanban-count">{{ count($col['deals']) }}</span>
              </div>
              <span class="kanban-total">{{ format_money($colVal) }}</span>
            </div>
            <div class="kanban-share-track" title="{{ $sharePct }}% of total pipeline value">
              <div class="kanban-share-fill" style="width:{{ $sharePct }}%;"></div>
            </div>
          </div>

          <div class="kanban-cards">
            @if (empty($col['deals']))
              <div class="kanban-empty">Drop deal here</div>
            @else
              @foreach ($col['deals'] as $d)
                @php
                  $closeTs = !empty($d['expected_close_date']) ? strtotime($d['expected_close_date']) : 0;
                  $isClosingSoon = $closeTs && ($stage['stage_type'] ?? '') === 'open' && $closeTs >= strtotime('today') && $closeTs <= strtotime('+7 days');
                  $ownerName = $d['owner_name'] ?? 'Unassigned';
                  $ownerInit = strtoupper(substr($ownerName, 0, 2));
                  $avColor = $avatarPalette[abs(crc32($ownerName)) % count($avatarPalette)];
                  $prio = (string)($d['priority'] ?? 'medium');
                @endphp
                <div class="kanban-card prio-{{ $prio }}" draggable="true" data-deal-id="{{ $d['id'] }}">
                  <div class="kc-top">
                    <span class="kc-company">{{ $d['company_name'] ?: ($d['contact_name'] ?: 'No account') }}</span>
                    @if ($isClosingSoon)
                      <span class="closing-pill" title="Closing within 7 days">Soon</span>
                    @endif
                  </div>

                  <a href="{{ route_url('deals/show', ['id' => $d['id']]) }}" class="kc-title">
                    {{ $d['title'] }}
                  </a>

                  <div class="kc-value-row">
                    <span class="kc-amount">{{ format_money($d['value']) }}</span>
                    <span class="kc-prio {{ $prio }}">{{ ucfirst($prio) }}</span>
                  </div>

                  <div class="kc-foot">
                    <span class="owner-pill" style="min-width:0;">
                      <span class="kc-avatar" style="--av-bg:{{ $avColor }};">{{ $ownerInit }}</span>
                      <span style="white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ $ownerName }}</span>
                    </span>
                    @if (!empty($d['expected_close_date']))
                      <span style="font-weight:700;white-space:nowrap;color:{{ $isClosingSoon ? 'var(--warning-text)' : 'var(--text-muted)' }};">
                        {{ format_date($d['expected_close_date'], 'M d') }}
                      </span>
                    @endif
                  </div>
                </div>
              @endforeach
            @endif
          </div>
        </div>
      @endforeach
    </div>
  </div>
@endsection

@section('scripts')
<script>
  document.addEventListener('DOMContentLoaded', () => {
    const cards = document.querySelectorAll('.kanban-card[draggable="true"]');
    const cols = document.querySelectorAll('.kanban-col[data-stage-id]');
    let draggedCard = null;

    cards.forEach((card) => {
      card.addEventListener('dragstart', () => {
        draggedCard = card;
        card.classList.add('is-dragging');
      });
      card.addEventListener('dragend', () => {
        card.classList.remove('is-dragging');
        draggedCard = null;
        cols.forEach((c) => c.classList.remove('drag-over'));
      });
    });

    cols.forEach((col) => {
      col.addEventListener('dragover', (e) => {
        e.preventDefault();
        col.classList.add('drag-over');
      });
      col.addEventListener('dragleave', () => col.classList.remove('drag-over'));
      col.addEventListener('drop', async (e) => {
        e.preventDefault();
        col.classList.remove('drag-over');
        if (!draggedCard) return;

        const dealId = draggedCard.dataset.dealId;
        const stageId = col.dataset.stageId;
        const moveUrl = col.dataset.moveUrl;
        const csrf = document.querySelector('meta[name="csrf-token"]')?.content || '';

        const container = col.querySelector('.kanban-cards');
        const emptyHint = container ? container.querySelector('.kanban-empty') : null;
        if (emptyHint) emptyHint.remove();
        if (container) container.appendChild(draggedCard);

        try {
          const body = new URLSearchParams({ deal_id: dealId, stage_id: stageId, _csrf_token: csrf });
          const res = await fetch(moveUrl, {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded', 'X-Requested-With': 'XMLHttpRequest' },
            body: body.toString(),
          });
          const data = await res.json();
          if (data.ok) window.location.reload();
        } catch (err) {
          console.error('Failed to move deal stage', err);
        }
      });
    });
  });
</script>
@endsection
