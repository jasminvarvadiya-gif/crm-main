@extends('layouts.app')

@section('heading', 'My Personal Profile')

@section('styles')
<style>
  /* ---- Unique Geometric Profile Hero ---- */
  .profile-hero {
    border-radius: 18px;
    overflow: hidden;
    border: 1px solid var(--border);
    background: var(--bg-surface);
    margin-bottom: 18px;
    box-shadow: var(--shadow-sm);
  }
  .profile-cover {
    height: 132px;
    position: relative;
    overflow: hidden;
    background:
      radial-gradient(circle at 86% 24%, rgba(255, 255, 255, 0.22) 0%, transparent 38%),
      radial-gradient(circle at 12% 90%, rgba(255, 255, 255, 0.14) 0%, transparent 45%),
      linear-gradient(125deg, var(--primary, #0f4c45) 0%, var(--accent, #10b981) 100%);
  }
  .profile-cover::before {
    content: '';
    position: absolute;
    inset: 0;
    background-image:
      linear-gradient(rgba(255,255,255,0.08) 1px, transparent 1px),
      linear-gradient(90deg, rgba(255,255,255,0.08) 1px, transparent 1px);
    background-size: 28px 28px;
    pointer-events: none;
  }
  .cover-admin   { background-image: radial-gradient(circle at 84% 22%, rgba(255,255,255,0.22) 0%, transparent 40%), linear-gradient(125deg, #78350f 0%, var(--primary) 52%, var(--accent) 100%); }
  .cover-manager { background-image: radial-gradient(circle at 84% 22%, rgba(255,255,255,0.22) 0%, transparent 40%), linear-gradient(125deg, #1e3a8a 0%, var(--primary) 52%, var(--accent) 100%); }
  .cover-member  { background-image: radial-gradient(circle at 84% 22%, rgba(255,255,255,0.22) 0%, transparent 40%), linear-gradient(125deg, var(--primary) 0%, var(--accent) 100%); }
  .cover-badge {
    position: absolute; top: 14px; right: 18px; z-index: 2;
    padding: 4px 12px; border-radius: 999px;
    background: rgba(15, 23, 42, 0.28); backdrop-filter: blur(8px);
    border: 1px solid rgba(255, 255, 255, 0.26); color: #fff;
    font-size: 11px; font-weight: 700; letter-spacing: 0.06em; text-transform: uppercase;
  }

  .profile-hero-body {
    padding: 14px 26px 24px;
    display: flex; align-items: flex-start; justify-content: space-between;
    gap: 20px; flex-wrap: wrap; position: relative; z-index: 2;
  }
  .profile-identity { display: flex; align-items: flex-start; gap: 20px; flex-wrap: wrap; }
  .profile-avatar-wrap {
    position: relative; width: 102px; height: 102px; margin-top: -58px;
    border-radius: 24px; border: 4px solid var(--bg-surface);
    box-shadow: 0 10px 24px rgba(15, 23, 42, 0.16);
    background: linear-gradient(135deg, var(--primary), var(--accent));
    display: grid; place-items: center; color: #fff;
    font-size: 32px; font-weight: 800; overflow: hidden; flex-shrink: 0;
  }
  .avatar-online-dot {.
    position: absolute; top: 6px; left: 6px; width: 12px; height: 12px;
    border-radius: 50%; background: #22c55e; border: 2.5px solid #fff;
    box-shadow: 0 0 8px rgba(34, 197, 94, 0.8);
  }
  .avatar-edit-btn {
    position: absolute; right: 4px; bottom: 4px; width: 28px; height: 28px;
    border-radius: 8px; background: rgba(15, 23, 42, 0.78); color: #fff;
    border: 1px solid rgba(255,255,255,0.28); display: grid; place-items: center;
    cursor: pointer; transition: background 0.15s;
  }
  .avatar-edit-btn:hover { background: var(--primary); }
  .profile-name { margin: 0; font-size: 22px; font-weight: 800; letter-spacing: -0.025em; color: var(--text-primary); }
  .profile-meta { font-size: 13px; color: var(--text-muted); margin-top: 3px; }
  .profile-info-pills { display: flex; gap: 8px; flex-wrap: wrap; margin-top: 9px; }
  .info-pill {
    display: inline-flex; align-items: center; gap: 5px;
    padding: 3.5px 10px; border-radius: 999px; font-size: 11.5px; font-weight: 600;
    background: var(--bg-canvas); border: 1px solid var(--border); color: var(--text-secondary);
  }

  /* ---- Interactive Profile Section Tabs ---- */
  .prof-tabs {
    display: flex; gap: 8px; flex-wrap: wrap; padding: 8px;
    background: var(--bg-surface); border: 1px solid var(--border);
    border-radius: 14px; margin-bottom: 20px; box-shadow: var(--shadow-xs);
  }
  .prof-tab {
    display: inline-flex; align-items: center; gap: 7px;
    padding: 9px 15px; border-radius: 10px; border: 1px solid transparent;
    background: transparent; color: var(--text-secondary);
    font-family: inherit; font-size: 13px; font-weight: 600;
    cursor: pointer; transition: all 0.15s ease;
  }
  .prof-tab:hover { background: var(--bg-canvas); color: var(--text-primary); }
  .prof-tab.active {
    background: var(--primary); color: #fff;
    box-shadow: 0 4px 12px var(--accent-glow, rgba(16, 185, 129, 0.25));
  }
  html[data-theme="dark"] .prof-tab.active { color: #0b100f; font-weight: 700; }
  .prof-tab-count {
    font-size: 10.5px; font-weight: 700; padding: 1px 7px; border-radius: 999px;
    background: rgba(128, 128, 128, 0.16);
  }
  .prof-tab.active .prof-tab-count { background: rgba(255, 255, 255, 0.24); color: inherit; }
  .prof-panel { display: none; }
  .prof-panel.active { display: block; animation: crmFadeUp 0.2s ease both; }

  .stat-tile {
    background: var(--bg-surface); border: 1px solid var(--border);
    border-radius: var(--radius-lg); padding: 16px 18px; box-shadow: var(--shadow-xs);
  }
  .stat-label { font-size: 11.5px; font-weight: 600; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.04em; }
  .stat-val { font-size: 24px; font-weight: 800; color: var(--text-primary); margin-top: 6px; font-variant-numeric: tabular-nums; }

  .pref-row {
    display: flex; align-items: center; justify-content: space-between;
    gap: 14px; padding: 14px 0; border-bottom: 1px solid var(--border);
  }
  .pref-row:last-of-type { border-bottom: none; }
  .pref-title { font-weight: 700; font-size: 13.5px; color: var(--text-primary); }
  .pref-desc { font-size: 12px; color: var(--text-muted); margin-top: 2px; }

  .switch { position: relative; display: inline-block; width: 44px; height: 24px; flex-shrink: 0; }
  .switch input { opacity: 0; width: 0; height: 0; }
  .slider { position: absolute; inset: 0; cursor: pointer; background: #cbd5e1; border-radius: 999px; transition: 0.2s; }
  .slider::before {
    content: ''; position: absolute; height: 18px; width: 18px; left: 3px; bottom: 3px;
    background: #fff; border-radius: 50%; transition: 0.2s; box-shadow: 0 1px 3px rgba(0,0,0,0.2);
  }
  .switch input:checked + .slider { background: var(--primary); }
  .switch input:checked + .slider::before { transform: translateX(20px); }

  .prof-timeline { display: flex; flex-direction: column; }
  .prof-tl-item { display: flex; gap: 12px; padding-bottom: 16px; position: relative; }
  .prof-tl-item:not(:last-child)::before {
    content: ''; position: absolute; left: 5px; top: 18px; bottom: 0; width: 1.5px; background: var(--border);
  }
  .prof-tl-item:last-child { padding-bottom: 0; }
  .prof-tl-dot {
    width: 11px; height: 11px; border-radius: 50%; background: var(--accent, var(--primary));
    box-shadow: 0 0 0 3px var(--primary-soft); margin-top: 5px; flex-shrink: 0; z-index: 1;
  }

  .team-chips { display: grid; gap: 10px; }
  .team-chip {
    display: flex; align-items: center; gap: 10px; padding: 10px 12px;
    border-radius: 12px; border: 1px solid var(--border); background: var(--bg-canvas);
  }
</style>
@endsection

@section('content')
  @php
    $avatarUrl = user_avatar_url($user);
    $coverClass = match($user['role']) {
      ROLE_ADMIN   => 'cover-admin',
      ROLE_MANAGER => 'cover-manager',
      default      => 'cover-member',
    };
    $isDark = ($user['theme_mode'] ?? 'light') === 'dark';
  @endphp

  <!-- Hero Profile Card -->
  <div class="profile-hero">
    <div class="profile-cover {{ $coverClass }}">
      <span class="cover-badge">{{ role_label($user['role']) }}</span>
    </div>
    <div class="profile-hero-body">
      <div class="profile-identity">
        <div class="profile-avatar-wrap" id="avatarPreviewBox" style="background: linear-gradient(135deg, {{ $user['avatar_color'] ?? '#0f4c45' }}, var(--accent, #10b981));">
          @if ($avatarUrl)
            <img src="{{ $avatarUrl }}" alt="{{ $user['name'] }}" class="avatar-img" id="avatarPreviewImg">
          @else
            <span id="avatarInitials">{{ strtoupper(substr($user['name'], 0, 2)) }}</span>
          @endif
          <span class="avatar-online-dot" title="Online"></span>
          <label for="avatarFileInput" class="avatar-edit-btn" title="Change Profile Photo">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"/><circle cx="12" cy="13" r="4"/></svg>
          </label>
        </div>

        <div style="padding-top:2px;">
          <h2 class="profile-name">{{ $user['name'] }}</h2>
          <div class="profile-meta">
            <span>{{ $user['job_title'] ?: 'Team Member' }}</span>
            @if (!empty($user['department'])) <span>&middot; {{ $user['department'] }}</span> @endif
          </div>
          <div class="profile-info-pills">
            <span class="info-pill">{{ $user['email'] }}</span>
            @if (!empty($user['location'])) <span class="info-pill">{{ $user['location'] }}</span> @endif
            @if (!empty($user['manager_name'])) <span class="info-pill">Reports to {{ $user['manager_name'] }}</span> @endif
            <span class="info-pill">Last login: {{ format_datetime($user['last_login_at']) }}</span>
          </div>
        </div>
      </div>

      <div style="display:flex;gap:8px;align-items:center;flex-wrap:wrap;">
        <form id="avatarUploadForm" method="POST" action="{{ route_url('profile/avatar') }}" enctype="multipart/form-data">
          @csrf
          <input type="file" id="avatarFileInput" name="avatar" accept="image/jpeg,image/png,image/webp" style="display:none;">
          <button type="button" class="btn btn-outline btn-sm" onclick="document.getElementById('avatarFileInput').click();">Change Photo</button>
        </form>
        @if ($avatarUrl)
          <form method="POST" action="{{ route_url('profile/avatar/remove') }}" onsubmit="return confirm('Remove profile photo?');">
            @csrf
            <button type="submit" class="btn btn-outline btn-sm" style="color:var(--danger);">Remove</button>
          </form>
        @endif
      </div>
    </div>
  </div>

  <!-- Clickable Section Tabs -->
  <nav class="prof-tabs" role="tablist" aria-label="Profile Sections">
    <button type="button" class="prof-tab active" data-tab="overview">Overview &amp; Info</button>
    <button type="button" class="prof-tab" data-tab="activity">
      My Activity <span class="prof-tab-count">{{ count($myActivities ?? []) }}</span>
    </button>
    <button type="button" class="prof-tab" data-tab="appearance">Appearance &amp; Theme</button>
    <button type="button" class="prof-tab" data-tab="security">
      Security &amp; Session <span class="prof-tab-count">{{ count($securityLogs ?? []) }}</span>
    </button>
    @if (!empty($teamMembers))
      <button type="button" class="prof-tab" data-tab="team">
        {{ $user['role'] === ROLE_ADMIN ? 'Directory' : 'My Team' }} <span class="prof-tab-count">{{ count($teamMembers) }}</span>
      </button>
    @endif
  </nav>

  <!-- TAB 1: Overview & Personal Info -->
  <section class="prof-panel active" id="panel-overview">
    <div class="grid grid-4" style="margin-bottom:20px;">
      @if ($user['role'] === ROLE_ADMIN)
        <div class="stat-tile"><div class="stat-label">Active Users</div><div class="stat-val">{{ $stats['total_users'] }}</div></div>
        <div class="stat-tile"><div class="stat-label">Organizations</div><div class="stat-val">{{ $stats['total_companies'] }}</div></div>
        <div class="stat-tile"><div class="stat-label">System Pipeline</div><div class="stat-val">{{ format_money($stats['total_pipeline']) }}</div></div>
        <div class="stat-tile"><div class="stat-label">SQL Backups</div><div class="stat-val">{{ $stats['total_backups'] }}</div></div>
      @elseif ($user['role'] === ROLE_MANAGER)
        <div class="stat-tile"><div class="stat-label">Direct Team Size</div><div class="stat-val">{{ $stats['team_size'] }}</div></div>
        <div class="stat-tile"><div class="stat-label">Team Active Leads</div><div class="stat-val">{{ $stats['team_leads'] }}</div></div>
        <div class="stat-tile"><div class="stat-label">Team Pipeline</div><div class="stat-val">{{ format_money($stats['team_pipeline']) }}</div></div>
        <div class="stat-tile"><div class="stat-label">Team Closed Won</div><div class="stat-val" style="color:var(--success);">{{ format_money($stats['team_won']) }}</div></div>
      @else
        <div class="stat-tile"><div class="stat-label">My Active Leads</div><div class="stat-val">{{ $stats['my_leads'] }}</div></div>
        <div class="stat-tile"><div class="stat-label">My Won Revenue</div><div class="stat-val" style="color:var(--success);">{{ format_money($stats['won_revenue']) }}</div></div>
        <div class="stat-tile"><div class="stat-label">Tasks Completed</div><div class="stat-val">{{ $stats['tasks_done'] }}</div></div>
        <div class="stat-tile"><div class="stat-label">Activities Logged</div><div class="stat-val">{{ $stats['my_activities'] }}</div></div>
      @endif
    </div>

    <div class="card">
      <div class="card-header"><h3 class="card-title">Personal Information</h3></div>
      <div class="card-body">
        <form method="POST" action="{{ route_url('profile/update') }}">
          @csrf
          <div class="form-grid">
            <div class="form-group">
              <label class="form-label">Full Name *</label>
              <input type="text" name="name" class="form-control" required value="{{ $user['name'] }}">
            </div>
            <div class="form-group">
              <label class="form-label">Job Title</label>
              <input type="text" name="job_title" class="form-control" value="{{ $user['job_title'] ?? '' }}">
            </div>
            <div class="form-group">
              <label class="form-label">Phone</label>
              <input type="text" name="phone" class="form-control" value="{{ $user['phone'] ?? '' }}">
            </div>
            <div class="form-group">
              <label class="form-label">Department</label>
              <input type="text" name="department" class="form-control" value="{{ $user['department'] ?? '' }}" placeholder="e.g. Enterprise Sales">
            </div>
            <div class="form-group">
              <label class="form-label">Location</label>
              <input type="text" name="location" class="form-control" value="{{ $user['location'] ?? '' }}" placeholder="e.g. Mumbai, India">
            </div>
            <div class="form-group">
              <label class="form-label">Accent Badge Color</label>
              <input type="color" name="avatar_color" class="form-control" style="height:40px;padding:4px;" value="{{ $user['avatar_color'] ?? '#0f4c45' }}">
            </div>
            <div class="form-group full">
              <label class="form-label">About / Bio</label>
              <textarea name="bio" class="form-control" rows="3" placeholder="Tell your team a bit about your role and focus...">{{ $user['bio'] ?? '' }}</textarea>
            </div>
          </div>
          <button type="submit" class="btn btn-primary">Save Personal Info</button>
        </form>
      </div>
    </div>
  </section>

  <!-- TAB 2: My CRM Activity Timeline -->
  <section class="prof-panel" id="panel-activity">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">My Recent CRM Activity</h3>
        <a href="{{ route_url('activities') }}" class="btn btn-outline btn-sm">Open Full Timeline</a>
      </div>
      <div class="card-body">
        @if (empty($myActivities))
          <p style="color:var(--text-muted);margin:0;">No CRM activities logged under your account yet.</p>
        @else
          <div class="prof-timeline">
            @foreach ($myActivities as $act)
              @php
                $targetUrl = match($act['related_type']) {
                  'lead'    => route_url('leads/show', ['id' => $act['related_id']]),
                  'contact' => route_url('contacts/show', ['id' => $act['related_id']]),
                  'company' => route_url('companies/show', ['id' => $act['related_id']]),
                  'deal'    => route_url('deals/show', ['id' => $act['related_id']]),
                  default   => route_url('activities'),
                };
              @endphp
              <div class="prof-tl-item">
                <div class="prof-tl-dot"></div>
                <div style="flex:1;">
                  <div style="display:flex;justify-content:space-between;gap:8px;flex-wrap:wrap;align-items:center;">
                    <a href="{{ $targetUrl }}" style="font-weight:700;color:var(--text-primary);">{{ $act['subject'] }}</a>
                    <div style="display:flex;gap:6px;">
                      <span class="badge badge-info">{{ ucfirst($act['related_type']) }} #{{ $act['related_id'] }}</span>
                      <span class="badge badge-gray">{{ ucfirst(str_replace('_', ' ', $act['activity_type'])) }}</span>
                    </div>
                  </div>
                  @if (!empty($act['description']))
                    <div style="color:var(--text-secondary);font-size:13px;margin:4px 0;">{{ $act['description'] }}</div>
                  @endif
                  <div style="font-size:11.5px;color:var(--text-muted);">
                    {{ format_datetime($act['created_at']) }} ({{ time_ago($act['created_at']) }})
                    @if (!empty($act['outcome'])) &middot; Outcome: <em>{{ $act['outcome'] }}</em> @endif
                  </div>
                </div>
              </div>
            @endforeach
          </div>
        @endif
      </div>
    </div>
  </section>

  <!-- TAB 3: Appearance, Personal Color Theme & Notifications -->
  <section class="prof-panel" id="panel-appearance">
    <div class="card">
      <div class="card-header"><h3 class="card-title">Appearance &amp; Notification Controls</h3></div>
      <div class="card-body">
        <form method="POST" action="{{ route_url('profile/preferences') }}" id="prefForm">
          @csrf
          <input type="hidden" name="theme_mode" id="themeModeInput" value="{{ $isDark ? 'dark' : 'light' }}">

          <div class="pref-row">
            <div>
              <div class="pref-title">Night Mode (Dark Theme)</div>
              <div class="pref-desc">Switch between crisp Light Mode and eye-friendly Dark Mode across the CRM.</div>
            </div>
            <label class="switch">
              <input type="checkbox" id="profileThemeSwitch" {{ $isDark ? 'checked' : '' }}>
              <span class="slider"></span>
            </label>
          </div>

          <div class="pref-row" style="flex-direction:column;align-items:stretch;gap:10px;">
            <div>
              <div class="pref-title">My Personal Color Theme</div>
              <div class="pref-desc">Applies <strong>only to your account</strong> — other users keep their own chosen color.</div>
            </div>
            @php
              $myColor = $user['theme_color'] ?? 'auto';
              $myHex   = $user['custom_color'] ?? '#0f4c45';
              $swatches = [
                'auto'    => ['Default', 'linear-gradient(135deg,#f59e0b,#0ea5e9,#10b981)'],
                'emerald' => ['Emerald', '#0f4c45'],
                'indigo'  => ['Indigo', '#4f46e5'],
                'ocean'   => ['Ocean', '#1d4ed8'],
                'amber'   => ['Amber', '#b45309'],
                'rose'    => ['Rose', '#be123c'],
                'violet'  => ['Violet', '#6d28d9'],
                'custom'  => ['Custom', $myHex],
              ];
            @endphp
            <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(120px,1fr));gap:8px;">
              @foreach ($swatches as $sk => $sv)
                <label class="theme-swatch-opt" style="display:flex;align-items:center;gap:7px;padding:8px 10px;border:1.5px solid {{ $myColor === $sk ? 'var(--primary)' : 'var(--border)' }};border-radius:9px;cursor:pointer;background:{{ $myColor === $sk ? 'var(--primary-soft)' : 'var(--bg-canvas)' }};font-size:12px;font-weight:600;">
                  <input type="radio" name="theme_color" value="{{ $sk }}" class="personal-color-radio" {{ $myColor === $sk ? 'checked' : '' }} style="margin:0;">
                  <span style="width:13px;height:13px;border-radius:4px;background:{{ $sv[1] }};flex-shrink:0;"></span>
                  <span>{{ $sv[0] }}</span>
                </label>
              @endforeach
            </div>
            <div style="display:flex;align-items:center;gap:10px;">
              <span style="font-size:12px;color:var(--text-muted);font-weight:600;">Custom Color:</span>
              <input type="color" name="custom_color" id="personalCustomHex" value="{{ $myHex }}" style="height:32px;width:44px;border:1px solid var(--border);border-radius:6px;cursor:pointer;">
            </div>
          </div>

          <div class="pref-row">
            <div>
              <div class="pref-title">Email Notifications</div>
              <div class="pref-desc">Receive alerts when leads or deals are assigned to you.</div>
            </div>
            <label class="switch">
              <input type="checkbox" name="notify_email" value="1" {{ !empty($user['notify_email']) ? 'checked' : '' }}>
              <span class="slider"></span>
            </label>
          </div>

          <div class="pref-row">
            <div>
              <div class="pref-title">Follow-Up Task Reminders</div>
              <div class="pref-desc">Highlight upcoming and overdue scheduled calls &amp; follow-ups.</div>
            </div>
            <label class="switch">
              <input type="checkbox" name="notify_tasks" value="1" {{ !empty($user['notify_tasks']) ? 'checked' : '' }}>
              <span class="slider"></span>
            </label>
          </div>

          <div style="margin-top:14px;">
            <button type="submit" class="btn btn-primary btn-sm">Save Preferences</button>
          </div>
        </form>
      </div>
    </div>
  </section>

  <!-- TAB 4: Security, Password & Active Session -->
  <section class="prof-panel" id="panel-security">
    <div class="grid grid-2">
      <div class="card">
        <div class="card-header"><h3 class="card-title">Password &amp; Security</h3></div>
        <div class="card-body">
          <form method="POST" action="{{ route_url('profile/password') }}">
            @csrf
            <div class="form-group">
              <label class="form-label">Current Password</label>
              <input type="password" name="current_password" class="form-control" required>
            </div>
            <div class="form-grid">
              <div class="form-group">
                <label class="form-label">New Password (min 6)</label>
                <input type="password" name="new_password" class="form-control" required minlength="6">
              </div>
              <div class="form-group">
                <label class="form-label">Confirm New Password</label>
                <input type="password" name="confirm_password" class="form-control" required minlength="6">
              </div>
            </div>
            <button type="submit" class="btn btn-outline">Update Password</button>
          </form>
        </div>
      </div>

      <div class="card">
        <div class="card-header">
          <h3 class="card-title">Active Session &amp; Cookie</h3>
          <span class="badge badge-success">Protected</span>
        </div>
        <div class="card-body" style="font-size:13px;">
          <div style="display:grid;gap:8px;">
            <div style="display:flex;justify-content:space-between;gap:10px;">
              <span style="color:var(--text-muted);">Cookie Name</span>
              <strong><code>{{ $sessionInfo['cookie_name'] }}</code></strong>
            </div>
            <div style="display:flex;justify-content:space-between;gap:10px;">
              <span style="color:var(--text-muted);">Session ID</span>
              <strong>{{ $sessionInfo['masked_sid'] }}</strong>
            </div>
            <div style="display:flex;justify-content:space-between;gap:10px;">
              <span style="color:var(--text-muted);">Security Flags</span>
              <span>
                <span class="badge badge-primary">HttpOnly</span>
                <span class="badge badge-info">SameSite={{ $sessionInfo['samesite'] }}</span>
                <span class="badge badge-{{ $sessionInfo['secure'] ? 'success' : 'gray' }}">{{ $sessionInfo['secure'] ? 'Secure' : 'HTTP Local' }}</span>
              </span>
            </div>
            <div style="display:flex;justify-content:space-between;gap:10px;">
              <span style="color:var(--text-muted);">Started</span>
              <strong>{{ $sessionInfo['started_at'] }}</strong>
            </div>
            <div style="display:flex;justify-content:space-between;gap:10px;">
              <span style="color:var(--text-muted);">Idle Timeout</span>
              <strong>{{ $sessionInfo['expires_in_mins'] }}m left ({{ $sessionInfo['timeout_minutes'] }}m limit)</strong>
            </div>
            <div style="display:flex;justify-content:space-between;gap:10px;">
              <span style="color:var(--text-muted);">IP Address</span>
              <strong>{{ $sessionInfo['ip_address'] }}</strong>
            </div>
          </div>
          <div style="margin-top:14px;padding-top:12px;border-top:1px solid var(--border);display:flex;justify-content:flex-end;">
            <a href="{{ route_url('logout') }}" class="btn btn-outline btn-sm" style="color:var(--danger);">End Session &amp; Sign Out</a>
          </div>
        </div>
      </div>
    </div>

    <div class="card">
      <div class="card-header"><h3 class="card-title">Recent Security &amp; Login Activity</h3></div>
      <div class="table-wrap">
        <table class="crm-table">
          <thead><tr><th>Event</th><th>Details</th><th>IP</th><th>When</th></tr></thead>
          <tbody>
            @if (empty($securityLogs))
              <tr><td colspan="4" style="color:var(--text-muted);">No security events yet.</td></tr>
            @else
              @foreach ($securityLogs as $log)
                <tr>
                  <td>
                    <span class="badge badge-{{ str_contains($log['event_type'], 'fail') || str_contains($log['event_type'], 'hijack') ? 'danger' : 'success' }}">
                      {{ str_replace('_', ' ', ucfirst($log['event_type'])) }}
                    </span>
                  </td>
                  <td>{{ $log['details'] ?: '—' }}</td>
                  <td>{{ $log['ip_address'] ?: '—' }}</td>
                  <td>{{ format_datetime($log['created_at']) }}</td>
                </tr>
              @endforeach
            @endif
          </tbody>
        </table>
      </div>
    </div>
  </section>

  <!-- TAB 5: Team / Organization Directory -->
  @if (!empty($teamMembers))
    <section class="prof-panel" id="panel-team">
      <div class="card">
        <div class="card-header">
          <h3 class="card-title">{{ $user['role'] === ROLE_ADMIN ? 'Organization Directory' : 'My Team Members' }}</h3>
          <span class="badge badge-primary">{{ count($teamMembers) }}</span>
        </div>
        <div class="card-body">
          <div class="team-chips" style="grid-template-columns:repeat(auto-fill,minmax(260px,1fr));">
            @foreach ($teamMembers as $tm)
              @php $tmAvatar = user_avatar_url($tm); @endphp
              <div class="team-chip">
                <div class="avatar" style="background: {{ $tm['avatar_color'] ?? '#0f4c45' }}; overflow:hidden;">
                  @if ($tmAvatar)
                    <img src="{{ $tmAvatar }}" alt="{{ $tm['name'] }}" class="avatar-img">
                  @else
                    {{ strtoupper(substr($tm['name'], 0, 2)) }}
                  @endif
                </div>
                <div style="min-width:0;flex:1;">
                  <div style="font-weight:700;font-size:13px;color:var(--text-primary);">{{ $tm['name'] }}</div>
                  <div style="font-size:11.5px;color:var(--text-muted);">{{ $tm['job_title'] ?: role_label($tm['role']) }}</div>
                </div>
                <a href="{{ route_url('chat', ['user' => $tm['id']]) }}" class="btn btn-outline btn-sm" style="padding:4px 9px;font-size:11.5px;">Chat</a>
              </div>
            @endforeach
          </div>
        </div>
      </div>
    </section>
  @endif
@endsection

@section('scripts')
<script>
  document.addEventListener('DOMContentLoaded', () => {
    // Interactive Profile Section Tabs (persisted in URL hash)
    const tabBtns = document.querySelectorAll('.prof-tab[data-tab]');
    const activateTab = (name) => {
      const targetPanel = document.getElementById(`panel-${name}`);
      if (!targetPanel) return;
      tabBtns.forEach((b) => b.classList.toggle('active', b.dataset.tab === name));
      document.querySelectorAll('.prof-panel').forEach((p) => p.classList.toggle('active', p === targetPanel));
      if (history.replaceState) history.replaceState(null, '', `#${name}`);
    };
    tabBtns.forEach((btn) => {
      btn.addEventListener('click', () => activateTab(btn.dataset.tab));
    });
    const hashTab = window.location.hash.replace('#', '');
    if (hashTab && document.getElementById(`panel-${hashTab}`)) {
      activateTab(hashTab);
    }

    // Live Night Mode preview toggle
    const sw = document.getElementById('profileThemeSwitch');
    const modeInput = document.getElementById('themeModeInput');
    if (sw && modeInput) {
      sw.addEventListener('change', () => {
        const next = sw.checked ? 'dark' : 'light';
        modeInput.value = next;
        document.documentElement.setAttribute('data-theme', next);
        if (window.syncThemeIcons) window.syncThemeIcons();
      });
    }

    // Live Personal Color Theme preview
    document.querySelectorAll('.personal-color-radio').forEach((radio) => {
      radio.addEventListener('change', () => {
        const val = radio.value;
        document.documentElement.setAttribute('data-project-theme', val === 'auto' ? 'role' : val);
        if (val === 'custom') {
          const hex = document.getElementById('personalCustomHex')?.value || '#0f4c45';
          const root = document.documentElement.style;
          root.setProperty('--primary', hex);
          root.setProperty('--primary-hover', hex);
          root.setProperty('--accent', hex);
          root.setProperty('--primary-soft', hex + '1a');
          root.setProperty('--primary-border', hex + '55');
          root.setProperty('--accent-glow', hex + '33');
        } else {
          ['--primary','--primary-hover','--accent','--primary-soft','--primary-border','--accent-glow']
            .forEach((p) => document.documentElement.style.removeProperty(p));
        }
      });
    });
    const customHex = document.getElementById('personalCustomHex');
    if (customHex) {
      customHex.addEventListener('input', () => {
        const customRadio = document.querySelector('.personal-color-radio[value="custom"]');
        if (customRadio) customRadio.checked = true;
        document.documentElement.setAttribute('data-project-theme', 'custom');
        const hex = customHex.value;
        const root = document.documentElement.style;
        root.setProperty('--primary', hex);
        root.setProperty('--primary-hover', hex);
        root.setProperty('--accent', hex);
        root.setProperty('--primary-soft', hex + '1a');
        root.setProperty('--primary-border', hex + '55');
        root.setProperty('--accent-glow', hex + '33');
      });
    }

    // Instant preview & upload when user selects a new profile picture
    const fileInput = document.getElementById('avatarFileInput');
    const form = document.getElementById('avatarUploadForm');
    if (fileInput && form) {
      fileInput.addEventListener('change', () => {
        if (!fileInput.files || !fileInput.files[0]) return;
        const reader = new FileReader();
        reader.onload = (e) => {
          const box = document.getElementById('avatarPreviewBox');
          const existingImg = document.getElementById('avatarPreviewImg');
          const initials = document.getElementById('avatarInitials');
          if (existingImg) {
            existingImg.src = e.target.result;
          } else if (box) {
            if (initials) initials.remove();
            const img = document.createElement('img');
            img.src = e.target.result;
            img.className = 'avatar-img';
            box.prepend(img);
          }
          form.submit();
        };
        reader.readAsDataURL(fileInput.files[0]);
      });
    }
  });
</script>
@endsection
