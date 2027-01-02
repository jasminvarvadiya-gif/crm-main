@extends('layouts.app')

@section('heading', 'Tasks & Follow-Ups')

@section('styles')
<style>
  /* =====================================================================
     Tasks & Follow-Ups — Modern Productivity Hub (Linear / Things Style)
     Pure CSS + Inline SVG + Vanilla JS · Light (Warm White) & Dark Native
     ===================================================================== */
  @keyframes tkFadeUp {
    from { opacity: 0; transform: translateY(10px); }
    to { opacity: 1; transform: translateY(0); }
  }
  .tk-wrap {
    display: grid;
    gap: 16px;
    color: var(--text-primary);
  }
  .tk-wrap > *, .tk-grid > * { min-width: 0; }

  /* ---- 1. Compact KPI Summary Ribbon ---- */
  .tk-stats {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 12px;
  }
  .tk-stat {
    background: var(--bg-surface);
    border: 1px solid var(--border);
    border-radius: 15px;
    padding: 15px 16px;
    display: flex;
    align-items: center;
    gap: 13px;
    box-shadow: var(--shadow-xs);
    transition: border-color 0.18s ease, transform 0.18s ease, box-shadow 0.18s ease;
    animation: tkFadeUp 0.38s cubic-bezier(0.22, 1, 0.36, 1) both;
  }
  .tk-stat:nth-child(1) { animation-delay: 0.03s; }
  .tk-stat:nth-child(2) { animation-delay: 0.08s; }
  .tk-stat:nth-child(3) { animation-delay: 0.13s; }
  .tk-stat:nth-child(4) { animation-delay: 0.18s; }
  .tk-stat:hover {
    border-color: var(--ts-col, var(--border-strong));
    transform: translateY(-2px);
    box-shadow: var(--shadow-sm);
  }
  .tk-stat-ico {
    width: 40px;
    height: 40px;
    border-radius: 11px;
    display: grid;
    place-items: center;
    background: var(--ts-soft, var(--bg-subtle));
    color: var(--ts-col, var(--text-secondary));
    flex-shrink: 0;
  }
  .tk-stat-lbl {
    font-size: 11.5px;
    font-weight: 800;
    letter-spacing: 0.05em;
    text-transform: uppercase;
    color: var(--text-muted);
  }
  .tk-stat-val {
    font-size: 22px;
    font-weight: 800;
    line-height: 1.15;
    font-variant-numeric: tabular-nums;
    color: var(--text-primary);
    margin-top: 1px;
  }

  /* ---- 2. Main Asymmetric Split ---- */
  .tk-grid {
    display: grid;
    grid-template-columns: minmax(0, 1.55fr) 365px;
    gap: 18px;
    align-items: start;
  }

  /* ---- 3. Left Queue Panel ---- */
  .tk-queue-card {
    background: var(--bg-surface);
    border: 1px solid var(--border);
    border-radius: 18px;
    box-shadow: var(--shadow-xs);
    overflow: hidden;
  }
  .tk-toolbar {
    padding: 14px 16px;
    border-bottom: 1px solid var(--border);
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    flex-wrap: wrap;
  }
  .tk-tabs {
    display: inline-flex;
    gap: 3px;
    padding: 3px;
    border-radius: 11px;
    background: var(--bg-canvas);
    border: 1px solid var(--border);
    flex-wrap: wrap;
  }
  .tk-tab {
    border: 0;
    background: transparent;
    padding: 6px 12px;
    border-radius: 8px;
    font-family: inherit;
    font-size: 13px;
    font-weight: 700;
    color: var(--text-muted);
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    transition: all 0.14s ease;
  }
  .tk-tab:hover { color: var(--text-primary); }
  .tk-tab.active {
    background: var(--bg-surface);
    color: var(--text-primary);
    box-shadow: var(--shadow-xs);
  }
  .tk-cnt {
    font-size: 10.5px;
    padding: 1px 6px;
    border-radius: 999px;
    background: var(--bg-subtle);
    color: var(--text-secondary);
    font-variant-numeric: tabular-nums;
  }
  .tk-tab.active .tk-cnt {
    background: var(--primary-soft);
    color: var(--primary);
  }

  .tk-filters-row {
    padding: 10px 16px;
    border-bottom: 1px solid var(--border);
    display: flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
    background: var(--bg-canvas);
  }
  .tk-search {
    flex: 1;
    min-width: 170px;
    position: relative;
  }
  .tk-search svg {
    position: absolute;
    left: 11px;
    top: 50%;
    transform: translateY(-50%);
    color: var(--text-muted);
    pointer-events: none;
  }
  .tk-search input {
    width: 100%;
    padding: 7px 12px 7px 32px;
    border-radius: 999px;
    border: 1px solid var(--border-strong);
    background: var(--bg-surface);
    color: var(--text-primary);
    font-family: inherit;
    font-size: 12.5px;
  }
  .tk-search input:focus {
    outline: none;
    border-color: var(--primary);
    box-shadow: 0 0 0 3px var(--primary-soft);
  }

  /* ---- 4. Tactile Task Cards ---- */
  .tk-list {
    padding: 12px 14px;
    display: grid;
    gap: 10px;
  }
  .tk-item {
    display: flex;
    align-items: flex-start;
    gap: 13px;
    padding: 14px 15px;
    border-radius: 14px;
    background: var(--bg-canvas);
    border: 1px solid var(--border);
    border-left: 3.5px solid var(--p-col, var(--border-strong));
    transition: border-color 0.15s ease, transform 0.15s ease, box-shadow 0.15s ease;
  }
  .tk-item:hover {
    background: var(--bg-surface);
    box-shadow: var(--shadow-xs);
    transform: translateX(2px);
  }
  .tk-item.done {
    opacity: 0.68;
    --p-col: #10b981;
  }
  .tk-item.done .tk-item-title {
    text-decoration: line-through;
    color: var(--text-muted);
  }
  .tk-item.overdue {
    --p-col: #e11d48;
  }

  /* Circular Check Button */
  .tk-check {
    width: 24px;
    height: 24px;
    border-radius: 50%;
    border: 2px solid var(--border-strong);
    background: var(--bg-surface);
    display: grid;
    place-items: center;
    cursor: pointer;
    flex-shrink: 0;
    margin-top: 1px;
    color: transparent;
    transition: all 0.16s ease;
  }
  .tk-check:hover {
    border-color: #10b981;
    background: var(--success-soft);
    color: #10b981;
  }
  .tk-check.checked {
    border-color: #10b981;
    background: #10b981;
    color: #ffffff;
  }

  .tk-item-body {
    flex: 1;
    min-width: 0;
  }
  .tk-item-top {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 10px;
  }
  .tk-item-title {
    font-size: 13.5px;
    font-weight: 700;
    color: var(--text-primary);
    line-height: 1.35;
    word-break: break-word;
  }
  .tk-item-desc {
    font-size: 12px;
    color: var(--text-muted);
    margin: 4px 0 0;
    line-height: 1.45;
    word-break: break-word;
  }
  .tk-meta {
    display: flex;
    align-items: center;
    gap: 7px;
    flex-wrap: wrap;
    margin-top: 10px;
  }
  .tk-chip {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 3.5px 10px;
    border-radius: 999px;
    font-size: 12px;
    font-weight: 700;
    background: var(--bg-surface);
    border: 1px solid var(--border);
    color: var(--text-secondary);
    white-space: nowrap;
  }
  .tk-chip.overdue {
    background: var(--danger-soft);
    color: var(--danger-text);
    border-color: transparent;
  }
  .tk-chip.today {
    background: var(--warning-soft);
    color: var(--warning-text);
    border-color: transparent;
  }
  .tk-chip.done {
    background: var(--success-soft);
    color: var(--success-text);
    border-color: transparent;
  }
  .tk-chip.urgent {
    background: var(--danger-soft);
    color: var(--danger-text);
    border-color: transparent;
  }
  .tk-chip.high {
    background: var(--warning-soft);
    color: var(--warning-text);
    border-color: transparent;
  }
  .tk-chip.medium {
    background: var(--info-soft);
    color: var(--info-text);
    border-color: transparent;
  }

  .tk-actions {
    display: flex;
    align-items: center;
    gap: 5px;
    flex-shrink: 0;
  }
  .tk-icon-btn {
    width: 28px;
    height: 28px;
    border-radius: 8px;
    border: 1px solid transparent;
    background: transparent;
    color: var(--text-muted);
    display: grid;
    place-items: center;
    cursor: pointer;
    transition: all 0.14s ease;
  }
  .tk-icon-btn:hover {
    background: var(--danger-soft);
    color: var(--danger);
    border-color: transparent;
  }

  .tk-empty {
    text-align: center;
    padding: 40px 20px;
    color: var(--text-muted);
    font-size: 13px;
  }

  /* ---- 5. Sticky Right Composer Card ---- */
  .tk-composer {
    position: sticky;
    top: 82px;
    background: var(--bg-surface);
    border: 1px solid var(--border);
    border-radius: 18px;
    box-shadow: var(--shadow-sm);
    overflow: hidden;
  }
  .tk-comp-head {
    padding: 15px 18px;
    border-bottom: 1px solid var(--border);
    background:
      radial-gradient(circle at 95% 0%, var(--primary-soft) 0%, transparent 55%),
      var(--bg-surface);
  }
  .tk-comp-title {
    margin: 0;
    font-size: 14.5px;
    font-weight: 800;
    letter-spacing: -0.015em;
    color: var(--text-primary);
  }
  .tk-comp-sub {
    font-size: 11.5px;
    color: var(--text-muted);
    margin-top: 2px;
  }
  .tk-comp-body {
    padding: 16px 18px 18px;
    display: grid;
    gap: 13px;
  }
  .tk-pill-grid {
    display: flex;
    flex-wrap: wrap;
    gap: 6px;
  }
  .tk-pick-btn {
    border: 1px solid var(--border);
    background: var(--bg-canvas);
    color: var(--text-secondary);
    border-radius: 999px;
    padding: 6px 12px;
    font-family: inherit;
    font-size: 12.5px;
    font-weight: 700;
    cursor: pointer;
    transition: all 0.14s ease;
  }
  .tk-pick-btn:hover {
    border-color: var(--border-strong);
    color: var(--text-primary);
  }
  .tk-pick-btn.active {
    background: var(--primary);
    border-color: var(--primary);
    color: #ffffff;
  }
  html[data-theme="dark"] .tk-pick-btn.active {
    color: #0b100f;
  }

  .tk-presets {
    display: flex;
    gap: 6px;
    flex-wrap: wrap;
    margin-top: 6px;
  }
  .tk-preset-btn {
    border: 1px dashed var(--border-strong);
    background: transparent;
    color: var(--text-muted);
    border-radius: 8px;
    padding: 4px 10px;
    font-family: inherit;
    font-size: 12px;
    font-weight: 700;
    cursor: pointer;
    transition: all 0.14s ease;
  }
  .tk-preset-btn:hover {
    border-color: var(--primary);
    color: var(--primary);
    background: var(--primary-soft);
  }

  .tk-mobile-new-btn { display: none; }
  @media (max-width: 1120px) {
    .tk-grid { grid-template-columns: 1fr; }
    .tk-composer { position: static; }
    .tk-mobile-new-btn { display: inline-flex; }
  }
  @media (max-width: 820px) {
    .tk-stats { grid-template-columns: repeat(2, minmax(0, 1fr)); }
  }
  @media (max-width: 520px) {
    .tk-stats { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 8px; }
    .tk-stat { padding: 12px; gap: 10px; }
    .tk-stat-val { font-size: 19px; }
    .tk-search { min-width: 100%; }
    .tk-item { padding: 12px; }
  }
