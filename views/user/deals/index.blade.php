@extends('layouts.app')

@section('heading', 'Deals & Sales Pipeline')

@section('actions')
  <a href="{{ route_url('deals/create') }}" class="btn btn-primary btn-sm">+ New Deal</a>
@endsection

@section('styles')
<style>
  .kanban-board {
    display: flex;
    gap: 16px;
    overflow-x: auto;
    padding-bottom: 12px;
    align-items: flex-start;
  }
  .kanban-col {
    min-width: 270px;
    width: 270px;
    background: #e2e8f0;
    border-radius: var(--radius);
    padding: 10px;
    flex-shrink: 0;
  }
  .kanban-col-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 4px 6px 10px;
    font-weight: 700;
    font-size: 13px;
  }
  .kanban-cards { min-height: 80px; display: flex; flex-direction: column; gap: 10px; }
  .kanban-card {
    background: #fff;
    border-radius: 8px;
    padding: 12px;
    border: 1px solid var(--border);
    box-shadow: var(--shadow-sm);
    cursor: grab;
  }
  .kanban-card:active { cursor: grabbing; }
  .kanban-col.drag-over { outline: 2px dashed var(--primary); background: #dbeafe; }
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
        <button type="submit" class="btn btn-outline">Filter</button>
        <a href="{{ route_url('deals') }}" class="btn btn-outline">Reset</a>
      </form>

      <div class="kanban-board">
        @foreach ($board as $col)
          @php $stage = $col['stage']; @endphp
          <div class="kanban-col" data-stage-id="{{ $stage['id'] }}" data-move-url="{{ route_url('deals/move-stage') }}">
            <div class="kanban-col-header">
              <span>
                <span style="display:inline-block;width:10px;height:10px;border-radius:50%;background:{{ $stage['color'] }};margin-right:6px;"></span>
                {{ $stage['name'] }} ({{ count($col['deals']) }})
              </span>
              <span style="font-size:12px;color:#475569;">{{ format_money($col['total']) }}</span>
            </div>
            <div class="kanban-cards">
              @foreach ($col['deals'] as $d)
                <div class="kanban-card" draggable="true" data-deal-id="{{ $d['id'] }}">
                  <div style="display:flex;justify-content:space-between;gap:6px;align-items:flex-start;">
                    <a href="{{ route_url('deals/show', ['id' => $d['id']]) }}" style="font-weight:700;color:var(--text-main);">
                      {{ $d['title'] }}
                    </a>
                  </div>
                  <div style="font-size:12px;color:var(--text-muted);margin:4px 0;">
                    {{ $d['company_name'] ?: ($d['contact_name'] ?: 'No account') }}
                  </div>
                  <div style="display:flex;justify-content:space-between;align-items:center;margin-top:8px;">
                    <strong style="color:var(--primary);">{{ format_money($d['value']) }}</strong>
                    <span class="badge badge-{{ $d['priority'] === 'urgent' ? 'danger' : ($d['priority'] === 'high' ? 'warning' : 'gray') }}">
                      {{ ucfirst($d['priority']) }}
                    </span>
                  </div>
                  <div style="font-size:11.5px;color:var(--text-muted);margin-top:6px;">
                    Owner: {{ $d['owner_name'] ?? 'Unassigned' }}
                    @if ($d['expected_close_date']) · Close: {{ format_date($d['expected_close_date']) }} @endif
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
