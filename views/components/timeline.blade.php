<style>
  .timeline { display: flex; flex-direction: column; gap: 14px; }
  .timeline-item { display: flex; gap: 12px; padding-bottom: 14px; border-bottom: 1px solid var(--border); }
  .timeline-item:last-child { border-bottom: none; padding-bottom: 0; }
  .timeline-dot { width: 10px; height: 10px; border-radius: 50%; background: var(--primary); margin-top: 6px; flex-shrink: 0; }
</style>

<div class="card">
  <div class="card-header">
    <h3 class="card-title">Chronological Activity Timeline</h3>
  </div>
  <div class="card-body">
    <form method="POST" action="{{ route_url('activities/store') }}" style="margin-bottom:18px;padding-bottom:16px;border-bottom:1px solid var(--border);">
      @csrf
      <input type="hidden" name="related_type" value="{{ $relatedType }}">
      <input type="hidden" name="related_id" value="{{ $relatedId }}">
      <input type="hidden" name="redirect_to" value="{{ $redirectTo ?? '' }}">
      <div class="form-grid">
        <div class="form-group">
          <label class="form-label">Activity Type</label>
          <select name="activity_type" class="form-control">
            <option value="call">Phone Call</option>
            <option value="meeting">Meeting</option>
            <option value="email">Email</option>
            <option value="note" selected>Note / Update</option>
          </select>
        </div>
        <div class="form-group">
          <label class="form-label">Subject *</label>
          <input type="text" name="subject" class="form-control" required placeholder="e.g. Follow-up call on pricing">
        </div>
        <div class="form-group">
          <label class="form-label">Outcome</label>
          <input type="text" name="outcome" class="form-control" placeholder="e.g. Positive, Sent Proposal">
        </div>
        <div class="form-group">
          <label class="form-label">Duration (mins)</label>
          <input type="number" name="duration_minutes" class="form-control" min="0" placeholder="15">
        </div>
        <div class="form-group full">
          <label class="form-label">Notes / Summary</label>
          <textarea name="description" class="form-control" rows="2" placeholder="Log interaction details..."></textarea>
        </div>
      </div>
      <button type="submit" class="btn btn-primary btn-sm">Log Activity</button>
    </form>

    @if (empty($activities))
      <p style="color:var(--text-muted);margin:0;">No activities recorded yet.</p>
    @else
      <div class="timeline">
        @foreach ($activities as $act)
          <div class="timeline-item">
            <div class="timeline-dot"></div>
            <div style="flex:1;">
              <div style="display:flex;justify-content:space-between;gap:8px;flex-wrap:wrap;">
                <strong>{{ $act['subject'] }}</strong>
                <span class="badge badge-gray">{{ ucfirst(str_replace('_', ' ', $act['activity_type'])) }}</span>
              </div>
              @if (!empty($act['description']))
                <div style="color:#334155;margin:4px 0;">{{ $act['description'] }}</div>
              @endif
              <div style="font-size:12px;color:var(--text-muted);">
                By <strong>{{ $act['user_name'] ?? 'System' }}</strong> · {{ format_datetime($act['created_at']) }}
                @if (!empty($act['outcome'])) · Outcome: <em>{{ $act['outcome'] }}</em> @endif
                @if (!empty($act['duration_minutes'])) · {{ $act['duration_minutes'] }}m @endif
              </div>
            </div>
          </div>
        @endforeach
      </div>
    @endif
  </div>
</div>
