<?php
declare(strict_types=1);

/**
 * Internal Team Chat Controller (connects Admin, Manager & Member panels)
 */
final class ChatController
{
    public static function index(): void
    {
        $user = Auth::requireAuth();
        $uid = (int)$user['id'];

        $peerId = Validator::cleanInt($_GET['user'] ?? null);
        $channel = ($peerId && $peerId > 0 && $peerId !== $uid) ? 'direct' : 'team';

        $activePeer = null;
        if ($channel === 'direct') {
            $activePeer = User::find($peerId);
            if (!$activePeer || !(int)$activePeer['is_active']) {
                $channel = 'team';
                $peerId = null;
            } else {
                Chat::markRead($uid, $peerId);
            }
        }

        Blade::render('user.chat.index', [
            'pageTitle'  => 'Team Chat — ' . APP_NAME,
            'activeNav'  => 'chat',
            'user'       => $user,
            'flash'      => Response::consumeFlash(),
            'contacts'   => Chat::contacts($uid),
            'channel'    => $channel,
            'activePeer' => $activePeer,
            'messages'   => Chat::messages($uid, $channel, $peerId, 0),
        ]);
    }

    public static function poll(): void
    {
        $user = Auth::requireAuth();
        $uid = (int)$user['id'];

        $channel = Validator::inEnum($_GET['channel'] ?? 'team', ['team', 'direct'], 'team');
        $peerId  = Validator::cleanInt($_GET['user'] ?? null);
        $afterId = Validator::cleanInt($_GET['after_id'] ?? 0, 0);

        if ($channel === 'direct' && $peerId && $peerId > 0) {
            Chat::markRead($uid, $peerId);
        }

        $msgs = Chat::messages($uid, $channel, $peerId, $afterId);
        $formatted = [];
        foreach ($msgs as $m) {
            $formatted[] = [
                'id'           => (int)$m['id'],
                'sender_id'    => (int)$m['sender_id'],
                'sender_name'  => $m['sender_name'],
                'sender_role'  => role_label($m['sender_role']),
                'avatar_color' => $m['avatar_color'] ?: '#0f4c45',
                'avatar_url'   => user_avatar_url($m),
                'initials'     => strtoupper(substr($m['sender_name'], 0, 2)),
                'message'      => $m['message'],
                'time'         => date('h:i A', strtotime($m['created_at'])),
                'is_mine'      => (int)$m['sender_id'] === $uid,
            ];
        }

        Response::json([
            'ok'       => true,
            'messages' => $formatted,
            'unread'   => Chat::totalUnread($uid),
        ]);
    }

    public static function send(): void
    {
        $user = Auth::requireAuth();
        Csrf::verifyOrAbort();
        $uid = (int)$user['id'];

        $channel    = Validator::inEnum($_POST['channel'] ?? 'team', ['team', 'direct'], 'team');
        $receiverId = Validator::cleanInt($_POST['receiver_id'] ?? null);
        $message    = trim((string)($_POST['message'] ?? ''));

        if ($message === '' || mb_strlen($message) > 2000) {
            Response::json(['ok' => false, 'error' => 'Message must be between 1 and 2000 characters.'], 422);
        }

        if ($channel === 'direct') {
            $peer = $receiverId ? User::find($receiverId) : null;
            if (!$peer || !(int)$peer['is_active'] || (int)$peer['id'] === $uid) {
                Response::json(['ok' => false, 'error' => 'Invalid recipient.'], 422);
            }
        } else {
            $receiverId = null;
        }

        $msgId = Chat::send($uid, $channel, $receiverId, $message);

        if ($channel === 'direct' && $receiverId) {
            Notification::create(
                $receiverId,
                'New message from ' . $user['name'],
                mb_substr($message, 0, 90),
                route_url('chat', ['user' => $uid])
            );
        }

        Response::json([
            'ok' => true,
            'id' => $msgId,
        ]);
    }
}