</style>
@endsection

@section('content')
  @php
    $allTasks    = $tasks ?? [];
    $nowTs       = time();
    $todayStr    = date('Y-m-d');
    $cntTotal    = count($allTasks);
    $cntOverdue  = 0;
    $cntToday    = 0;
    $cntDone     = 0;
    $cntUpcoming = 0;

    foreach ($allTasks as $tk) {
        $st = $tk['status'] ?? 'pending';
        $dueTs = strtotime((string)($tk['due_date'] ?? ''));
        $dueDay = $dueTs ? date('Y-m-d', $dueTs) : '';
        if ($st === 'completed') {
            $cntDone++;
        } elseif ($st !== 'cancelled') {
            if ($dueTs && $dueTs < $nowTs) {
                $cntOverdue++;
            } elseif ($dueDay === $todayStr) {
                $cntToday++;
            } else {
                $cntUpcoming++;
            }
        }
    }
  @endphp

  <div class="tk-wrap">
    <!-- 1. Summary KPI Ribbon -->
    <div class="tk-stats">
      <div class="tk-stat" style="--ts-col:var(--primary);--ts-soft:var(--primary-soft);">
        <div class="tk-stat-ico">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
        </div>
        <div>
          <div class="tk-stat-lbl">Total Tasks</div>
          <div class="tk-stat-val">{{ $cntTotal }}</div>
        </div>
      </div>

      <div class="tk-stat" style="--ts-col:#e11d48;--ts-soft:var(--danger-soft);">
        <div class="tk-stat-ico">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
        </div>
        <div>
          <div class="tk-stat-lbl">Overdue</div>
          <div class="tk-stat-val" style="color:{{ $cntOverdue > 0 ? 'var(--danger)' : 'var(--text-primary)' }};">{{ $cntOverdue }}</div>
        </div>
      </div>

      <div class="tk-stat" style="--ts-col:#d97706;--ts-soft:var(--warning-soft);">
        <div class="tk-stat-ico">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
        </div>
        <div>
          <div class="tk-stat-lbl">Due Today</div>
          <div class="tk-stat-val">{{ $cntToday }}</div>
        </div>
      </div>

      <div class="tk-stat" style="--ts-col:#059669;--ts-soft:var(--success-soft);">
        <div class="tk-stat-ico">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
        </div>
        <div>
          <div class="tk-stat-lbl">Completed</div>
          <div class="tk-stat-val" style="color:var(--success);">{{ $cntDone }}</div>
        </div>
      </div>
    </div>

    <!-- 2. Main Split Workspace -->
    <div class="tk-grid">
      <!-- LEFT: Interactive Task Queue -->
      <section class="tk-queue-card">
        <div class="tk-toolbar">
          <div class="tk-tabs" role="tablist" aria-label="Task views">
            <button type="button" class="tk-tab active" data-tk-filter="all">All <span class="tk-cnt">{{ $cntTotal }}</span></button>
            <button type="button" class="tk-tab" data-tk-filter="overdue">Overdue <span class="tk-cnt">{{ $cntOverdue }}</span></button>
            <button type="button" class="tk-tab" data-tk-filter="today">Today <span class="tk-cnt">{{ $cntToday }}</span></button>
            <button type="button" class="tk-tab" data-tk-filter="upcoming">Upcoming <span class="tk-cnt">{{ $cntUpcoming }}</span></button>
            <button type="button" class="tk-tab" data-tk-filter="completed">Done <span class="tk-cnt">{{ $cntDone }}</span></button>
          </div>
          <a href="{{ route_url('calendar') }}" class="btn btn-outline btn-sm" style="border-radius:999px;">Calendar View</a>
        </div>

        <div class="tk-filters-row">
          <div class="tk-search">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
            <input type="search" id="tkSearchInput" placeholder="Search tasks, notes, or assignee..." aria-label="Search tasks">
          </div>
          <select id="tkPriorityFilter" class="form-control" style="width:auto;min-width:130px;padding:6.5px 10px;border-radius:999px;font-size:12px;">
            <option value="">All Priorities</option>
            <option value="urgent">Urgent</option>
            <option value="high">High</option>
            <option value="medium">Medium</option>
            <option value="low">Low</option>
          </select>
        </div>

        <div class="tk-list" id="tkList">
          @if (empty($allTasks))
            <div class="tk-empty">
              <div style="font-size:15px;font-weight:700;color:var(--text-primary);margin-bottom:4px;">No tasks scheduled yet</div>
              Use the panel on the right to schedule your first follow-up.
            </div>
          @else
            @foreach ($allTasks as $t)
              @php
                $st = (string)($t['status'] ?? 'pending');
                $pr = (string)($t['priority'] ?? 'medium');
                $tt = (string)($t['task_type'] ?? 'follow_up');
                $isDone = ($st === 'completed');
                $dueTs = strtotime((string)($t['due_date'] ?? ''));
                $dueDay = $dueTs ? date('Y-m-d', $dueTs) : '';
                $isOverdue = !$isDone && $st !== 'cancelled' && $dueTs && $dueTs < $nowTs;
                $isToday = !$isDone && !$isOverdue && $st !== 'cancelled' && $dueDay === $todayStr;
                $bucket = $isDone ? 'completed' : ($isOverdue ? 'overdue' : ($isToday ? 'today' : 'upcoming'));
                $pCol = $pr === 'urgent' ? '#e11d48' : ($pr === 'high' ? '#d97706' : ($pr === 'medium' ? '#0284c7' : '#64748b'));
                $searchBlob = strtolower(trim(($t['title'] ?? '') . ' ' . ($t['description'] ?? '') . ' ' . ($t['assigned_to_name'] ?? '') . ' ' . $tt));
                $dueClass = $isDone ? 'done' : ($isOverdue ? 'overdue' : ($isToday ? 'today' : ''));
                $duePrefix = $isDone ? 'Completed' : ($isOverdue ? 'Overdue · ' : ($isToday ? 'Today · ' : ''));
                $assigneeName = (string)($t['assigned_to_name'] ?? 'Unassigned');
                $initials = strtoupper(substr($assigneeName, 0, 2));
              @endphp

              <article class="tk-item {{ $isDone ? 'done' : ($isOverdue ? 'overdue' : '') }}"
                style="--p-col:{{ $pCol }};"
                data-bucket="{{ $bucket }}"
                data-priority="{{ $pr }}"
                data-search="{{ $searchBlob }}">

                <form method="POST" action="{{ route_url('tasks/toggle') }}" style="margin:0;">
                  @csrf
                  <input type="hidden" name="id" value="{{ $t['id'] }}">
                  <input type="hidden" name="status" value="{{ $isDone ? 'pending' : 'completed' }}">
                  <button type="submit" class="tk-check {{ $isDone ? 'checked' : '' }}" title="{{ $isDone ? 'Reopen task' : 'Mark as completed' }}" aria-label="{{ $isDone ? 'Reopen task' : 'Complete task' }}">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                  </button>
                </form>

                <div class="tk-item-body">
                  <div class="tk-item-top">
                    <div class="tk-item-title">{{ $t['title'] }}</div>
                    <div class="tk-actions">
                      <form method="POST" action="{{ route_url('tasks/delete') }}" style="margin:0;" onsubmit="return confirm('Delete this task?');">
                        @csrf
                        <input type="hidden" name="id" value="{{ $t['id'] }}">
                        <button type="submit" class="tk-icon-btn" title="Delete task" aria-label="Delete task">
                          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/></svg>
                        </button>
                      </form>
                    </div>
                  </div>

                  @if (!empty($t['description']))
                    <p class="tk-item-desc">{{ $t['description'] }}</p>
                  @endif

                  <div class="tk-meta">
                    <span class="tk-chip {{ $dueClass }}">
                      <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                      {{ $isDone ? 'Done' : ($duePrefix . format_datetime($t['due_date'])) }}
                    </span>
                    <span class="tk-chip">{{ ucfirst(str_replace('_', ' ', $tt)) }}</span>
                    <span class="tk-chip {{ $pr }}">{{ ucfirst($pr) }}</span>
                    <span class="owner-pill" style="margin-left:auto;font-size:11.5px;color:var(--text-secondary);">
                      <span class="mini-avatar" style="width:20px;height:20px;font-size:9px;">{{ $initials }}</span>
                      {{ $assigneeName }}
                    </span>
                  </div>
                </div>
              </article>
            @endforeach
            <div class="tk-empty" id="tkNoMatch" style="display:none;">
              No tasks match your current filter.
            </div>
          @endif
        </div>
      </section>

      <!-- RIGHT: Sticky Schedule Follow-Up Composer -->
      <aside class="tk-composer">
        <div class="tk-comp-head">
          <h3 class="tk-comp-title">Schedule Follow-Up</h3>
          <div class="tk-comp-sub">Plan calls, meetings, proposals, or reminders.</div>
        </div>
        <form method="POST" action="{{ route_url('tasks/store') }}" class="tk-comp-body">
          @csrf
          <div>
            <label class="form-label" for="tkTitle">Task Title *</label>
            <input type="text" id="tkTitle" name="title" class="form-control" required placeholder="e.g. Follow up on revised proposal">
          </div>

          <div>
            <label class="form-label">Type</label>
            <input type="hidden" name="task_type" id="tkTypeInput" value="follow_up">
            <div class="tk-pill-grid" id="tkTypePills">
              @foreach (['follow_up','call','meeting','email','proposal','other'] as $tt)
                <button type="button" class="tk-pick-btn {{ $tt === 'follow_up' ? 'active' : '' }}" data-val="{{ $tt }}">{{ ucfirst(str_replace('_', ' ', $tt)) }}</button>
              @endforeach
            </div>
          </div>

          <div>
            <label class="form-label">Priority</label>
            <input type="hidden" name="priority" id="tkPriorityInput" value="medium">
            <div class="tk-pill-grid" id="tkPriorityPills">
              @foreach (['low','medium','high','urgent'] as $pr)
                <button type="button" class="tk-pick-btn {{ $pr === 'medium' ? 'active' : '' }}" data-val="{{ $pr }}">{{ ucfirst($pr) }}</button>
              @endforeach
            </div>
          </div>

          <div>
            <label class="form-label" for="tkDue">Due Date &amp; Time *</label>
            <input type="datetime-local" id="tkDue" name="due_date" class="form-control" required value="{{ date('Y-m-d\TH:i', strtotime('+1 day')) }}">
            <div class="tk-presets">
              <button type="button" class="tk-preset-btn" data-hours="2">In 2 hrs</button>
              <button type="button" class="tk-preset-btn" data-hours="24">Tomorrow</button>
              <button type="button" class="tk-preset-btn" data-hours="72">In 3 days</button>
              <button type="button" class="tk-preset-btn" data-hours="168">Next week</button>
            </div>
          </div>

          <div>
            <label class="form-label" for="tkAssignee">Assign To</label>
            <select id="tkAssignee" name="assigned_to" class="form-control">
              @foreach ($owners as $own)
                <option value="{{ $own['id'] }}" {{ (int)$user['id'] === (int)$own['id'] ? 'selected' : '' }}>{{ $own['name'] }}</option>
              @endforeach
            </select>
          </div>

          <div>
            <label class="form-label" for="tkDesc">Notes (optional)</label>
            <textarea id="tkDesc" name="description" class="form-control" rows="2" placeholder="Add context or talking points..."></textarea>
          </div>

          <button type="submit" class="btn btn-primary" style="width:100%;border-radius:11px;padding:10px 14px;">+ Schedule Task</button>
        </form>
      </aside>
    </div>
  </div>
