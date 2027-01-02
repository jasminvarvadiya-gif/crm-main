@if (!empty($pagination) && $pagination['total_pages'] > 1)
  <div style="display:flex;align-items:center;justify-content:space-between;gap:12px;margin-top:16px;flex-wrap:wrap;font-size:12.5px;color:var(--text-muted);">
    <div>
      Page <strong>{{ $pagination['page'] }}</strong> of <strong>{{ $pagination['total_pages'] }}</strong>
      ({{ $pagination['total'] }} records)
    </div>
    <div style="display:flex;gap:6px;">
      @if ($pagination['page'] > 1)
        <a href="{{ route_url($route, array_merge($query ?? [], ['page' => $pagination['page'] - 1])) }}" class="btn btn-outline btn-sm">&larr; Prev</a>
      @endif
      @if ($pagination['page'] < $pagination['total_pages'])
        <a href="{{ route_url($route, array_merge($query ?? [], ['page' => $pagination['page'] + 1])) }}" class="btn btn-outline btn-sm">Next &rarr;</a>
      @endif
    </div>
  </div>
@endif
