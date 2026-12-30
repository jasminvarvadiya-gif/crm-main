<?php
declare(strict_types=1);

/**
 * In-App Notification Model (alerts for assignments, stage shifts & reminders)
 */
final class Notification extends BaseModel
{
    public static function create(int $userId, string $title, string $message = '', ?string $link = null): void
    {
        try {
            $stmt = self::db()->prepare(
                'INSERT INTO notifications (user_id, title, message, link, is_read)
                 VALUES (?, ?, ?, ?, 0)'
            );
            $stmt->execute([$userId, $title, $message, $link]);
        } catch (Throwable) {
            // Do not break main CRM action if notification insert fails
        }
    }

    public static function unreadCount(int $userId): int
    {
        $stmt = self::db()->prepare('SELECT COUNT(*) FROM notifications WHERE user_id = ? AND is_read = 0');
        $stmt->execute([$userId]);
        return (int)$stmt->fetchColumn();
    }

    public static function recentForUser(int $userId, int $limit = 8): array
    {
        $safeLimit = max(1, min(100, $limit));
        $stmt = self::db()->prepare(
            'SELECT * FROM notifications WHERE user_id = ? ORDER BY is_read ASC, created_at DESC LIMIT ?'
        );
        $stmt->bindValue(1, $userId, PDO::PARAM_INT);
        $stmt->bindValue(2, $safeLimit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public static function markRead(int $id, int $userId): void
    {
        self::db()->prepare('UPDATE notifications SET is_read = 1 WHERE id = ? AND user_id = ?')->execute([$id, $userId]);
    }

    public static function markAllRead(int $userId): void
    {
        self::db()->prepare('UPDATE notifications SET is_read = 1 WHERE user_id = ? AND is_read = 0')->execute([$userId]);
    }
}
