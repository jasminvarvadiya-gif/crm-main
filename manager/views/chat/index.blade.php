@extends('layouts.app')

@section('heading', 'Team Chat')

@section('styles')
<style>
  @media (min-width: 821px) {
    html, body {
      height: 100dvh;
      overflow: hidden;
    }
    .crm-shell,
    .crm-main {
      height: 100dvh;
      overflow: hidden;
    }
    .crm-content {
      flex: 1;
      display: flex;
      flex-direction: column;
      padding: 12px 22px 6px;
      min-height: 0;
      overflow: hidden;
    }
    .crm-footer {
      padding: 6px 22px 8px;
      margin-top: 0;
      flex-shrink: 0;
    }
    .chat-shell {
      display: grid;
      grid-template-columns: 288px minmax(0, 1fr);
      gap: 14px;
      flex: 1;
      height: 100%;
      min-height: 0;
      overflow: hidden;
      align-items: stretch;
    }
  }
  .chat-shell {
    display: grid;
    grid-template-columns: 288px minmax(0, 1fr);
    gap: 14px;
    min-height: 0;
    align-items: stretch;
  }
  .chat-roster {
    background: var(--bg-surface);
    border: 1px solid var(--border);
    border-radius: var(--radius-lg);
    display: flex;
    flex-direction: column;
    overflow: hidden;
    min-height: 0;
  }
  .roster-head {
    padding: 13px 14px 10px;
    border-bottom: 1px solid var(--border);
    display: grid;
    gap: 8px;
  }
  .roster-head-title {
    font-weight: 800;
    font-size: 13.5px;
    color: var(--text-primary);
    display: flex;
    align-items: center;
    justify-content: space-between;
  }
  .roster-search {
    width: 100%;
    padding: 7px 11px;
    border-radius: 9px;
    border: 1px solid var(--border);
    background: var(--bg-canvas);
    color: var(--text-primary);
    font-family: inherit;
    font-size: 12px;
  }
  .roster-search:focus {
    outline: none;
    border-color: var(--primary-border);
  }
  .roster-list {
    flex: 1;
    overflow-y: auto;
    padding: 8px;
    scrollbar-width: none;
  }
  .roster-list::-webkit-scrollbar { display: none; }
  .roster-item {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 9px 10px;
    border-radius: 10px;
    color: var(--text-primary);
    text-decoration: none;
    margin-bottom: 3px;
    border: 1px solid transparent;
    transition: background 0.14s ease, border-color 0.14s ease;
  }
  .roster-item:hover { background: var(--bg-canvas); border-color: var(--border); opacity: 1; }
  .roster-item.active {
    background: var(--primary-soft);
    border-color: var(--primary-border);
  }
  .roster-meta { min-width: 0; flex: 1; }
  .roster-name {
    font-size: 13px;
    font-weight: 700;
    color: var(--text-primary);
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
  }
  .roster-sub {
    font-size: 11px;
    color: var(--text-muted);
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
  }

  .chat-main {
    position: relative;
    background: var(--bg-surface);
    border: 1px solid var(--border);
    border-radius: var(--radius-lg);
    display: flex;
    flex-direction: column;
    overflow: hidden;
    min-height: 0;
  }
  .chat-header {
    padding: 12px 18px;
    border-bottom: 1px solid var(--border);
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
  }
  .chat-feed {
    flex: 1;
    min-height: 0;
    overflow-y: auto;
    padding: 20px;
    display: flex;
    flex-direction: column;
    gap: 14px;
    background-color: var(--bg-canvas);
    background-image: radial-gradient(color-mix(in srgb, var(--border-strong) 45%, transparent) 1px, transparent 1px);
    background-size: 22px 22px;
    scroll-behavior: smooth;
    scrollbar-width: none;
  }
  .chat-feed::-webkit-scrollbar { display: none; }

  .chat-date-sep {
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 4px 0;
  }
  .chat-date-sep span {
    padding: 3px 12px;
    border-radius: 999px;
    font-size: 10.5px;
    font-weight: 700;
    letter-spacing: 0.03em;
    color: var(--text-muted);
    background: var(--bg-surface);
    border: 1px solid var(--border);
  }

  /* Drag & Drop Overlay */
  .chat-drop-overlay {
    position: absolute;
    inset: 10px;
    z-index: 40;
    border-radius: 16px;
    border: 2.5px dashed var(--primary);
    background: color-mix(in srgb, var(--bg-surface) 92%, transparent);
    backdrop-filter: blur(8px);
    display: none;
    place-items: center;
    text-align: center;
    padding: 24px;
    pointer-events: none;
  }
  .chat-main.drag-active .chat-drop-overlay { display: grid; }
  .chat-drop-box {
    display: grid;
    gap: 8px;
    place-items: center;
    color: var(--primary);
  }
  .chat-drop-box strong { font-size: 17px; color: var(--text-primary); }
  .chat-drop-box span { font-size: 12.5px; color: var(--text-muted); }

  /* Message Bubbles — Refined Tinted Glass (zero harsh neon blocks & zero overflow!) */
  .msg-row {
    display: flex;
    gap: 10px;
    align-items: flex-end;
    max-width: min(76%, 520px);
    min-width: 0;
  }
  .msg-row.mine {
    margin-left: auto;
    flex-direction: row-reverse;
  }
  .msg-col {
    min-width: 0;
    max-width: 100%;
    display: flex;
    flex-direction: column;
    align-items: flex-start;
  }
  .msg-row.mine .msg-col {
    align-items: flex-end;
  }
  .msg-bubble {
    max-width: 100%;
    min-width: 0;
    overflow: hidden;
    padding: 10px 14px;
    border-radius: 16px;
    border: 1px solid var(--border);
    background: var(--bg-surface);
    color: var(--text-primary);
    font-size: 13.5px;
    line-height: 1.5;
    box-shadow: var(--shadow-xs);
    word-break: break-word;
  }
  .msg-text { white-space: pre-wrap; }
  .msg-link {
    color: var(--primary);
    text-decoration: underline;
    font-weight: 600;
    word-break: break-all;
  }
  .msg-row.mine .msg-bubble {
    background: color-mix(in srgb, var(--primary) 16%, var(--bg-surface));
    border-color: color-mix(in srgb, var(--primary) 42%, var(--border));
    color: var(--text-primary);
    border-bottom-right-radius: 5px;
  }
  .msg-row:not(.mine) .msg-bubble { border-bottom-left-radius: 5px; }
  .msg-meta {
    font-size: 10.5px;
    color: var(--text-muted);
    margin-top: 4px;
    padding: 0 4px;
  }
  .msg-row.mine .msg-meta {
    display: inline-flex;
    align-items: center;
    justify-content: flex-end;
    gap: 5px;
    text-align: right;
  }

  /* WhatsApp-style Double Check Read Receipts */
  .msg-tick {
    display: inline-flex;
    align-items: center;
    color: var(--text-faint);
    line-height: 1;
    transition: color 0.2s ease;
  }
  .msg-tick.seen {
    color: #38bdf8;
  }
  html[data-theme="light"] .msg-tick.seen {
    color: #0284c7;
  }

  /* Rich Attachments — Strictly contained inside bubble */
  .msg-att-wrap {
    max-width: 100%;
    min-width: 0;
  }
  .msg-att-img {
    display: block;
    max-width: 280px;
    max-height: 240px;
    width: auto;
    height: auto;
    border-radius: 10px;
    cursor: zoom-in;
    border: 1px solid var(--border);
    object-fit: cover;
  }
  .msg-att-video {
    display: block;
    width: 100%;
    max-width: 310px;
    max-height: 240px;
    border-radius: 10px;
    background: #000;
  }
  .msg-att-file {
    display: flex;
    align-items: center;
    gap: 11px;
    padding: 10px 12px;
    border-radius: 11px;
    background: var(--bg-canvas);
    border: 1px solid var(--border);
    color: var(--text-primary) !important;
    text-decoration: none;
    width: 100%;
    max-width: 330px;
    min-width: 0;
    box-sizing: border-box;
    transition: border-color 0.14s ease, transform 0.14s ease, background 0.14s ease;
  }
  .msg-att-file:hover {
    border-color: var(--primary);
    background: var(--bg-surface);
    transform: translateY(-1px);
    opacity: 1;
  }
  .file-badge {
    width: 38px;
    height: 38px;
    border-radius: 10px;
    display: grid;
    place-items: center;
    font-size: 9.5px;
    font-weight: 800;
    letter-spacing: 0.03em;
    color: #ffffff;
    background: #475569;
    flex-shrink: 0;
  }
  .file-badge.pdf { background: #dc2626; }
  .file-badge.doc, .file-badge.docx { background: #2563eb; }
  .file-badge.xls, .file-badge.xlsx, .file-badge.csv { background: #059669; }
  .file-badge.ppt, .file-badge.pptx { background: #d97706; }
  .file-badge.zip { background: #7c3aed; }
  .file-meta {
    min-width: 0;
    flex: 1;
    overflow: hidden;
  }
  .file-name {
    display: block;
    font-size: 12.5px;
    font-weight: 700;
    color: var(--text-primary);
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
  }
  .file-size {
    display: block;
    font-size: 11px;
    color: var(--text-muted);
    margin-top: 2px;
  }
  .file-dl-ico {
    width: 28px;
    height: 28px;
    border-radius: 8px;
    display: grid;
    place-items: center;
    color: var(--text-muted);
    background: var(--bg-surface);
    border: 1px solid var(--border);
    flex-shrink: 0;
  }
  .msg-att-wrap + .msg-text { margin-top: 8px; }

  /* Pending Upload Preview Bar */
  .chat-preview-bar {
    display: none;
    align-items: center;
    gap: 10px;
    padding: 9px 14px;
    border-top: 1px solid var(--border);
    background: var(--bg-canvas);
  }
  .chat-preview-bar.open { display: flex; }
  .preview-thumb {
    width: 44px;
    height: 44px;
    border-radius: 8px;
    object-fit: cover;
    border: 1px solid var(--border);
    flex-shrink: 0;
  }
  .preview-info { min-width: 0; flex: 1; }
  .preview-name {
    font-size: 12.5px;
    font-weight: 700;
    color: var(--text-primary);
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
  }
  .preview-sub { font-size: 11px; color: var(--text-muted); }
  .preview-remove {
    width: 28px;
    height: 28px;
    border-radius: 50%;
    border: 1px solid var(--border);
    background: var(--bg-surface);
    color: var(--text-secondary);
    cursor: pointer;
    font-size: 15px;
    line-height: 1;
    display: grid;
    place-items: center;
  }
  .preview-remove:hover { background: var(--danger-soft); color: var(--danger); border-color: transparent; }

  .chat-error-bar {
    display: none;
    padding: 7px 14px;
    font-size: 12px;
    font-weight: 600;
    background: var(--danger-soft);
    color: var(--danger-text);
    border-top: 1px solid var(--border);
  }
  .chat-error-bar.open { display: block; }

  /* Composer + Emoji Picker */
  .chat-composer-wrap {
    position: relative;
    border-top: 1px solid var(--border);
    background: var(--bg-surface);
  }
  .chat-composer {
    padding: 10px 12px;
    display: flex;
    gap: 8px;
    align-items: flex-end;
  }
  .chat-tool-btn {
    width: 38px;
    height: 38px;
    border-radius: 10px;
    border: 1px solid var(--border);
    background: var(--bg-canvas);
    color: var(--text-secondary);
    display: grid;
    place-items: center;
    cursor: pointer;
    flex-shrink: 0;
    transition: all 0.14s ease;
  }
  .chat-tool-btn:hover {
    border-color: var(--primary);
    color: var(--primary);
    background: var(--primary-soft);
  }
  .chat-input {
    flex: 1;
    resize: none;
    min-height: 38px;
    max-height: 120px;
    padding: 9px 13px;
    border-radius: 11px;
    border: 1px solid var(--border-strong);
    background: var(--bg-canvas);
    color: var(--text-primary);
    font-family: inherit;
    font-size: 13.5px;
    line-height: 1.4;
  }
  .chat-input:focus { outline: none; border-color: var(--border-strong); box-shadow: 0 0 0 2px color-mix(in srgb, var(--primary) 22%, transparent); }

  .emoji-popover {
    position: absolute;
    bottom: calc(100% + 8px);
    left: 12px;
    width: min(328px, calc(100% - 24px));
    background: var(--bg-surface);
    border: 1px solid var(--border-strong);
    border-radius: 14px;
    box-shadow: var(--shadow-md);
    display: none;
    flex-direction: column;
    overflow: hidden;
    z-index: 35;
  }
  .emoji-popover.open { display: flex; }
  .emoji-tabs {
    display: flex;
    gap: 2px;
    padding: 6px;
    border-bottom: 1px solid var(--border);
    background: var(--bg-canvas);
  }
  .emoji-tab {
    flex: 1;
    border: 0;
    background: transparent;
    border-radius: 7px;
    padding: 5px 6px;
    font-size: 15px;
    cursor: pointer;
    transition: background 0.14s ease;
  }
  .emoji-tab.active { background: var(--bg-surface); box-shadow: var(--shadow-xs); }
  .emoji-grid {
    display: grid;
    grid-template-columns: repeat(8, 1fr);
    gap: 2px;
    padding: 8px;
    max-height: 205px;
    overflow-y: auto;
  }
  .emoji-btn {
    border: 0;
    background: transparent;
    font-size: 20px;
    padding: 5px;
    border-radius: 8px;
    cursor: pointer;
    line-height: 1.1;
  }
  .emoji-btn:hover { background: var(--primary-soft); transform: scale(1.12); }

  /* Fullscreen Image Lightbox */
  .chat-lightbox {
    position: fixed;
    inset: 0;
    z-index: 200;
    background: rgba(15, 23, 42, 0.88);
    backdrop-filter: blur(6px);
    display: none;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    padding: 20px;
    gap: 12px;
  }
  .chat-lightbox.open { display: flex; }
  .chat-lightbox img {
    max-width: 92vw;
    max-height: 80vh;
    border-radius: 12px;
    box-shadow: 0 24px 60px rgba(0, 0, 0, 0.5);
  }
  .lb-bar {
    display: flex;
    align-items: center;
    gap: 10px;
    color: #fff;
    font-size: 13px;
  }

  /* Right-Click Context Menu (WhatsApp-style Edit & Delete) */
  .msg-ctx-menu {
    position: fixed;
    z-index: 250;
    min-width: 168px;
    background: var(--bg-surface);
    border: 1px solid var(--border-strong);
    border-radius: 12px;
    box-shadow: var(--shadow-md);
    padding: 5px;
    display: none;
    flex-direction: column;
    gap: 2px;
  }
  .msg-ctx-menu.open { display: flex; }
  .msg-ctx-btn {
    border: 0;
    background: transparent;
    color: var(--text-primary);
    font-family: inherit;
    font-size: 13px;
    font-weight: 600;
    padding: 8px 11px;
    border-radius: 8px;
    display: flex;
    align-items: center;
    gap: 9px;
    cursor: pointer;
    text-align: left;
    transition: background 0.12s ease, color 0.12s ease;
  }
  .msg-ctx-btn:hover { background: var(--bg-canvas); }
  .msg-ctx-btn.danger { color: var(--danger); }
  .msg-ctx-btn.danger:hover { background: var(--danger-soft); color: var(--danger-text); }

  /* Editing Message Banner above Composer */
  .chat-edit-bar {
    display: none;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    padding: 8px 14px;
    border-top: 1px solid var(--border);
    border-left: 3px solid var(--primary);
    background: var(--primary-soft);
    font-size: 12px;
  }
  .chat-edit-bar.open { display: flex; }
  .msg-edited-tag {
    font-size: 10px;
    font-style: italic;
    color: var(--text-faint);
    margin-right: 3px;
  }

  @media (max-width: 820px) {
    .chat-shell { grid-template-columns: 1fr; height: auto; }
    .roster-list { max-height: 200px; }
    .chat-feed { min-height: 360px; max-height: 440px; }
    .msg-row { max-width: 92%; }
    .msg-att-img, .msg-att-video { max-width: 220px; }
  }
</style>
@endsection

@section('content')
  @php
    $lastId = 0;
    foreach ($messages as $m) {
      if ((int)$m['id'] > $lastId) $lastId = (int)$m['id'];
    }
    $formatTextWithLinks = static function (string $raw): string {
      $escaped = htmlspecialchars($raw, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
      return (string)preg_replace(
        '~(https?://[^\s<]+)~i',
        '<a href="$1" target="_blank" rel="noopener noreferrer" class="msg-link">$1</a>',
        $escaped
      );
    };
  @endphp

  <div class="chat-shell">
    <!-- Left Column: Channels & All-Panel User Roster -->
    <aside class="chat-roster">
      <div class="roster-head">
        <div class="roster-head-title">
          <span>Channels &amp; People</span>
          <span class="badge badge-gray" style="font-size:10px;">{{ count($contacts) + 1 }}</span>
        </div>
        <input type="search" class="roster-search" id="rosterSearch" placeholder="Filter people..." aria-label="Filter colleagues">
      </div>
      <div class="roster-list" id="rosterList">
        <a href="{{ route_url('chat') }}" class="roster-item {{ $channel === 'team' ? 'active' : '' }}">
          <div class="avatar" style="background:linear-gradient(135deg,var(--primary),var(--accent));">#</div>
          <div class="roster-meta">
            <div class="roster-name">All Team</div>
            <div class="roster-sub">Admin, Managers &amp; Staff</div>
          </div>
        </a>

        <div style="font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:0.08em;color:var(--text-faint);padding:12px 10px 4px;">
          Direct Messages
        </div>

        @foreach ($contacts as $ct)
          @php
            $ctAvatar = user_avatar_url($ct);
            $isActivePeer = ($channel === 'direct' && $activePeer && (int)$activePeer['id'] === (int)$ct['id']);
          @endphp
          <a href="{{ route_url('chat', ['user' => $ct['id']]) }}" class="roster-item {{ $isActivePeer ? 'active' : '' }}">
            <div class="avatar" style="background:{{ $ct['avatar_color'] ?: '#0f4c45' }};overflow:hidden;">
              @if ($ctAvatar)
                <img src="{{ $ctAvatar }}" alt="{{ $ct['name'] }}" class="avatar-img">
              @else
                {{ strtoupper(substr($ct['name'], 0, 2)) }}
              @endif
            </div>
            <div class="roster-meta">
              <div class="roster-name">{{ $ct['name'] }}</div>
              <div class="roster-sub">{{ ucfirst($ct['role']) }} &middot; {{ $ct['job_title'] ?: 'Team' }}</div>
            </div>
            @if ((int)$ct['unread_count'] > 0)
              <span class="badge badge-danger">{{ $ct['unread_count'] }}</span>
            @endif
          </a>
        @endforeach
      </div>
    </aside>

    <!-- Right Column: Active Conversation (Drag & Drop enabled!) -->
    <section class="chat-main" id="chatDropZone">
      <div class="chat-drop-overlay" aria-hidden="true">
        <div class="chat-drop-box">
          <svg width="44" height="44" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
          <strong>Drop file to share in chat</strong>
          <span>Photos, Videos, PDFs, Word, Excel, PowerPoint, TXT, CSV, ZIP (max 25 MB)</span>
        </div>
      </div>

      <div class="chat-header">
        <div style="display:flex;align-items:center;gap:11px;min-width:0;">
          @if ($channel === 'team')
            <div class="avatar" style="background:linear-gradient(135deg,var(--primary),var(--accent));">#</div>
            <div>
              <div style="font-weight:800;font-size:14.5px;color:var(--text-primary);"># All Team</div>
              <div style="font-size:11.5px;color:var(--text-muted);">Share messages, emojis, links, photos, videos, PDFs &amp; docs</div>
            </div>
          @else
            @php $pAvatar = user_avatar_url($activePeer); @endphp
            <div class="avatar" style="background:{{ $activePeer['avatar_color'] ?: '#0f4c45' }};overflow:hidden;">
              @if ($pAvatar)
                <img src="{{ $pAvatar }}" alt="{{ $activePeer['name'] }}" class="avatar-img">
              @else
                {{ strtoupper(substr($activePeer['name'], 0, 2)) }}
              @endif
            </div>
            <div>
              <div style="font-weight:800;font-size:14.5px;color:var(--text-primary);">{{ $activePeer['name'] }}</div>
              <div style="font-size:11.5px;color:var(--text-muted);">{{ role_label($activePeer['role']) }} &middot; Private Direct Message</div>
            </div>
          @endif
        </div>
        <span class="badge badge-success">Live Sync</span>
      </div>

      <div class="chat-feed" id="chatFeed"
           data-channel="{{ $channel }}"
           data-peer-id="{{ $activePeer['id'] ?? '' }}"
           data-is-admin="{{ RBAC::isAdmin($user) ? '1' : '0' }}"
           data-last-id="{{ $lastId }}"
           data-poll-url="{{ route_url('chat/poll') }}"
           data-send-url="{{ route_url('chat/send') }}"
           data-edit-url="{{ route_url('chat/edit') }}"
           data-delete-url="{{ route_url('chat/delete') }}">
        @if (empty($messages))
          <div id="chatEmptyState" style="margin:auto;text-align:center;color:var(--text-muted);font-size:13px;">
            No messages yet. Say hello, send an emoji, or drag &amp; drop a file!
          </div>
        @else
          @php $prevDayKey = ''; @endphp
          @foreach ($messages as $m)
            @php
              $isMine = (int)$m['sender_id'] === (int)$user['id'];
              $mAvatar = user_avatar_url($m);
              $msgDayKey = date('Y-m-d', strtotime($m['created_at']));
              $msgDayLabel = $msgDayKey === date('Y-m-d') ? 'Today' : ($msgDayKey === date('Y-m-d', strtotime('-1 day')) ? 'Yesterday' : date('M j, Y', strtotime($m['created_at'])));
              $hasAtt = !empty($m['attachment_path']);
              $attUrl = $hasAtt ? route_url('chat/file', ['id' => (int)$m['id']]) : '';
              $attType = (string)($m['attachment_type'] ?? 'document');
              $attName = (string)($m['attachment_name'] ?? 'attachment');
              $attExt  = strtolower(pathinfo($attName, PATHINFO_EXTENSION) ?: 'file');
              $attSize = ChatController::formatBytes((int)($m['attachment_size'] ?? 0));
            @endphp
            @if ($msgDayKey !== $prevDayKey)
              @php $prevDayKey = $msgDayKey; @endphp
              <div class="chat-date-sep"><span>{{ $msgDayLabel }}</span></div>
            @endif
            <div class="msg-row {{ $isMine ? 'mine' : '' }}" data-msg-id="{{ $m['id'] }}" data-mine="{{ $isMine ? '1' : '0' }}" data-raw-msg="{{ e((string)$m['message']) }}">
              <div class="avatar" style="width:30px;height:30px;font-size:10px;border-radius:9px;background:{{ $m['avatar_color'] ?: '#0f4c45' }};overflow:hidden;flex-shrink:0;">
                @if ($mAvatar)
                  <img src="{{ $mAvatar }}" alt="{{ $m['sender_name'] }}" class="avatar-img">
                @else
                  {{ strtoupper(substr($m['sender_name'], 0, 2)) }}
                @endif
              </div>
              <div class="msg-col">
                <div class="msg-bubble">
                  @if ($hasAtt)
                    <div class="msg-att-wrap">
                      @if ($attType === 'image')
                        <img src="{{ $attUrl }}" alt="{{ $attName }}" class="msg-att-img" onclick="openChatLightbox('{{ $attUrl }}', '{{ e($attName) }}')">
                      @elseif ($attType === 'video')
                        <video src="{{ $attUrl }}" class="msg-att-video" controls preload="metadata"></video>
                      @else
                        <a href="{{ $attUrl }}" target="_blank" rel="noopener noreferrer" class="msg-att-file" title="{{ $attName }}">
                          <span class="file-badge {{ $attExt }}">{{ strtoupper($attExt) }}</span>
                          <span class="file-meta">
                            <span class="file-name">{{ $attName }}</span>
                            <span class="file-size">{{ $attSize }} &middot; {{ $attType === 'pdf' ? 'Open PDF' : 'Download' }}</span>
                          </span>
                          <span class="file-dl-ico" aria-hidden="true">
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
                          </span>
                        </a>
                      @endif
                    </div>
                  @endif
                  @if (trim((string)$m['message']) !== '')
                    <div class="msg-text">{!! $formatTextWithLinks((string)$m['message']) !!}</div>
                  @endif
                </div>
                <div class="msg-meta">
                  @if (!$isMine) <strong>{{ $m['sender_name'] }}</strong> &middot; @endif
                  @if ((int)($m['is_edited'] ?? 0) === 1)<span class="msg-edited-tag">edited</span>@endif
                  <span>{{ date('h:i A', strtotime($m['created_at'])) }}</span>
                  @if ($isMine)
                    @php $isSeen = ($channel === 'direct' && (int)($m['is_read'] ?? 0) === 1); @endphp
                    <span class="msg-tick {{ $isSeen ? 'seen' : '' }}" data-tick-id="{{ (int)$m['id'] }}" title="{{ $isSeen ? 'Seen' : ($channel === 'team' ? 'Sent to team' : 'Sent') }}">
                      <svg width="16" height="12" viewBox="0 0 18 12" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-label="{{ $isSeen ? 'Seen' : 'Sent' }}">
                        <polyline points="1 6.5 4.5 10 11 2"/>
                        <polyline points="6.5 6.5 10 10 16.5 2"/>
                      </svg>
                    </span>
                  @endif
                </div>
              </div>
            </div>
          @endforeach
        @endif
      </div>

      <div class="chat-error-bar" id="chatErrorBar"></div>

      <div class="chat-edit-bar" id="chatEditBar">
        <div style="min-width:0;">
          <strong style="color:var(--primary);display:block;font-size:11.5px;">Editing message</strong>
          <span id="chatEditPreview" style="color:var(--text-secondary);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;display:block;max-width:520px;"></span>
        </div>
        <button type="button" class="preview-remove" id="chatEditCancel" title="Cancel editing" aria-label="Cancel editing">&times;</button>
      </div>

      <div class="chat-preview-bar" id="chatPreviewBar">
        <img src="" alt="" class="preview-thumb" id="previewThumb" style="display:none;">
        <span class="file-badge" id="previewBadge" style="display:none;">FILE</span>
        <div class="preview-info">
          <div class="preview-name" id="previewName"></div>
          <div class="preview-sub" id="previewSub">Ready to send</div>
        </div>
        <button type="button" class="preview-remove" id="previewRemove" title="Remove attachment" aria-label="Remove attachment">&times;</button>
      </div>

      <div class="chat-composer-wrap">
        <!-- Built-in Emoji Picker Popover -->
        <div class="emoji-popover" id="emojiPopover" role="dialog" aria-label="Emoji picker">
          <div class="emoji-tabs" id="emojiTabs"></div>
          <div class="emoji-grid" id="emojiGrid"></div>
        </div>

        <form class="chat-composer" id="chatForm" enctype="multipart/form-data">
          @csrf
          <input type="file" id="chatFileInput" name="attachment" hidden accept=".jpg,.jpeg,.png,.gif,.webp,.mp4,.webm,.mov,.pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.txt,.csv,.zip">
          <button type="button" class="chat-tool-btn" id="emojiToggleBtn" title="Insert Emoji" aria-label="Insert Emoji">
            <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M8 14s1.5 2 4 2 4-2 4-2"/><line x1="9" y1="9" x2="9.01" y2="9"/><line x1="15" y1="9" x2="15.01" y2="9"/></svg>
          </button>
          <button type="button" class="chat-tool-btn" id="attachBtn" title="Attach photo, video, PDF, or document" aria-label="Attach file">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21.44 11.05l-9.19 9.19a6 6 0 0 1-8.49-8.49l9.19-9.19a4 4 0 0 1 5.66 5.66l-9.2 9.19a2 2 0 0 1-2.83-2.83l8.49-8.48"/></svg>
          </button>
          <textarea id="chatInput" class="chat-input" rows="1" maxlength="2000" placeholder="Type a message, paste a link, or drop a file..."></textarea>
          <button type="submit" class="btn btn-primary" id="chatSendBtn" style="border-radius:10px;padding:0 16px;height:38px;display:inline-flex;align-items:center;gap:6px;">
            <span>Send</span>
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
          </button>
        </form>
      </div>
    </section>
  </div>

  <!-- Right-Click Context Menu -->
  <div class="msg-ctx-menu" id="msgCtxMenu" role="menu">
    <button type="button" class="msg-ctx-btn" id="ctxEditBtn" role="menuitem">
      <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9"/><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"/></svg>
      Edit
    </button>
    <button type="button" class="msg-ctx-btn danger" id="ctxDeleteBtn" role="menuitem">
      <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/></svg>
      Delete
    </button>
  </div>

  <!-- Lightbox Modal for Photos -->
  <div class="chat-lightbox" id="chatLightbox" onclick="if(event.target===this) closeChatLightbox();">
    <img src="" alt="" id="lbImg">
    <div class="lb-bar">
      <span id="lbName"></span>
      <a href="#" id="lbDownload" class="btn btn-primary btn-sm" style="border-radius:999px;">Download</a>
      <button type="button" class="btn btn-outline btn-sm" style="border-radius:999px;color:#fff;border-color:rgba(255,255,255,0.4);" onclick="closeChatLightbox()">Close</button>
    </div>
  </div>
@endsection

@section('scripts')
<script>
  window.openChatLightbox = (url, name) => {
    const lb = document.getElementById('chatLightbox');
    const img = document.getElementById('lbImg');
    const lbl = document.getElementById('lbName');
    const dl = document.getElementById('lbDownload');
    if (!lb || !img) return;
    img.src = url;
    if (lbl) lbl.textContent = name || '';
    if (dl) dl.href = url + (url.includes('?') ? '&' : '?') + 'download=1';
    lb.classList.add('open');
  };
  window.closeChatLightbox = () => {
    const lb = document.getElementById('chatLightbox');
    if (lb) lb.classList.remove('open');
  };

  document.addEventListener('DOMContentLoaded', () => {
    const dropZone  = document.getElementById('chatDropZone');
    const feed      = document.getElementById('chatFeed');
    const form      = document.getElementById('chatForm');
    const input     = document.getElementById('chatInput');
    const fileInput = document.getElementById('chatFileInput');
    const attachBtn = document.getElementById('attachBtn');
    const sendBtn   = document.getElementById('chatSendBtn');
    const errBar    = document.getElementById('chatErrorBar');
    const prevBar   = document.getElementById('chatPreviewBar');
    const prevThumb = document.getElementById('previewThumb');
    const prevBadge = document.getElementById('previewBadge');
    const prevName  = document.getElementById('previewName');
    const prevSub   = document.getElementById('previewSub');
    const prevRm    = document.getElementById('previewRemove');
    const emojiBtn  = document.getElementById('emojiToggleBtn');
    const emojiPop  = document.getElementById('emojiPopover');
    const emojiTabs = document.getElementById('emojiTabs');
    const emojiGrid = document.getElementById('emojiGrid');
    if (!feed || !form || !input) return;

    const channel   = feed.dataset.channel;
    const peerId    = feed.dataset.peerId;
    const isAdmin   = feed.dataset.isAdmin === '1';
    const pollUrl   = feed.dataset.pollUrl;
    const sendUrl   = feed.dataset.sendUrl;
    const editUrl   = feed.dataset.editUrl;
    const deleteUrl = feed.dataset.deleteUrl;
    const csrf      = document.querySelector('meta[name="csrf-token"]')?.content || '';
    let lastId      = parseInt(feed.dataset.lastId || '0', 10);
    let pendingFile = null;
    let previewObjectUrl = null;
    let editingMsgId = null;
    let ctxTargetRow = null;

    const ctxMenu     = document.getElementById('msgCtxMenu');
    const ctxEditBtn  = document.getElementById('ctxEditBtn');
    const ctxDelBtn   = document.getElementById('ctxDeleteBtn');
    const editBar     = document.getElementById('chatEditBar');
    const editPreview = document.getElementById('chatEditPreview');
    const editCancel  = document.getElementById('chatEditCancel');
    const sendLbl     = sendBtn.querySelector('span');

    const MAX_BYTES = 25 * 1024 * 1024;
    const ALLOWED_EXT = new Set(['jpg','jpeg','png','gif','webp','mp4','webm','mov','pdf','doc','docx','xls','xlsx','ppt','pptx','txt','csv','zip']);

    const showErr = (msg) => {
      if (!errBar) return;
      errBar.textContent = msg;
      errBar.classList.toggle('open', Boolean(msg));
    };

    const fmtBytes = (b) => {
      if (b >= 1048576) return (b / 1048576).toFixed(1) + ' MB';
      if (b >= 1024) return (b / 1024).toFixed(1) + ' KB';
      return b + ' B';
    };

    const linkify = (text) => {
      const esc = window.escapeHtml(text || '');
      return esc.replace(/(https?:\/\/[^\s<]+)/gi, '<a href="$1" target="_blank" rel="noopener noreferrer" class="msg-link">$1</a>');
    };

    const scrollToBottom = () => { feed.scrollTop = feed.scrollHeight; };
    scrollToBottom();

    // ---- Attachment selection & preview ----
    const clearAttachment = () => {
      pendingFile = null;
      if (fileInput) fileInput.value = '';
      if (previewObjectUrl) { URL.revokeObjectURL(previewObjectUrl); previewObjectUrl = null; }
      prevBar.classList.remove('open');
      prevThumb.style.display = 'none';
      prevBadge.style.display = 'none';
    };

    const setPendingFile = (file) => {
      showErr('');
      if (!file) return;
      const ext = (file.name.split('.').pop() || '').toLowerCase();
      if (!ALLOWED_EXT.has(ext)) {
        showErr('Unsupported file type (.' + ext + '). Allowed: photos, videos, PDF, Office docs, TXT, CSV, ZIP.');
        return;
      }
      if (file.size > MAX_BYTES) {
        showErr('File is too large (' + fmtBytes(file.size) + '). Maximum allowed is 25 MB.');
        return;
      }
      clearAttachment();
      pendingFile = file;
      prevName.textContent = file.name;
      prevSub.textContent = fmtBytes(file.size) + ' · Ready to send';
      if (file.type.startsWith('image/')) {
        previewObjectUrl = URL.createObjectURL(file);
        prevThumb.src = previewObjectUrl;
        prevThumb.style.display = 'block';
      } else {
        prevBadge.className = 'file-badge ' + ext;
        prevBadge.textContent = ext.toUpperCase();
        prevBadge.style.display = 'grid';
      }
      prevBar.classList.add('open');
    };

    attachBtn.addEventListener('click', () => fileInput.click());
    fileInput.addEventListener('change', () => {
      if (fileInput.files && fileInput.files[0]) setPendingFile(fileInput.files[0]);
    });
    prevRm.addEventListener('click', clearAttachment);

    // ---- Drag & Drop across the whole chat window ----
    let dragDepth = 0;
    dropZone.addEventListener('dragenter', (e) => {
      e.preventDefault();
      dragDepth++;
      dropZone.classList.add('drag-active');
    });
    dropZone.addEventListener('dragover', (e) => { e.preventDefault(); });
    dropZone.addEventListener('dragleave', (e) => {
      e.preventDefault();
      dragDepth = Math.max(0, dragDepth - 1);
      if (dragDepth === 0) dropZone.classList.remove('drag-active');
    });
    dropZone.addEventListener('drop', (e) => {
      e.preventDefault();
      dragDepth = 0;
      dropZone.classList.remove('drag-active');
      const files = e.dataTransfer?.files;
      if (files && files[0]) setPendingFile(files[0]);
    });

    // ---- Paste Image directly from clipboard (Ctrl+V) ----
    input.addEventListener('paste', (e) => {
      const items = e.clipboardData?.items || [];
      for (const item of items) {
        if (item.kind === 'file') {
          const f = item.getAsFile();
          if (f) { setPendingFile(f); break; }
        }
      }
    });

    // ---- Categorized Built-in Emoji Picker ----
    const EMOJIS = {
      '😀': ['😀','😁','😂','🤣','😊','😇','😉','😍','🥰','😘','😎','🤩','🤔','🤗','🥳','😴','😅','🙏','👏','🎉','🔥','💯','❤️','💙','💚','✨','⭐','🚀'],
      '👍': ['👍','👎','👌','✌️','🤞','🤝','💪','🙌','👋','🫡','☝️','👉','👈','👀','🧠','🎯','🏆','🥇','💎','📌','🔔','📣','⚡','💡'],
      '💼': ['💼','📊','📈','📉','💰','💵','🧾','📄','📑','📁','📂','📎','✅','❌','⚠️','⏰','📅','☎️','📧','💻','📱','🔒','🛡️','🎉'],
      '🏁': ['☀️','🌙','☕','🍕','🎂','🎁','🎈','🌟','🌈','🟢','🟡','🔴','🔵','🟣','➡️','⬆️','⬇️','🔄','☑️','❓','❗','💬','🗂️','🏷️'],
    };
    const renderEmojis = (cat) => {
      emojiGrid.innerHTML = '';
      (EMOJIS[cat] || []).forEach((em) => {
        const b = document.createElement('button');
        b.type = 'button';
        b.className = 'emoji-btn';
        b.textContent = em;
        b.addEventListener('click', () => {
          const start = input.selectionStart || input.value.length;
          const end = input.selectionEnd || input.value.length;
          input.value = input.value.slice(0, start) + em + input.value.slice(end);
          input.focus();
          input.setSelectionRange(start + em.length, start + em.length);
        });
        emojiGrid.appendChild(b);
      });
    };
    Object.keys(EMOJIS).forEach((cat, idx) => {
      const tb = document.createElement('button');
      tb.type = 'button';
      tb.className = 'emoji-tab' + (idx === 0 ? ' active' : '');
      tb.textContent = cat;
      tb.addEventListener('click', () => {
        emojiTabs.querySelectorAll('.emoji-tab').forEach((x) => x.classList.remove('active'));
        tb.classList.add('active');
        renderEmojis(cat);
      });
      emojiTabs.appendChild(tb);
    });
    renderEmojis('😀');
    emojiBtn.addEventListener('click', (e) => {
      e.stopPropagation();
      emojiPop.classList.toggle('open');
    });
    document.addEventListener('click', (e) => {
      if (!emojiPop.contains(e.target) && e.target !== emojiBtn) emojiPop.classList.remove('open');
    });
    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape') {
        emojiPop.classList.remove('open');
        window.closeChatLightbox();
      }
    });

    // ---- Render incoming message (supports images, videos, PDFs, docs, links) ----
    const renderAttachmentHtml = (att) => {
      if (!att) return '';
      const url = window.escapeHtml(att.url);
      const name = window.escapeHtml(att.name);
      const ext = window.escapeHtml((att.ext || 'FILE').toUpperCase());
      const extCls = window.escapeHtml((att.ext || 'file').toLowerCase());
      const size = window.escapeHtml(att.size_label || '');
      if (att.type === 'image') {
        return `<div class="msg-att-wrap"><img src="${url}" alt="${name}" class="msg-att-img" onclick="openChatLightbox('${url}','${name.replace(/'/g, '&#39;')}')"></div>`;
      }
      if (att.type === 'video') {
        return `<div class="msg-att-wrap"><video src="${url}" class="msg-att-video" controls preload="metadata"></video></div>`;
      }
      const actionLabel = att.type === 'pdf' ? 'Open PDF' : 'Download';
      return `
        <div class="msg-att-wrap">
          <a href="${url}" target="_blank" rel="noopener noreferrer" class="msg-att-file" title="${name}">
            <span class="file-badge ${extCls}">${ext}</span>
            <span class="file-meta">
              <span class="file-name">${name}</span>
              <span class="file-size">${size} &middot; ${actionLabel}</span>
            </span>
            <span class="file-dl-ico" aria-hidden="true">
              <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
            </span>
          </a>
        </div>`;
    };

    const appendMessage = (m) => {
      const empty = document.getElementById('chatEmptyState');
      if (empty) empty.remove();
      if (feed.querySelector(`[data-msg-id="${m.id}"]`)) return;

      const row = document.createElement('div');
      row.className = 'msg-row' + (m.is_mine ? ' mine' : '');
      row.dataset.msgId = String(m.id);
      row.dataset.mine = m.is_mine ? '1' : '0';
      row.dataset.rawMsg = m.message || '';

      const avatarInner = m.avatar_url
        ? `<img src="${window.escapeHtml(m.avatar_url)}" alt="${window.escapeHtml(m.sender_name)}" class="avatar-img">`
        : window.escapeHtml(m.initials);
      const senderLabel = m.is_mine ? '' : `<strong>${window.escapeHtml(m.sender_name)}</strong> &middot; `;
      const editedTag = m.is_edited ? '<span class="msg-edited-tag">edited</span>' : '';
      const textHtml = (m.message || '').trim() !== '' ? `<div class="msg-text">${linkify(m.message)}</div>` : '';

      const tickSvg = '<svg width="16" height="12" viewBox="0 0 18 12" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><polyline points="1 6.5 4.5 10 11 2"/><polyline points="6.5 6.5 10 10 16.5 2"/></svg>';
      const isSeen = (channel === 'direct' && Boolean(m.is_read));
      const tickTitle = isSeen ? 'Seen' : (channel === 'team' ? 'Sent to team' : 'Sent');
      const tickHtml = m.is_mine
        ? `<span class="msg-tick ${isSeen ? 'seen' : ''}" data-tick-id="${m.id}" title="${tickTitle}">${tickSvg}</span>`
        : '';

      row.innerHTML = `
        <div class="avatar" style="width:30px;height:30px;font-size:10px;border-radius:9px;background:${window.escapeHtml(m.avatar_color)};overflow:hidden;flex-shrink:0;">${avatarInner}</div>
        <div class="msg-col">
          <div class="msg-bubble">${renderAttachmentHtml(m.attachment)}${textHtml}</div>
          <div class="msg-meta">${senderLabel}${editedTag}<span>${window.escapeHtml(m.time)}</span>${tickHtml}</div>
        </div>
      `;
      feed.appendChild(row);
      if (m.id > lastId) lastId = m.id;
      scrollToBottom();
    };

    const applyEditToDom = (id, newText) => {
      const row = feed.querySelector(`[data-msg-id="${id}"]`);
      if (!row) return;
      row.dataset.rawMsg = newText;
      const bubble = row.querySelector('.msg-bubble');
      if (bubble) {
        let textEl = bubble.querySelector('.msg-text');
        if (!textEl) {
          textEl = document.createElement('div');
          textEl.className = 'msg-text';
          bubble.appendChild(textEl);
        }
        textEl.innerHTML = linkify(newText);
      }
      const meta = row.querySelector('.msg-meta');
      if (meta && !meta.querySelector('.msg-edited-tag')) {
        const tag = document.createElement('span');
        tag.className = 'msg-edited-tag';
        tag.textContent = 'edited';
        const timeSpan = meta.querySelector('span');
        meta.insertBefore(tag, timeSpan || meta.firstChild);
      }
    };

    const applyDeleteToDom = (id) => {
      const row = feed.querySelector(`[data-msg-id="${id}"]`);
      if (row) row.remove();
    };

    const closeCtx = () => {
      if (ctxMenu) ctxMenu.classList.remove('open');
      ctxTargetRow = null;
    };

    const cancelEdit = () => {
      editingMsgId = null;
      if (editBar) editBar.classList.remove('open');
      input.value = '';
      if (sendLbl) sendLbl.textContent = 'Send';
      attachBtn.disabled = false;
    };

    if (editCancel) editCancel.addEventListener('click', cancelEdit);

    // Right-click context menu on messages
    feed.addEventListener('contextmenu', (e) => {
      const row = e.target.closest('.msg-row');
      if (!row) return;
      const isMine = row.dataset.mine === '1';
      if (!isMine && !isAdmin) return;

      e.preventDefault();
      ctxTargetRow = row;
      const rawText = (row.dataset.rawMsg || '').trim();
      ctxEditBtn.style.display = (isMine && rawText !== '') ? 'flex' : 'none';
      ctxDelBtn.style.display = 'flex';

      const menuW = 176;
      const menuH = 92;
      const x = Math.min(e.clientX, window.innerWidth - menuW - 10);
      const y = Math.min(e.clientY, window.innerHeight - menuH - 10);
      ctxMenu.style.left = Math.max(8, x) + 'px';
      ctxMenu.style.top = Math.max(8, y) + 'px';
      ctxMenu.classList.add('open');
    });

    document.addEventListener('click', (e) => {
      if (ctxMenu && !ctxMenu.contains(e.target)) closeCtx();
    });
    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape') { closeCtx(); cancelEdit(); }
    });

    ctxEditBtn.addEventListener('click', () => {
      if (!ctxTargetRow) return;
      const id = parseInt(ctxTargetRow.dataset.msgId || '0', 10);
      const raw = ctxTargetRow.dataset.rawMsg || '';
      closeCtx();
      clearAttachment();
      editingMsgId = id;
      input.value = raw;
      editPreview.textContent = raw;
      editBar.classList.add('open');
      attachBtn.disabled = true;
      if (sendLbl) sendLbl.textContent = 'Save';
      input.focus();
      input.setSelectionRange(input.value.length, input.value.length);
    });

    ctxDelBtn.addEventListener('click', async () => {
      if (!ctxTargetRow) return;
      const id = parseInt(ctxTargetRow.dataset.msgId || '0', 10);
      closeCtx();
      if (!confirm('Delete this message for both sender and receiver?')) return;
      try {
        const body = new URLSearchParams({ _csrf_token: csrf, id: String(id) });
        const res = await fetch(deleteUrl, {
          method: 'POST',
          headers: { 'Content-Type': 'application/x-www-form-urlencoded', 'X-Requested-With': 'XMLHttpRequest' },
          body: body.toString(),
        });
        const data = await res.json();
        if (data.ok) {
          applyDeleteToDom(id);
          if (editingMsgId === id) cancelEdit();
        } else {
          showErr(data.error || 'Could not delete message.');
        }
      } catch (err) {
        showErr('Network error while deleting message.');
      }
    });

    const pollMessages = async () => {
      try {
        const params = new URLSearchParams({ channel, after_id: String(lastId) });
        if (peerId) params.set('user', peerId);
        const res = await fetch(`${pollUrl}&${params.toString()}`, { headers: { 'X-Requested-With': 'XMLHttpRequest' } });
        const data = await res.json();
        if (data.ok) {
          if (Array.isArray(data.messages)) {
            data.messages.forEach(appendMessage);
          }
          if (Array.isArray(data.read_ids) && data.read_ids.length > 0) {
            const seenSet = new Set(data.read_ids.map(Number));
            feed.querySelectorAll('.msg-tick[data-tick-id]').forEach((el) => {
              const id = parseInt(el.getAttribute('data-tick-id') || '0', 10);
              if (seenSet.has(id) && !el.classList.contains('seen')) {
                el.classList.add('seen');
                el.setAttribute('title', 'Seen');
              }
            });
          }
          if (Array.isArray(data.edited)) {
            data.edited.forEach((ed) => applyEditToDom(ed.id, ed.message));
          }
          if (Array.isArray(data.deleted_ids)) {
            data.deleted_ids.forEach((did) => applyDeleteToDom(did));
          }
        }
      } catch (e) {}
    };

    const sendMessage = async () => {
      const text = input.value.trim();

      // Inline Edit Save Mode
      if (editingMsgId !== null) {
        if (!text) { showErr('Edited message cannot be empty.'); return; }
        showErr('');
        sendBtn.disabled = true;
        if (sendLbl) sendLbl.textContent = 'Saving...';
        try {
          const body = new URLSearchParams({ _csrf_token: csrf, id: String(editingMsgId), message: text });
          const res = await fetch(editUrl, {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded', 'X-Requested-With': 'XMLHttpRequest' },
            body: body.toString(),
          });
          const data = await res.json();
          if (data.ok) {
            applyEditToDom(editingMsgId, text);
            cancelEdit();
          } else {
            showErr(data.error || 'Could not edit message.');
          }
        } catch (err) {
          showErr('Network error while editing message.');
        } finally {
          sendBtn.disabled = false;
          if (sendLbl && editingMsgId === null) sendLbl.textContent = 'Send';
          input.focus();
        }
        return;
      }

      if (!text && !pendingFile) return;
      showErr('');
      sendBtn.disabled = true;
      if (sendLbl) sendLbl.textContent = pendingFile ? 'Uploading...' : 'Sending...';
      try {
        const fd = new FormData();
        fd.append('_csrf_token', csrf);
        fd.append('channel', channel);
        fd.append('receiver_id', peerId);
        fd.append('message', text);
        if (pendingFile) fd.append('attachment', pendingFile);

        const res = await fetch(sendUrl, {
          method: 'POST',
          headers: { 'X-Requested-With': 'XMLHttpRequest' },
          body: fd,
        });
        const data = await res.json();
        if (data.ok) {
          input.value = '';
          input.style.height = 'auto';
          clearAttachment();
          emojiPop.classList.remove('open');
          await pollMessages();
        } else {
          showErr(data.error || 'Could not send message.');
        }
      } catch (e) {
        showErr('Network error while sending. Please try again.');
      } finally {
        sendBtn.disabled = false;
        if (sendLbl) sendLbl.textContent = 'Send';
        input.focus();
      }
    };

    form.addEventListener('submit', (e) => {
      e.preventDefault();
      sendMessage();
    });

    input.addEventListener('keydown', (e) => {
      if (e.key === 'Enter' && !e.shiftKey) {
        e.preventDefault();
        sendMessage();
      }
    });

    // Filter colleague roster
    const rosterSearch = document.getElementById('rosterSearch');
    const rosterItems = document.querySelectorAll('#rosterList .roster-item');
    if (rosterSearch) {
      rosterSearch.addEventListener('input', () => {
        const q = rosterSearch.value.trim().toLowerCase();
        rosterItems.forEach((item) => {
          item.style.display = (!q || item.textContent.toLowerCase().includes(q)) ? '' : 'none';
        });
      });
    }

    setInterval(pollMessages, 4000);
  });
</script>
@endsection