@endsection

@section('scripts')
<script>
  (function () {
    // Segmented view tabs + live search + priority filter
    var tabs = document.querySelectorAll('.tk-tab');
    var items = document.querySelectorAll('#tkList .tk-item');
    var searchEl = document.getElementById('tkSearchInput');
    var prioEl = document.getElementById('tkPriorityFilter');
    var noMatch = document.getElementById('tkNoMatch');
    var activeBucket = 'all';

    function applyFilter() {
      var q = searchEl ? searchEl.value.trim().toLowerCase() : '';
      var pr = prioEl ? prioEl.value : '';
      var shown = 0;

      items.forEach(function (el) {
        var bucket = el.getAttribute('data-bucket') || '';
        var itemPr = el.getAttribute('data-priority') || '';
        var hay = el.getAttribute('data-search') || '';
        var ok = (activeBucket === 'all' || bucket === activeBucket)
          && (!pr || itemPr === pr)
          && (!q || hay.indexOf(q) !== -1);
        el.style.display = ok ? '' : 'none';
        if (ok) shown++;
      });

      if (noMatch) {
        noMatch.style.display = (items.length > 0 && shown === 0) ? 'block' : 'none';
      }
    }

    tabs.forEach(function (tab) {
      tab.addEventListener('click', function () {
        activeBucket = tab.getAttribute('data-tk-filter') || 'all';
        tabs.forEach(function (t) { t.classList.toggle('active', t === tab); });
        applyFilter();
      });
    });
    if (searchEl) searchEl.addEventListener('input', applyFilter);
    if (prioEl) prioEl.addEventListener('change', applyFilter);

    // Interactive Type & Priority pill pickers in composer
    function bindPicker(groupId, inputId) {
      var group = document.getElementById(groupId);
      var input = document.getElementById(inputId);
      if (!group || !input) return;
      var btns = group.querySelectorAll('.tk-pick-btn');
      btns.forEach(function (btn) {
        btn.addEventListener('click', function () {
          input.value = btn.getAttribute('data-val') || '';
          btns.forEach(function (b) { b.classList.toggle('active', b === btn); });
        });
      });
    }
    bindPicker('tkTypePills', 'tkTypeInput');
    bindPicker('tkPriorityPills', 'tkPriorityInput');

    // Quick due-date presets
    var dueInput = document.getElementById('tkDue');
    document.querySelectorAll('.tk-preset-btn').forEach(function (btn) {
      btn.addEventListener('click', function () {
        if (!dueInput) return;
        var hours = parseInt(btn.getAttribute('data-hours') || '24', 10);
        var d = new Date(Date.now() + hours * 3600 * 1000);
        var pad = function (n) { return String(n).padStart(2, '0'); };
        dueInput.value = d.getFullYear() + '-' + pad(d.getMonth() + 1) + '-' + pad(d.getDate()) + 'T' + pad(d.getHours()) + ':' + pad(d.getMinutes());
      });
    });
  })();
</script>
@endsection
