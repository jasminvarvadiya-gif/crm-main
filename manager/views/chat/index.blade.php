@extends('layouts.app')

@section('heading', 'Team Chat')

@section('styles')
<style>
  .chat-shell {
    display: grid;
    grid-template-columns: 290px minmax(0, 1fr);
    gap: 16px;
    height: calc(100vh - 190px);
    min-height: 520px;
  }
  .chat-roster {
    background: var(--bg-surface);
    border: 1px solid var(--border);
    border-radius: var(--radius-lg);
    display: flex;
    flex-direction: column;
    overflow: hidden;
  }
  .roster-head {
    padding: 14px 16px;
    border-bottom: 1px solid var(--border);
    font-weight: 700;
    font-size: 13.5px;
    color: var(--text-primary);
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
    background: var(--bg-surface);
    border: 1px solid var(--border);
    border-radius: var(--radius-lg);
    display: flex;
    flex-direction: column;
    overflow: hidden;
  }
  .chat-header {
    padding: 13px 18px;
    border-bottom: 1px solid var(--border);
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
  }
  .chat-feed {
    flex: 1;
    overflow-y: auto;
    padding: 18px;
    display: flex;
    flex-direction: column;
    gap: 12px;
    background: var(--bg-canvas);
    scroll-behavior: smooth;
    scrollbar-width: none;
  }
  .chat-feed::-webkit-scrollbar { display: none; }

  .msg-row {
    display: flex;
    gap: 9px;
    align-items: flex-end;
    max-width: 78%;
  }
  .msg-row.mine {
    margin-left: auto;
    flex-direction: row-reverse;
  }
  .msg-bubble {
    padding: 10px 14px;
    border-radius: 14px;
    border: 1px solid var(--border);
    background: var(--bg-surface);
    color: var(--text-primary);
    font-size: 13.5px;
    line-height: 1.48;
    box-shadow: var(--shadow-xs);
    word-break: break-word;
    white-space: pre-wrap;
  }
  .msg-row.mine .msg-bubble {
    background: var(--primary);
    border-color: var(--primary);
    color: #ffffff;
    border-bottom-right-radius: 4px;
  }
  html[data-theme="dark"] .msg-row.mine .msg-bubble {
    color: #0b100f;
    font-weight: 500;
  }
  .msg-row:not(.mine) .msg-bubble {
    border-bottom-left-radius: 4px;
  }
  .msg-meta {
    font-size: 10.5px;
    color: var(--text-muted);
    margin-top: 3px;
    padding: 0 4px;
  }
  .msg-row.mine .msg-meta { text-align: right; }

  .chat-composer {
    padding: 12px 14px;
    border-top: 1px solid var(--border);
    background: var(--bg-surface);
    display: flex;
    gap: 10px;
    align-items: flex-end;
  }
  .chat-input {
    flex: 1;
    resize: none;
    min-height: 42px;
    max-height: 120px;
    padding: 10px 13px;
    border-radius: 11px;
    border: 1px solid var(--border-strong);
    background: var(--bg-canvas);
    color: var(--text-primary);
    font-family: inherit;
    font-size: 13.5px;
  }
  .chat-input:focus { outline: none; border-color: var(--primary); box-shadow: 0 0 0 3px var(--accent-glow, rgba(16,185,129,0.16)); }

  @media (max-width: 820px) {
    .chat-shell { grid-template-columns: 1fr; height: auto; }
    .roster-list { max-height: 200px; }
    .chat-feed { min-height: 360px; max-height: 440px; }
    .msg-row { max-width: 92%; }
  }
</style>
@endsection

