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
                     WHERE cm.channel = "direct" AND cm.sender_id = u.id AND cm.receiver_id = ? AND cm.is_read = 0 AND cm.is_deleted = 0) AS unread_count,
                    (SELECT MAX(cm2.created_at) FROM chat_messages cm2
                     WHERE cm2.channel = "direct" AND cm2.is_deleted = 0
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
            'SELECT COUNT(*) FROM chat_messages WHERE channel = "direct" AND receiver_id = ? AND is_read = 0 AND is_deleted = 0'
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
                 WHERE cm.channel = "team" AND cm.is_deleted = 0 AND cm.id > ?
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
               AND cm.is_deleted = 0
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
     * Return IDs of direct messages sent by $senderId to $peerId that have been read (WhatsApp blue ticks).
     */
    public static function readMessageIds(int $senderId, int $peerId): array
    {
        $stmt = self::db()->prepare(
            'SELECT id FROM chat_messages
             WHERE channel = "direct" AND sender_id = ? AND receiver_id = ? AND is_read = 1 AND is_deleted = 0
             ORDER BY id DESC
             LIMIT 150'
        );
        $stmt->execute([$senderId, $peerId]);
        return array_map('intval', array_column($stmt->fetchAll(), 'id'));
    }

    /**
     * Edit an existing message's text content.
     */
    public static function updateMessage(int $id, string $message): void
    {
        self::db()->prepare(
            'UPDATE chat_messages SET message = ?, is_edited = 1 WHERE id = ? AND is_deleted = 0'
        )->execute([$message, $id]);
    }

    /**
     * Soft-delete a message for both sender & receiver (clears content & attachment metadata).
     */
    public static function deleteMessage(int $id): void
    {
        self::db()->prepare(
            'UPDATE chat_messages
             SET is_deleted = 1, message = "", attachment_path = NULL, attachment_name = NULL, attachment_type = NULL, attachment_size = NULL
             WHERE id = ?'
        )->execute([$id]);
    }

    /**
     * Return edited message texts & deleted message IDs for live cross-side sync.
     * @return array{edited: array<int, array{id:int, message:string}>, deleted_ids: int[]}
     */
    public static function syncChanges(int $currentUserId, string $channel, ?int $peerId = null): array
    {
        if ($channel === 'team') {
            $eStmt = self::db()->query(
                'SELECT id, message FROM chat_messages WHERE channel = "team" AND is_edited = 1 AND is_deleted = 0 ORDER BY id DESC LIMIT 100'
            );
            $dStmt = self::db()->query(
                'SELECT id FROM chat_messages WHERE channel = "team" AND is_deleted = 1 ORDER BY id DESC LIMIT 100'
            );
            return [
                'edited'      => array_map(static fn($r) => ['id' => (int)$r['id'], 'message' => (string)$r['message']], $eStmt->fetchAll()),
                'deleted_ids' => array_map('intval', array_column($dStmt->fetchAll(), 'id')),
            ];
        }

        if (!$peerId || $peerId <= 0) {
            return ['edited' => [], 'deleted_ids' => []];
        }

        $eStmt = self::db()->prepare(
            'SELECT id, message FROM chat_messages
             WHERE channel = "direct" AND is_edited = 1 AND is_deleted = 0
               AND ((sender_id = ? AND receiver_id = ?) OR (sender_id = ? AND receiver_id = ?))
             ORDER BY id DESC LIMIT 100'
        );
        $eStmt->execute([$currentUserId, $peerId, $peerId, $currentUserId]);

        $dStmt = self::db()->prepare(
            'SELECT id FROM chat_messages
             WHERE channel = "direct" AND is_deleted = 1
               AND ((sender_id = ? AND receiver_id = ?) OR (sender_id = ? AND receiver_id = ?))
             ORDER BY id DESC LIMIT 100'
        );
        $dStmt->execute([$currentUserId, $peerId, $peerId, $currentUserId]);

        return [
            'edited'      => array_map(static fn($r) => ['id' => (int)$r['id'], 'message' => (string)$r['message']], $eStmt->fetchAll()),
            'deleted_ids' => array_map('intval', array_column($dStmt->fetchAll(), 'id')),
        ];
    }

    /**
     * Find a single chat message by ID (for authorized attachment streaming).
     */
    public static function findById(int $id): ?array
    {
        $stmt = self::db()->prepare('SELECT * FROM chat_messages WHERE id = ? LIMIT 1');
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    /**
     * Send a message (with optional attachment metadata) to #All-Team or a specific colleague.
     */
    public static function send(
        int $senderId,
        string $channel,
        ?int $receiverId,
        string $message,
        ?array $attachment = null
    ): int {
        $stmt = self::db()->prepare(
            'INSERT INTO chat_messages (sender_id, receiver_id, channel, message, attachment_path, attachment_name, attachment_type, attachment_size, is_read)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)'
        );
        $isTeam = ($channel === 'team');
        $stmt->execute([
            $senderId,
            $isTeam ? null : $receiverId,
            $isTeam ? 'team' : 'direct',
            $message,
            $attachment['path'] ?? null,
            $attachment['name'] ?? null,
            $attachment['type'] ?? null,
            $attachment['size'] ?? null,
            $isTeam ? 1 : 0,
        ]);
        return (int)self::db()->lastInsertId();
    }
}
