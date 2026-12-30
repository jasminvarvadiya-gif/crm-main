<?php
declare(strict_types=1);

/**
 * Internal Team Chat Model
 * Connects all 3 panels (Admin, Manager, Team Member) via #All-Team + 1-on-1 DMs.
 */
final class Chat extends BaseModel
{
    /**
     * All active colleagues excluding the current user, with unread DM counts.
     */
    public static function contacts(int $currentUserId): array
    {
        $stmt = self::db()->prepare(
            'SELECT u.id, u.name, u.email, u.role, u.job_title, u.avatar_color, u.avatar_path, u.last_login_at,
                    (SELECT COUNT(*) FROM chat_messages cm
                     WHERE cm.channel = "direct" AND cm.sender_id = u.id AND cm.receiver_id = ? AND cm.is_read = 0) AS unread_count,
                    (SELECT MAX(cm2.created_at) FROM chat_messages cm2
                     WHERE cm2.channel = "direct"
                       AND ((cm2.sender_id = u.id AND cm2.receiver_id = ?) OR (cm2.sender_id = ? AND cm2.receiver_id = u.id))) AS last_msg_at
             FROM users u
             WHERE u.is_active = 1 AND u.id != ?
             ORDER BY unread_count DESC, last_msg_at DESC, FIELD(u.role, "admin", "manager", "member"), u.name ASC'
        );
        $stmt->execute([$currentUserId, $currentUserId, $currentUserId, $currentUserId]);
        return $stmt->fetchAll();
    }

    /**
     * Total unread direct messages for the current user (for sidebar badge).
     */
    public static function totalUnread(int $currentUserId): int
    {
        $stmt = self::db()->prepare(
            'SELECT COUNT(*) FROM chat_messages WHERE channel = "direct" AND receiver_id = ? AND is_read = 0'
        );
        $stmt->execute([$currentUserId]);
        return (int)$stmt->fetchColumn();
    }

    /**
     * Fetch messages for either the shared #All-Team channel or a private 1-on-1 DM pair.
     */
    public static function messages(int $currentUserId, string $channel, ?int $peerId = null, int $afterId = 0): array
    {
        if ($channel === 'team') {
            $stmt = self::db()->prepare(
                'SELECT cm.*, u.name AS sender_name, u.role AS sender_role, u.avatar_color, u.avatar_path
                 FROM chat_messages cm
                 JOIN users u ON u.id = cm.sender_id
                 WHERE cm.channel = "team" AND cm.id > ?
                 ORDER BY cm.id ASC
                 LIMIT 150'
            );
            $stmt->execute([$afterId]);
            return $stmt->fetchAll();
        }

        if (!$peerId || $peerId <= 0) {
            return [];
        }

        // Strict privacy: only messages between current user and peerId
        $stmt = self::db()->prepare(
            'SELECT cm.*, u.name AS sender_name, u.role AS sender_role, u.avatar_color, u.avatar_path
             FROM chat_messages cm
             JOIN users u ON u.id = cm.sender_id
             WHERE cm.channel = "direct"
               AND cm.id > ?
               AND ((cm.sender_id = ? AND cm.receiver_id = ?) OR (cm.sender_id = ? AND cm.receiver_id = ?))
             ORDER BY cm.id ASC
             LIMIT 150'
        );
        $stmt->execute([$afterId, $currentUserId, $peerId, $peerId, $currentUserId]);
        return $stmt->fetchAll();
    }

    /**
     * Mark direct messages from a peer to the current user as read.
     */
    public static function markRead(int $currentUserId, int $peerId): void
    {
        self::db()->prepare(
            'UPDATE chat_messages SET is_read = 1 WHERE channel = "direct" AND sender_id = ? AND receiver_id = ? AND is_read = 0'
        )->execute([$peerId, $currentUserId]);
    }

    /**
     * Send a message to #All-Team or a specific colleague.
     */
    public static function send(int $senderId, string $channel, ?int $receiverId, string $message): int
    {
        $stmt = self::db()->prepare(
            'INSERT INTO chat_messages (sender_id, receiver_id, channel, message, is_read)
             VALUES (?, ?, ?, ?, ?)'
        );
        $isTeam = ($channel === 'team');
        $stmt->execute([
            $senderId,
            $isTeam ? null : $receiverId,
            $isTeam ? 'team' : 'direct',
            $message,
            $isTeam ? 1 : 0,
        ]);
        return (int)self::db()->lastInsertId();
    }
}
