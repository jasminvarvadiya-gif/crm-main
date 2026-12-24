@extends('layouts.app')

@section('heading', 'Deals & Sales Pipeline')

@section('actions')
  <a href="{{ route_url('deals/create') }}" class="btn btn-primary btn-sm">+ New Deal</a>
@endsection

@section('styles')
<style>
  .pipeline-summary {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 14px;
    margin-bottom: 18px;
  }
  .pipeline-stat {
    background: #fff;
    border: 1px solid var(--border);
    border-radius: var(--radius);
    padding: 14px 18px;
    box-shadow: var(--shadow-sm);
  }
  .pipeline-stat-label { font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.04em; color: var(--text-muted); }
  .pipeline-stat-val { font-size: 22px; font-weight: 800; color: var(--text-main); margin-top: 4px; }

  .kanban-board {
    display: flex;
    gap: 16px;
    overflow-x: auto;
    padding-bottom: 14px;
    align-items: flex-start;
  }
  .kanban-col {
    min-width: 286px;
    width: 286px;
    background: #f1f5f9;
    border: 1px solid var(--border);
    border-top-width: 4px;
    border-radius: var(--radius);
    padding: 12px;
    flex-shrink: 0;
    transition: background 0.15s, outline 0.15s;
  }
  .kanban-col-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 2px 4px 12px;
    font-weight: 700;
    font-size: 14px;
  }
  .kanban-count {
    display: inline-flex; align-items: center; justify-content: center;
    min-width: 22px; height: 22px; padding: 0 7px; border-radius: 999px;
    background: #fff; border: 1px solid var(--border); font-size: 12px; font-weight: 700; color: var(--text-muted); margin-left: 6px;
  }
  .kanban-cards { min-height: 90px; display: flex; flex-direction: column; gap: 10px; }
  .kanban-card {
    background: #fff;
    border-radius: 10px;
    padding: 14px;
    border: 1px solid var(--border);
    box-shadow: var(--shadow-sm);
    cursor: grab;
    transition: transform 0.14s ease, box-shadow 0.14s ease;
  }
  .kanban-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 18px rgba(15, 23, 42, 0.08);
  }
  .kanban-card:active { cursor: grabbing; }
  .kanban-col.drag-over { outline: 2px dashed var(--primary); background: #eff6ff; }

  @media (max-width: 768px) {
    .pipeline-summary { grid-template-columns: 1fr; }
  }
</style>
@endsection

@section('content')
  @php
    $totalPipelineVal = 0;
    $totalDealsCount = 0;
    foreach ($board as $col) {
      $totalPipelineVal += (float)$col['total'];
      $totalDealsCount += count($col['deals']);
    }
  @endphp

  <div class="pipeline-summary">
    <div class="pipeline-stat">
      <div class="pipeline-stat-label">Total Pipeline Value</div>
      <div class="pipeline-stat-val" style="color:var(--primary);">{{ format_money($totalPipelineVal) }}</div>
    </div>
    <div class="pipeline-stat">
      <div class="pipeline-stat-label">Deals Shown</div>
      <div class="pipeline-stat-val">{{ $totalDealsCount }}</div>
    </div>
    <div class="pipeline-stat">
      <div class="pipeline-stat-label">Active Stages</div>
      <div class="pipeline-stat-val">{{ count($board) }}</div>
    </div>
  </div>

  <div class="card">
    <div class="card-body">
      <form method="GET" action="{{ BASE_URL }}/index.php" class="filter-bar">
        <input type="hidden" name="r" value="deals">
        <input type="text" name="search" class="form-control" value="{{ $filters['search'] }}" placeholder="Search deal, company, contact...">
        <select name="priority" class="form-control">
          <option value="">All Priorities</option>
          @foreach (['low','medium','high','urgent'] as $pr)
            <option value="{{ $pr }}" {{ $filters['priority'] === $pr ? 'selected' : '' }}>{{ ucfirst($pr) }}</option>
          @endforeach
        </select>
        <button type="submit" class="btn btn-outline">Filter</button>
        <a href="{{ route_url('deals') }}" class="btn btn-outline">Reset</a>
      </form>

      <div class="kanban-board">
        @foreach ($board as $col)
          @php $stage = $col['stage']; @endphp
          <div class="kanban-col" style="border-top-color: {{ $stage['color'] }};" data-stage-id="{{ $stage['id'] }}" data-move-url="{{ route_url('deals/move-stage') }}">
            <div class="kanban-col-header">
              <span style="display:flex;align-items:center;">
                {{ $stage['name'] }}
                <span class="kanban-count">{{ count($col['deals']) }}</span>
              </span>
              <span style="font-size:13px;color:var(--text-muted);font-weight:700;">{{ format_money($col['total']) }}</span>
            </div>
            <div class="kanban-cards">
              @if (empty($col['deals']))
                <div style="text-align:center;color:var(--text-light);font-size:13px;padding:18px 8px;border:1px dashed #cbd5e1;border-radius:8px;">
                  Drop deals here
                </div>
              @endif
              @foreach ($col['deals'] as $d)
                <div class="kanban-card" draggable="true" data-deal-id="{{ $d['id'] }}">
                  <div style="display:flex;justify-content:space-between;gap:8px;align-items:flex-start;">
                    <a href="{{ route_url('deals/show', ['id' => $d['id']]) }}" style="font-weight:700;font-size:14.5px;color:var(--text-main);line-height:1.35;">
                      {{ $d['title'] }}
                    </a>
                  </div>
                  <div style="font-size:13px;color:var(--text-muted);margin:5px 0 10px;">
                    {{ $d['company_name'] ?: ($d['contact_name'] ?: 'No account') }}
                  </div>
                  <div style="display:flex;justify-content:space-between;align-items:center;">
                    <strong style="color:var(--primary);font-size:15px;">{{ format_money($d['value']) }}</strong>
                    <span class="badge badge-{{ $d['priority'] === 'urgent' ? 'danger' : ($d['priority'] === 'high' ? 'warning' : 'gray') }}">
                      {{ ucfirst($d['priority']) }}
                    </span>
                  </div>
                  <div style="font-size:12px;color:var(--text-muted);margin-top:10px;padding-top:8px;border-top:1px solid #f1f5f9;display:flex;justify-content:space-between;gap:6px;">
                    <span>{{ $d['owner_name'] ?? 'Unassigned' }}</span>
                    @if ($d['expected_close_date']) <span>{{ format_date($d['expected_close_date']) }}</span> @endif
                  </div>
                </div>
              @endforeach
            </div>
          </div>
        @endforeach
      </div>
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
        card.style.opacity = '0.5';
      });
      card.addEventListener('dragend', () => {
        card.style.opacity = '1';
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