@section('content')
  @php
    $lastId = 0;
    foreach ($messages as $m) {
      if ((int)$m['id'] > $lastId) $lastId = (int)$m['id'];
    }
  @endphp

  <div class="chat-shell">
    <!-- Left Column: Channels & All-Panel User Roster -->
    <aside class="chat-roster">
      <div class="roster-head">Channels &amp; People</div>
      <div class="roster-list">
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

    <!-- Right Column: Active Conversation -->
    <section class="chat-main">
      <div class="chat-header">
        <div style="display:flex;align-items:center;gap:11px;min-width:0;">
          @if ($channel === 'team')
            <div class="avatar" style="background:linear-gradient(135deg,var(--primary),var(--accent));">#</div>
            <div>
              <div style="font-weight:800;font-size:14.5px;color:var(--text-primary);"># All Team</div>
              <div style="font-size:11.5px;color:var(--text-muted);">Shared channel connecting Admin, Managers &amp; Team Members</div>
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
           data-last-id="{{ $lastId }}"
           data-poll-url="{{ route_url('chat/poll') }}"
           data-send-url="{{ route_url('chat/send') }}">
        @if (empty($messages))
          <div id="chatEmptyState" style="margin:auto;text-align:center;color:var(--text-muted);font-size:13px;">
            No messages yet. Say hello to start the conversation!
          </div>
        @else
          @foreach ($messages as $m)
            @php
              $isMine = (int)$m['sender_id'] === (int)$user['id'];
              $mAvatar = user_avatar_url($m);
            @endphp
            <div class="msg-row {{ $isMine ? 'mine' : '' }}" data-msg-id="{{ $m['id'] }}">
              <div class="avatar" style="width:28px;height:28px;font-size:10px;border-radius:8px;background:{{ $m['avatar_color'] ?: '#0f4c45' }};overflow:hidden;">
                @if ($mAvatar)
                  <img src="{{ $mAvatar }}" alt="{{ $m['sender_name'] }}" class="avatar-img">
                @else
                  {{ strtoupper(substr($m['sender_name'], 0, 2)) }}
                @endif
              </div>
              <div>
                <div class="msg-bubble">{{ $m['message'] }}</div>
                <div class="msg-meta">
                  @if (!$isMine) <strong>{{ $m['sender_name'] }}</strong> &middot; @endif
                  {{ date('h:i A', strtotime($m['created_at'])) }}
                </div>
              </div>
            </div>
          @endforeach
        @endif
      </div>

      <form class="chat-composer" id="chatForm">
        @csrf
        <textarea id="chatInput" class="chat-input" rows="1" maxlength="2000" placeholder="Type a message... (Enter to send, Shift+Enter for newline)"></textarea>
        <button type="submit" class="btn btn-primary" id="chatSendBtn">Send</button>
      </form>
    </section>
  </div>
@endsection

@section('scripts')
<script>
  document.addEventListener('DOMContentLoaded', () => {
    const feed    = document.getElementById('chatFeed');
    const form    = document.getElementById('chatForm');
    const input   = document.getElementById('chatInput');
    const sendBtn = document.getElementById('chatSendBtn');
    if (!feed || !form || !input) return;

    const channel = feed.dataset.channel;
    const peerId  = feed.dataset.peerId;
    const pollUrl = feed.dataset.pollUrl;
    const sendUrl = feed.dataset.sendUrl;
    const csrf    = document.querySelector('meta[name="csrf-token"]')?.content || '';
    let lastId    = parseInt(feed.dataset.lastId || '0', 10);

    const scrollToBottom = () => {
      feed.scrollTop = feed.scrollHeight;
    };
    scrollToBottom();

    const appendMessage = (m) => {
      const empty = document.getElementById('chatEmptyState');
      if (empty) empty.remove();
      if (feed.querySelector(`[data-msg-id="${m.id}"]`)) return;

      const row = document.createElement('div');
      row.className = 'msg-row' + (m.is_mine ? ' mine' : '');
      row.dataset.msgId = String(m.id);

      const avatarInner = m.avatar_url
        ? `<img src="${window.escapeHtml(m.avatar_url)}" alt="${window.escapeHtml(m.sender_name)}" class="avatar-img">`
        : window.escapeHtml(m.initials);

      const senderLabel = m.is_mine ? '' : `<strong>${window.escapeHtml(m.sender_name)}</strong> &middot; `;

      row.innerHTML = `
        <div class="avatar" style="width:28px;height:28px;font-size:10px;border-radius:8px;background:${window.escapeHtml(m.avatar_color)};overflow:hidden;">${avatarInner}</div>
        <div>
          <div class="msg-bubble">${window.escapeHtml(m.message)}</div>
          <div class="msg-meta">${senderLabel}${window.escapeHtml(m.time)}</div>
        </div>
      `;
      feed.appendChild(row);
      if (m.id > lastId) lastId = m.id;
      scrollToBottom();
    };

    const pollMessages = async () => {
      try {
        const params = new URLSearchParams({ channel, after_id: String(lastId) });
        if (peerId) params.set('user', peerId);
        const res = await fetch(`${pollUrl}&${params.toString()}`, { headers: { 'X-Requested-With': 'XMLHttpRequest' } });
        const data = await res.json();
        if (data.ok && Array.isArray(data.messages)) {
          data.messages.forEach(appendMessage);
        }
      } catch (e) {}
    };

    const sendMessage = async () => {
      const text = input.value.trim();
      if (!text) return;
      sendBtn.disabled = true;
      try {
        const body = new URLSearchParams({
          _csrf_token: csrf,
          channel,
          receiver_id: peerId,
          message: text,
        });
        const res = await fetch(sendUrl, {
          method: 'POST',
          headers: { 'Content-Type': 'application/x-www-form-urlencoded', 'X-Requested-With': 'XMLHttpRequest' },
          body: body.toString(),
        });
        const data = await res.json();
        if (data.ok) {
          input.value = '';
          input.style.height = 'auto';
          await pollMessages();
        }
      } catch (e) {
        console.error('Send failed', e);
      } finally {
        sendBtn.disabled = false;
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

    // Live polling every 4 seconds
    setInterval(pollMessages, 4000);
  });
</script>
@endsection
