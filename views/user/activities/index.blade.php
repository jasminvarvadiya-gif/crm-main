@extends('layouts.app')

@section('heading', 'Activities & Chronological Timeline')

@section('styles')
<style>
  .timeline { display: flex; flex-direction: column; gap: 14px; }
  .timeline-item { display: flex; gap: 12px; padding-bottom: 14px; border-bottom: 1px solid var(--border); }
  .timeline-item:last-child { border-bottom: none; padding-bottom: 0; }
  .timeline-dot { width: 10px; height: 10px; border-radius: 50%; background: var(--primary); margin-top: 6px; flex-shrink: 0; }
</style>
@endsection

@section('content')
  <div class="card">
    <div class="card-body">
      <form method="GET" action="{{ BASE_URL }}/index.php" class="filter-bar">
        <input type="hidden" name="r" value="activities">
        <select name="type" class="form-control">
          <option value="">All Activity Types</option>
          @foreach (['call','meeting','email','note','status_change','deal_stage','task_completed','conversion'] as $tp)
            <option value="{{ $tp }}" {{ $filters['type'] === $tp ? 'selected' : '' }}>{{ ucfirst(str_replace('_', ' ', $tp)) }}</option>
          @endforeach
        </select>
        <select name="related_type" class="form-control">
          <option value="">All Modules</option>
          @foreach (['lead','contact','company','deal'] as $rt)
            <option value="{{ $rt }}" {{ $filters['related_type'] === $rt ? 'selected' : '' }}>{{ ucfirst($rt) }}</option>
          @endforeach
        </select>
        <button type="submit" class="btn btn-outline">Filter</button>
        <a href="{{ route_url('activities') }}" class="btn btn-outline">Reset</a>
      </form>

      @if (empty($activities))
        <p style="color:var(--text-muted);">No activities found.</p>
      @else
        <div class="timeline">
          @foreach ($activities as $act)
            <div class="timeline-item">
              <div class="timeline-dot"></div>
              <div style="flex:1;">
                <div style="display:flex;justify-content:space-between;gap:8px;flex-wrap:wrap;">
                  <strong>{{ $act['subject'] }}</strong>
                  <div>
                    <span class="badge badge-info">{{ ucfirst($act['related_type']) }} #{{ $act['related_id'] }}</span>
                    <span class="badge badge-gray">{{ ucfirst(str_replace('_', ' ', $act['activity_type'])) }}</span>
                  </div>
                </div>
                @if (!empty($act['description']))
                  <div style="color:#334155;margin:4px 0;">{{ $act['description'] }}</div>
                @endif
                <div style="font-size:12px;color:var(--text-muted);">
                  By <strong>{{ $act['user_name'] ?? 'System' }}</strong> · {{ format_datetime($act['created_at']) }}
                  @if (!empty($act['outcome'])) · Outcome: <em>{{ $act['outcome'] }}</em> @endif
                </div>
              </div>
            </div>
          @endforeach
        </div>
      @endif
    </div>
  </div>
@endsection
