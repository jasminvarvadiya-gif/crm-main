@extends('layouts.app')

@section('heading', 'Calendar')

@section('actions')
  <a href="{{ route_url('calendar', ['month' => $prevMonth]) }}" class="btn btn-outline btn-sm">&larr; Prev</a>
  <a href="{{ route_url('calendar') }}" class="btn btn-outline btn-sm">Today</a>
  <a href="{{ route_url('calendar', ['month' => $nextMonth]) }}" class="btn btn-outline btn-sm">Next &rarr;</a>
@endsection

@section('styles')
<style>
  /* ---- Unique Colorful Bento Planner Calendar ---- */
  .cal-hero {
    border-radius: 20px;
    padding: 20px 24px;
    margin-bottom: 18px;
    background:
      radial-gradient(circle at 88% 20%, rgba(251, 191, 36, 0.35) 0%, transparent 40%),
      radial-gradient(circle at 12% 85%, rgba(244, 63, 94, 0.28) 0%, transparent 45%),
      linear-gradient(125deg, #4f46e5 0%, #7c3aed 38%, #0d9488 100%);
    color: #ffffff;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
    flex-wrap: wrap;
    box-shadow: 0 14px 32px rgba(79, 70, 229, 0.22);
    position: relative;
    overflow: hidden;
  }
  .cal-hero::after {
    content: '';
    position: absolute;
    inset: 0;
    background-image: radial-gradient(rgba(255,255,255,0.16) 1px, transparent 1px);
    background-size: 20px 20px;
    pointer-events: none;
  }
  .cal-month-title {
    margin: 0;
    font-size: 26px;
    font-weight: 800;
    letter-spacing: -0.03em;
    color: #ffffff;
    position: relative;
    z-index: 1;
  }
  .cal-month-sub {
    font-size: 12.5px;
    color: rgba(255,255,255,0.86);
    margin-top: 2px;
    position: relative;
    z-index: 1;
  }
  .cal-hero-right { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; position: relative; z-index: 1; }
  .cal-pill {
    padding: 5px 12px;
    border-radius: 999px;
    font-size: 11.5px;
    font-weight: 700;
    background: rgba(255,255,255,0.18);
    backdrop-filter: blur(8px);
    border: 1px solid rgba(255,255,255,0.28);
    color: #ffffff;
  }

  /* Color Legend Bar */
  .cal-legend {
    display: flex;
    gap: 8px;
    flex-wrap: wrap;
    margin-bottom: 14px;
    align-items: center;
  }
  .leg-chip {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 4px 10px;
    border-radius: 999px;
    font-size: 11px;
    font-weight: 700;
    background: var(--bg-surface);
    border: 1px solid var(--border);
    color: var(--text-secondary);
  }
  .leg-swatch { width: 9px; height: 9px; border-radius: 50%; flex-shrink: 0; }

  /* Floating Bento Day Grid */
  .cal-weekdays {
    display: grid;
    grid-template-columns: repeat(7, minmax(0, 1fr));
    gap: 8px;
    margin-bottom: 8px;
  }
  .cal-weekday {
    padding: 8px 6px;
    border-radius: 11px;
    background: var(--bg-surface);
    border: 1px solid var(--border);
    text-align: center;
    font-size: 11px;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 0.08em;
    color: var(--wd-color, var(--text-muted));
    box-shadow: var(--shadow-xs);
  }
  .cal-days {
    display: grid;
    grid-template-columns: repeat(7, minmax(0, 1fr));
    gap: 8px;
  }
  .cal-day {
    min-height: 120px;
    padding: 9px;
    border-radius: 14px;
    background: var(--bg-surface);
    border: 1.5px solid var(--border);
    cursor: pointer;
    transition: transform 0.16s ease, box-shadow 0.16s ease, border-color 0.16s ease;
    display: flex;
    flex-direction: column;
    gap: 5px;
    box-shadow: var(--shadow-xs);
    position: relative;
  }
  .cal-day.weekend {
    background: linear-gradient(180deg, var(--bg-surface) 0%, var(--bg-canvas) 100%);
  }
  .cal-day.has-events {
    border-color: rgba(99, 102, 241, 0.34);
  }
  .cal-day:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 22px rgba(79, 70, 229, 0.14);
    border-color: #7c3aed;
    z-index: 2;
  }
  .cal-day.empty {
    background: transparent;
    border: 1px dashed var(--border);
    box-shadow: none;
    opacity: 0.4;
    cursor: default;
  }
  .cal-day.empty:hover { transform: none; box-shadow: none; border-color: var(--border); }
  .cal-day.today {
    background: linear-gradient(145deg, rgba(79, 70, 229, 0.08), rgba(13, 148, 136, 0.1));
    border: 2px solid #6366f1;
    box-shadow: 0 8px 22px rgba(99, 102, 241, 0.2);
  }
  html[data-theme="dark"] .cal-day.today {
    background: linear-gradient(145deg, rgba(99, 102, 241, 0.22), rgba(20, 184, 166, 0.18));
    border-color: #818cf8;
  }

  .cal-day-head { display: flex; align-items: center; justify-content: space-between; margin-bottom: 2px; }
  .cal-day-num {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 27px;
    height: 27px;
    border-radius: 9px;
    font-size: 12.5px;
    font-weight: 800;
    color: var(--text-primary);
  }
  .cal-day.today .cal-day-num {
    background: linear-gradient(135deg, #4f46e5, #ec4899);
    color: #ffffff;
    box-shadow: 0 4px 10px rgba(79, 70, 229, 0.4);
  }
  .cal-today-tag {
    font-size: 9.5px;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 0.06em;
    color: #6366f1;
  }
  html[data-theme="dark"] .cal-today-tag { color: #a5b4fc; }

  /* Colorful Gradient Event Pills */
  .cal-evt {
    display: block;
    padding: 4px 7px;
    border-radius: 8px;
    font-size: 11px;
    font-weight: 700;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    color: #ffffff;
    line-height: 1.3;
    box-shadow: 0 2px 6px rgba(15, 23, 42, 0.12);
  }
  .cal-evt.type-call      { background: linear-gradient(135deg, #0ea5e9, #0284c7); }
  .cal-evt.type-meeting   { background: linear-gradient(135deg, #8b5cf6, #6d28d9); }
  .cal-evt.type-email     { background: linear-gradient(135deg, #14b8a6, #0d9488); }
  .cal-evt.type-proposal  { background: linear-gradient(135deg, #f59e0b, #d97706); }
  .cal-evt.type-follow_up { background: linear-gradient(135deg, #6366f1, #4f46e5); }
  .cal-evt.type-other     { background: linear-gradient(135deg, #ec4899, #be185d); }
  .cal-evt.task-completed { background: var(--success-soft); color: var(--success-text); box-shadow: none; text-decoration: line-through; }
  .cal-evt.task-overdue   { background: linear-gradient(135deg, #f43f5e, #be123c); }
  .cal-evt.deal-close     { background: linear-gradient(135deg, #10b981, #047857); }

  /* Quick Schedule Modal */
  .cal-modal-backdrop {
    display: none;
    position: fixed;
    inset: 0;
    background: rgba(12, 20, 18, 0.52);
    backdrop-filter: blur(4px);
    z-index: 130;
    align-items: center;
    justify-content: center;
    padding: 20px;
  }
  .cal-modal-backdrop.open { display: flex; }
  .cal-modal {
    width: 100%;
    max-width: 490px;
    background: var(--bg-surface);
    border: 1px solid var(--border);
    border-radius: 18px;
    box-shadow: 0 22px 48px rgba(15, 23, 42, 0.28);
    overflow: hidden;
  }
  .cal-modal-head {
    padding: 16px 20px;
    background: linear-gradient(125deg, #4f46e5, #7c3aed, #0d9488);
    color: #fff;
    display: flex;
    align-items: center;
    justify-content: space-between;
  }
  .cal-modal-body { padding: 18px 20px; max-height: 75vh; overflow-y: auto; }
  .day-evt-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    padding: 10px 12px;
    border-radius: 11px;
    border: 1px solid var(--border);
    background: var(--bg-canvas);
    margin-bottom: 8px;
  }
  @media (max-width: 820px) {
    .cal-weekdays, .cal-days { gap: 4px; }
    .cal-day { min-height: 78px; padding: 5px; border-radius: 10px; }
    .cal-evt { font-size: 9.5px; padding: 2px 4px; border-radius: 5px; }
    .cal-today-tag { display: none; }
  }
</style>
@endsection

@section('content')
  <!-- Vibrant Gradient Month Hero -->
  <div class="cal-hero">
    <div>
      <h2 class="cal-month-title">{{ $monthLabel }}</h2>
      <div class="cal-month-sub">Click any colorful day tile to view agenda or quick-schedule a follow-up.</div>
    </div>
    <div class="cal-hero-right">
      <span class="cal-pill">{{ $taskCount }} Task(s)</span>
      <span class="cal-pill">{{ $dealCount }} Deal Close(s)</span>
    </div>
  </div>

  <!-- Color Legend Strip -->
  <div class="cal-legend">
    <span class="leg-chip"><span class="leg-swatch" style="background:linear-gradient(135deg,#0ea5e9,#0284c7);"></span>Call</span>
    <span class="leg-chip"><span class="leg-swatch" style="background:linear-gradient(135deg,#8b5cf6,#6d28d9);"></span>Meeting</span>
    <span class="leg-chip"><span class="leg-swatch" style="background:linear-gradient(135deg,#14b8a6,#0d9488);"></span>Email</span>
    <span class="leg-chip"><span class="leg-swatch" style="background:linear-gradient(135deg,#f59e0b,#d97706);"></span>Proposal</span>
    <span class="leg-chip"><span class="leg-swatch" style="background:linear-gradient(135deg,#6366f1,#4f46e5);"></span>Follow-Up</span>
    <span class="leg-chip"><span class="leg-swatch" style="background:linear-gradient(135deg,#f43f5e,#be123c);"></span>Overdue</span>
    <span class="leg-chip"><span class="leg-swatch" style="background:linear-gradient(135deg,#10b981,#047857);"></span>Deal Close</span>
  </div>

  <!-- Color-Coded Weekday Headers -->
  <div class="cal-weekdays">
    @php
      $wdItems = [
        ['Sun', '#f43f5e'], ['Mon', '#4f46e5'], ['Tue', '#0d9488'],
        ['Wed', '#7c3aed'], ['Thu', '#d97706'], ['Fri', '#0284c7'], ['Sat', '#ec4899'],
      ];
    @endphp
    @foreach ($wdItems as $wd)
      <div class="cal-weekday" style="--wd-color:{{ $wd[1] }};">{{ $wd[0] }}</div>
    @endforeach
  </div>

  <!-- Floating Bento Day Grid -->
  <div class="cal-days">
    @for ($i = 0; $i < $startDow; $i++)
      <div class="cal-day empty"></div>
    @endfor

    @for ($d = 1; $d <= $daysInMonth; $d++)
      @php
        $dateStr = sprintf('%s-%02d', $month, $d);
        $dayEvents = $eventsByDay[$dateStr] ?? [];
        $isToday = ($dateStr === $today);
        $dow = (int)date('w', strtotime($dateStr));
        $isWeekend = ($dow === 0 || $dow === 6);
        $dayJson = htmlspecialchars(json_encode($dayEvents), ENT_QUOTES, 'UTF-8');
      @endphp
      <div class="cal-day {{ $isToday ? 'today' : '' }} {{ $isWeekend ? 'weekend' : '' }} {{ !empty($dayEvents) ? 'has-events' : '' }}"
           data-date="{{ $dateStr }}"
           data-events="{!! $dayJson !!}"
           onclick="openCalModal(this)">
        <div class="cal-day-head">
          <span class="cal-day-num">{{ $d }}</span>
          @if ($isToday)
            <span class="cal-today-tag">Today</span>
          @endif
        </div>
        @foreach (array_slice($dayEvents, 0, 3) as $ev)
          @if ($ev['kind'] === 'deal')
            <span class="cal-evt deal-close" title="Deal Close: {{ $ev['title'] }} ({{ $ev['time'] }})">
              &#9670; {{ $ev['title'] }}
            </span>
          @else
            @php
              $cls = $ev['status'] === 'completed'
                ? 'task-completed'
                : ($ev['is_overdue'] ? 'task-overdue' : 'type-' . ($ev['task_type'] ?? 'follow_up'));
            @endphp
            <span class="cal-evt {{ $cls }}" title="{{ $ev['time'] }} — {{ $ev['title'] }}">
              {{ $ev['title'] }}
            </span>
          @endif
        @endforeach
        @if (count($dayEvents) > 3)
          <span style="font-size:10.5px;font-weight:800;color:#6366f1;padding-left:4px;">
            +{{ count($dayEvents) - 3 }} more
          </span>
        @endif
      </div>
    @endfor

    @php
      $usedCells = $startDow + $daysInMonth;
      $trailing = (7 - ($usedCells % 7)) % 7;
    @endphp
    @for ($t = 0; $t < $trailing; $t++)
      <div class="cal-day empty"></div>
    @endfor
  </div>

  <!-- Day Agenda + Quick Add Task Modal -->
  <div class="cal-modal-backdrop" id="calModalBackdrop">
    <div class="cal-modal" role="dialog" aria-modal="true" aria-label="Schedule for Date">
      <div class="cal-modal-head">
        <div>
          <h3 style="margin:0;font-size:16px;font-weight:800;color:#ffffff;" id="calModalTitle">Schedule</h3>
          <div style="font-size:11.5px;color:rgba(255,255,255,0.85);" id="calModalDateSub"></div>
        </div>
        <button type="button" onclick="closeCalModal()" aria-label="Close" style="background:rgba(255,255,255,0.2);border:1px solid rgba(255,255,255,0.3);color:#fff;width:30px;height:30px;border-radius:8px;font-size:18px;cursor:pointer;display:grid;place-items:center;">&times;</button>
      </div>
      <div class="cal-modal-body">
        <div id="calDayEventsList" style="margin-bottom:14px;"></div>

        <form method="POST" action="{{ route_url('tasks/store') }}" style="padding-top:12px;border-top:1px solid var(--border);">
          @csrf
          <input type="hidden" name="redirect_to" value="{{ route_url('calendar', ['month' => $month]) }}">
          <div style="font-size:12px;font-weight:700;text-transform:uppercase;letter-spacing:0.05em;color:var(--text-muted);margin-bottom:10px;">
            + Quick Schedule Task
          </div>
          <div class="form-group">
            <label class="form-label">Task Title *</label>
            <input type="text" name="title" class="form-control" required placeholder="e.g. Follow-up call">
          </div>
          <div class="form-grid">
            <div class="form-group">
              <label class="form-label">Type</label>
              <select name="task_type" class="form-control">
                @foreach (['follow_up','call','meeting','email','proposal','other'] as $tt)
                  <option value="{{ $tt }}">{{ ucfirst(str_replace('_', ' ', $tt)) }}</option>
                @endforeach
              </select>
            </div>
            <div class="form-group">
              <label class="form-label">Priority</label>
              <select name="priority" class="form-control">
                @foreach (['low','medium','high','urgent'] as $pr)
                  <option value="{{ $pr }}" {{ $pr === 'medium' ? 'selected' : '' }}>{{ ucfirst($pr) }}</option>
                @endforeach
              </select>
            </div>
            <div class="form-group">
              <label class="form-label">Due Date &amp; Time *</label>
              <input type="datetime-local" id="calDueInput" name="due_date" class="form-control" required>
            </div>
            <div class="form-group">
              <label class="form-label">Assign To</label>
              <select name="assigned_to" class="form-control">
                @foreach ($owners as $own)
                  <option value="{{ $own['id'] }}" {{ (int)$user['id'] === (int)$own['id'] ? 'selected' : '' }}>{{ $own['name'] }}</option>
                @endforeach
              </select>
            </div>
          </div>
          <div style="display:flex;justify-content:flex-end;gap:8px;margin-top:6px;">
            <button type="button" class="btn btn-outline btn-sm" onclick="closeCalModal()">Close</button>
            <button type="submit" class="btn btn-primary btn-sm">Schedule Task</button>
          </div>
        </form>
      </div>
    </div>
  </div>
@endsection

@section('scripts')
<script>
  const calBackdrop = document.getElementById('calModalBackdrop');
  const calTitle    = document.getElementById('calModalTitle');
  const calSub      = document.getElementById('calModalDateSub');
  const calList     = document.getElementById('calDayEventsList');
  const calDue      = document.getElementById('calDueInput');
  const calCsrf     = document.querySelector('meta[name="csrf-token"]')?.content || '';
  const toggleUrl   = "{{ route_url('tasks/toggle') }}";

  function openCalModal(cell) {
    const date = cell.dataset.date;
    let events = [];
    try { events = JSON.parse(cell.dataset.events || '[]'); } catch (e) {}

    calTitle.textContent = 'Agenda';
    calSub.textContent = date;
    calDue.value = `${date}T10:00`;

    if (events.length === 0) {
      calList.innerHTML = '<div style="font-size:12.5px;color:var(--text-muted);padding:6px 0;">No tasks or deal closes scheduled for this day.</div>';
    } else {
      calList.innerHTML = events.map((ev) => {
        if (ev.kind === 'deal') {
          return `
            <div class="day-evt-row">
              <div>
                <div style="font-weight:700;font-size:13px;color:var(--text-primary);">&#9670; ${window.escapeHtml(ev.title)}</div>
                <div style="font-size:11.5px;color:var(--text-muted);">Deal Close &middot; ${window.escapeHtml(ev.stage_name)} &middot; ${window.escapeHtml(ev.time)}</div>
              </div>
              <a href="${window.escapeHtml(ev.url)}" class="btn btn-outline btn-sm">Open</a>
            </div>
          `;
        }
        const doneBtn = ev.status !== 'completed'
          ? `<form method="POST" action="${window.escapeHtml(toggleUrl)}" style="margin:0;">
               <input type="hidden" name="_csrf_token" value="${window.escapeHtml(calCsrf)}">
               <input type="hidden" name="id" value="${ev.id}">
               <input type="hidden" name="status" value="completed">
               <button type="submit" class="btn btn-success btn-sm">Done</button>
             </form>`
          : `<span class="badge badge-success">Done</span>`;

        return `
          <div class="day-evt-row">
            <div>
              <div style="font-weight:700;font-size:13px;color:var(--text-primary);">${window.escapeHtml(ev.title)}</div>
              <div style="font-size:11.5px;color:${ev.is_overdue ? 'var(--danger)' : 'var(--text-muted)'};">
                ${ev.is_overdue ? 'Overdue &middot; ' : ''}${window.escapeHtml(ev.time)} &middot; ${window.escapeHtml(ev.owner)}
              </div>
            </div>
            ${doneBtn}
          </div>
        `;
      }).join('');
    }

    calBackdrop.classList.add('open');
  }

  function closeCalModal() {
    calBackdrop.classList.remove('open');
  }

  calBackdrop?.addEventListener('click', (e) => {
    if (e.target === calBackdrop) closeCalModal();
  });
</script>
@endsection
