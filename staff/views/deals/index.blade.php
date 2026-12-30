@extends('layouts.app')

@section('heading', 'Deals & Sales Pipeline')

@section('actions')
  <a href="{{ route_url('deals/create') }}" class="btn btn-primary btn-sm">+ New Deal</a>
@endsection

@section('styles')
<style>
  .kanban-board {
    display: flex;
    gap: 14px;
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
    padding-bottom: 14px;
    align-items: flex-start;
  }
  .kanban-col {
    min-width: 282px;
    width: 282px;
    background: #efede7;
    border: 1px solid var(--border);
    border-radius: 14px;
    padding: 11px;
    flex-shrink: 0;
    transition: background 0.15s, border-color 0.15s;
  }
  @media (max-width: 560px) {
    .kanban-col { min-width: 260px; width: 260px; }
  }
  .kanban-col-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 7px 9px 12px;
    margin-bottom: 9px;
    border-bottom: 2.5px solid var(--stage-color, var(--primary));
  }
  .kanban-stage-title {
    display: flex; align-items: center; gap: 7px;
    font-weight: 700; font-size: 13px; color: var(--text-primary);
  }
  .kanban-count {
    background: #ffffff;
    border: 1px solid var(--border);
    border-radius: 999px;
    padding: 1px 7px;
    font-size: 11px;
    font-weight: 700;
    color: var(--text-secondary);
  }
  .kanban-cards { min-height: 96px; display: flex; flex-direction: column; gap: 10px; }
  .kanban-card {
    background: var(--bg-surface);
    border-radius: 11px;
    padding: 13px 14px 12px 15px;
    border: 1px solid var(--border);
    border-left: 3.5px solid var(--prio-color, var(--border-strong));
    box-shadow: var(--shadow-xs);
    cursor: grab;
    transition: transform 0.14s ease, box-shadow 0.14s ease, border-color 0.14s ease;
  }
  .kanban-card.prio-urgent { --prio-color: #dc2626; }
  .kanban-card.prio-high   { --prio-color: #d97706; }
  .kanban-card.prio-medium { --prio-color: #0284c7; }
  .kanban-card.prio-low    { --prio-color: #94a3b8; }
  .kanban-card:hover {
    transform: translateY(-2px);
    box-shadow: var(--shadow-sm);
    border-color: var(--primary-border);
    border-left-color: var(--prio-color, var(--primary));
  }
  .closing-pill {
    display: inline-flex; align-items: center; gap: 3px;
    padding: 1.5px 7px; border-radius: 999px;
    font-size: 10px; font-weight: 700;
    background: var(--warning-soft); color: var(--warning-text);
  }
  .kanban-card:active { cursor: grabbing; }
  .kanban-col.drag-over {
    background: var(--primary-soft);
    border: 1.5px dashed var(--primary);
  }
</style>
@endsection

@section('content')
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
        <button type="submit" class="btn btn-outline btn-sm">Filter</button>
        <a href="{{ route_url('deals') }}" class="btn btn-outline btn-sm">Reset</a>
      </form>

      <div class="kanban-board">
        @foreach ($board as $col)
          @php $stage = $col['stage']; @endphp
          <div class="kanban-col" data-stage-id="{{ $stage['id'] }}" data-move-url="{{ route_url('deals/move-stage') }}">
            <div class="kanban-col-header" style="--stage-color: {{ $stage['color'] }};">
              <div class="kanban-stage-title">
                <span>{{ $stage['name'] }}</span>
                <span class="kanban-count">{{ count($col['deals']) }}</span>
              </div>
              <span style="font-size:12px;font-weight:700;color:var(--text-secondary);font-variant-numeric:tabular-nums;">
                {{ format_money($col['total']) }}
              </span>
            </div>
            <div class="kanban-cards">
              @foreach ($col['deals'] as $d)
                @php
                  $closeTs = !empty($d['expected_close_date']) ? strtotime($d['expected_close_date']) : 0;
                  $isClosingSoon = $closeTs && $stage['stage_type'] === 'open' && $closeTs >= strtotime('today') && $closeTs <= strtotime('+7 days');
                  $ownerName = $d['owner_name'] ?? 'Unassigned';
                  $ownerInit = strtoupper(substr($ownerName, 0, 2));
                @endphp
                <div class="kanban-card prio-{{ $d['priority'] }}" draggable="true" data-deal-id="{{ $d['id'] }}">
                  <div style="display:flex;justify-content:space-between;align-items:flex-start;gap:6px;">
                    <a href="{{ route_url('deals/show', ['id' => $d['id']]) }}" style="font-weight:700;font-size:13.5px;color:var(--text-primary);display:block;line-height:1.35;">
                      {{ $d['title'] }}
                    </a>
                    @if ($isClosingSoon)
                      <span class="closing-pill" title="Closing within 7 days">Soon</span>
                    @endif
                  </div>
                  <div style="font-size:12px;color:var(--text-muted);margin:5px 0 10px;">
                    {{ $d['company_name'] ?: ($d['contact_name'] ?: 'No account linked') }}
                  </div>
                  <div style="display:flex;justify-content:space-between;align-items:center;">
                    <strong style="color:var(--primary);font-size:14px;font-variant-numeric:tabular-nums;">{{ format_money($d['value']) }}</strong>
                    <span class="badge badge-{{ $d['priority'] === 'urgent' ? 'danger' : ($d['priority'] === 'high' ? 'warning' : 'gray') }}">
                      {{ ucfirst($d['priority']) }}
                    </span>
                  </div>
                  <div style="font-size:11.5px;color:var(--text-muted);margin-top:9px;padding-top:8px;border-top:1px solid var(--border);display:flex;justify-content:space-between;align-items:center;">
                    <span class="owner-pill">
                      <span class="mini-avatar" style="width:20px;height:20px;font-size:9px;">{{ $ownerInit }}</span>
                      <span>{{ $ownerName }}</span>
                    </span>
                    @if ($d['expected_close_date'])
                      <span style="font-weight:600;color:{{ $isClosingSoon ? 'var(--warning-text)' : 'var(--text-muted)' }};">{{ format_date($d['expected_close_date'], 'M d') }}</span>
                    @endif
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
        card.style.opacity = '0.45';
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
