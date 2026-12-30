<?php
declare(strict_types=1);

final class Activity extends BaseModel
{
    public static function log(
        string $type,
        string $subject,
        ?string $description,
        string $relatedType,
        int $relatedId,
        ?int $userId,
        ?string $outcome = null,
        ?string $scheduledAt = null,
        ?int $durationMinutes = null
    ): int {
        $stmt = self::db()->prepare(
            'INSERT INTO activities (activity_type, subject, description, outcome, scheduled_at, duration_minutes, related_type, related_id, user_id)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)'
        );
        $stmt->execute([
            $type,
            $subject,
            $description,
            $outcome,
            $scheduledAt,
            $durationMinutes,
            $relatedType,
            $relatedId,
            $userId,
        ]);
        return (int)self::db()->lastInsertId();
    }

    public static function forEntity(string $relatedType, int $relatedId): array
    {
        $stmt = self::db()->prepare(
            'SELECT a.*, u.name AS user_name, u.avatar_color
             FROM activities a
             LEFT JOIN users u ON u.id = a.user_id
             WHERE a.related_type = ? AND a.related_id = ?
             ORDER BY a.created_at DESC, a.id DESC'
        );
        $stmt->execute([$relatedType, $relatedId]);
        return $stmt->fetchAll();
    }

    /**
     * Account-level aggregated timeline for a Company (Company + its Contacts + its Deals).
     */
    public static function forCompanyAccount(int $companyId): array
    {
        $sql = 'SELECT a.*, u.name AS user_name, u.avatar_color
                FROM activities a
                LEFT JOIN users u ON u.id = a.user_id
                WHERE (a.related_type = "company" AND a.related_id = ?)
                   OR (a.related_type = "contact" AND a.related_id IN (SELECT id FROM contacts WHERE company_id = ?))
                   OR (a.related_type = "deal" AND a.related_id IN (SELECT id FROM deals WHERE company_id = ?))
                ORDER BY a.created_at DESC, a.id DESC
                LIMIT 50';
        $stmt = self::db()->prepare($sql);
        $stmt->execute([$companyId, $companyId, $companyId]);
        return $stmt->fetchAll();
    }

    public static function recent(array $filters = [], ?array $user = null, int $limit = 60): array
    {
        [$scopeSql, $params] = RBAC::scopeSql('a.user_id', $user);
        $where = [$scopeSql];

        if (!empty($filters['type'])) {
            $where[] = 'a.activity_type = ?';
            $params[] = $filters['type'];
        }
        if (!empty($filters['related_type'])) {
            $where[] = 'a.related_type = ?';
            $params[] = $filters['related_type'];
        }

        $safeLimit = max(1, min(200, $limit));
        $sql = "SELECT a.*, u.name AS user_name, u.avatar_color
                FROM activities a
                LEFT JOIN users u ON u.id = a.user_id
                WHERE " . implode(' AND ', $where) . "
                ORDER BY a.created_at DESC, a.id DESC
                LIMIT ?";
        $stmt = self::db()->prepare($sql);
        $i = 1;
        foreach ($params as $val) {
            $stmt->bindValue($i++, $val);
        }
        $stmt->bindValue($i, $safeLimit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public static function forUser(int $userId, int $limit = 20): array
    {
        $safeLimit = max(1, min(200, $limit));
        $stmt = self::db()->prepare(
            'SELECT a.*, u.name AS user_name
             FROM activities a
             LEFT JOIN users u ON u.id = a.user_id
             WHERE a.user_id = ?
             ORDER BY a.created_at DESC, a.id DESC
             LIMIT ?'
        );
        $stmt->bindValue(1, $userId, PDO::PARAM_INT);
        $stmt->bindValue(2, $safeLimit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }
}
