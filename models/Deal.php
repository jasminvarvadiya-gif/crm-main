<?php
declare(strict_types=1);

final class Deal extends BaseModel
{
    public static function list(array $filters = [], ?array $user = null): array
    {
        [$scopeSql, $params] = RBAC::scopeSql('d.owner_id', $user);
        $where = [$scopeSql, 'd.deleted_at IS NULL'];

        if (!empty($filters['search'])) {
            $where[] = '(d.title LIKE ? OR c.name LIKE ? OR CONCAT(ct.first_name, " ", ct.last_name) LIKE ?)';
            $term = '%' . $filters['search'] . '%';
            array_push($params, $term, $term, $term);
        }
        if (!empty($filters['stage_id'])) {
            $where[] = 'd.stage_id = ?';
            $params[] = (int)$filters['stage_id'];
        }
        if (!empty($filters['priority'])) {
            $where[] = 'd.priority = ?';
            $params[] = $filters['priority'];
        }

        $sql = 'SELECT d.*, ps.name AS stage_name, ps.color AS stage_color, ps.probability, ps.stage_type,
                       c.name AS company_name,
                       CONCAT(ct.first_name, " ", ct.last_name) AS contact_name,
                       u.name AS owner_name
                FROM deals d
                JOIN pipeline_stages ps ON ps.id = d.stage_id
                LEFT JOIN companies c ON c.id = d.company_id
                LEFT JOIN contacts ct ON ct.id = d.contact_id
                LEFT JOIN users u ON u.id = d.owner_id
                WHERE ' . implode(' AND ', $where) . '
                ORDER BY d.updated_at DESC';

        $stmt = self::db()->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public static function find(int $id): ?array
    {
        $stmt = self::db()->prepare(
            'SELECT d.*, ps.name AS stage_name, ps.color AS stage_color, ps.probability, ps.stage_type,
                    c.name AS company_name,
                    CONCAT(ct.first_name, " ", ct.last_name) AS contact_name,
                    u.name AS owner_name
             FROM deals d
             JOIN pipeline_stages ps ON ps.id = d.stage_id
             LEFT JOIN companies c ON c.id = d.company_id
             LEFT JOIN contacts ct ON ct.id = d.contact_id
             LEFT JOIN users u ON u.id = d.owner_id
             WHERE d.id = ? AND d.deleted_at IS NULL LIMIT 1'
        );
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function create(array $data, int $actorId): int
    {
        $stageStmt = self::db()->prepare('SELECT stage_type FROM pipeline_stages WHERE id = ?');
        $stageStmt->execute([(int)$data['stage_id']]);
        $stage = $stageStmt->fetch();
        $closedAt = ($stage && in_array($stage['stage_type'], ['won', 'lost'], true)) ? date('Y-m-d H:i:s') : null;

        $stmt = self::db()->prepare(
            'INSERT INTO deals (title, company_id, contact_id, stage_id, value, priority, expected_close_date, closed_at, lost_reason, owner_id, created_by, description)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
        );
        $stmt->execute([
            $data['title'],
            $data['company_id'] ?: null,
            $data['contact_id'] ?: null,
            (int)$data['stage_id'],
            (float)($data['value'] ?? 0),
            $data['priority'] ?: 'medium',
            $data['expected_close_date'] ?: null,
            $closedAt,
            $data['lost_reason'] ?: null,
            $data['owner_id'] ?: $actorId,
            $actorId,
            $data['description'] ?: null,
        ]);
        $id = (int)self::db()->lastInsertId();
        Activity::log('note', 'Deal Created', 'Opportunity added with value ' . format_money($data['value'] ?? 0), 'deal', $id, $actorId);
        return $id;
    }

    public static function update(int $id, array $data, int $actorId): void
    {
        $existing = self::find($id);
        $stageStmt = self::db()->prepare('SELECT name, stage_type FROM pipeline_stages WHERE id = ?');
        $stageStmt->execute([(int)$data['stage_id']]);
        $stage = $stageStmt->fetch();

        $closedAt = ($stage && in_array($stage['stage_type'], ['won', 'lost'], true))
            ? ($existing['closed_at'] ?? date('Y-m-d H:i:s'))
            : null;

        $stmt = self::db()->prepare(
            'UPDATE deals
             SET title = ?, company_id = ?, contact_id = ?, stage_id = ?, value = ?, priority = ?,
                 expected_close_date = ?, closed_at = ?, lost_reason = ?, owner_id = ?, description = ?
             WHERE id = ?'
        );
        $stmt->execute([
            $data['title'],
            $data['company_id'] ?: null,
            $data['contact_id'] ?: null,
            (int)$data['stage_id'],
            (float)($data['value'] ?? 0),
            $data['priority'] ?: 'medium',
            $data['expected_close_date'] ?: null,
            $closedAt,
            $data['lost_reason'] ?: null,
            $data['owner_id'] ?: null,
            $data['description'] ?: null,
            $id,
        ]);

        if ($existing && (int)$existing['stage_id'] !== (int)$data['stage_id']) {
            Activity::log(
                'deal_stage',
                'Pipeline Stage Changed',
                "Moved from {$existing['stage_name']} to " . ($stage['name'] ?? 'New Stage'),
                'deal',
                $id,
                $actorId
            );
        }
    }

    public static function moveStage(int $dealId, int $stageId, int $actorId): bool
    {
        $existing = self::find($dealId);
        if (!$existing) {
            return false;
        }
        $stageStmt = self::db()->prepare('SELECT id, name, stage_type FROM pipeline_stages WHERE id = ?');
        $stageStmt->execute([$stageId]);
        $stage = $stageStmt->fetch();
        if (!$stage) {
            return false;
        }

        $closedAt = in_array($stage['stage_type'], ['won', 'lost'], true) ? date('Y-m-d H:i:s') : null;
        $stmt = self::db()->prepare('UPDATE deals SET stage_id = ?, closed_at = ? WHERE id = ?');
        $stmt->execute([$stageId, $closedAt, $dealId]);

        if ((int)$existing['stage_id'] !== $stageId) {
            Activity::log(
                'deal_stage',
                'Pipeline Stage Changed',
                "Moved from {$existing['stage_name']} to {$stage['name']}",
                'deal',
                $dealId,
                $actorId
            );
            if (!empty($existing['owner_id']) && (int)$existing['owner_id'] !== $actorId) {
                Notification::create((int)$existing['owner_id'], 'Deal Stage Updated', "'{$existing['title']}' moved to {$stage['name']}.", route_url('deals/show', ['id' => $dealId]));
            }
        }
        return true;
    }

    public static function delete(int $id): void
    {
        self::db()->prepare('UPDATE deals SET deleted_at = NOW() WHERE id = ?')->execute([$id]);
    }

    /**
     * Fetch open deals expected to close in a given YYYY-MM month (RBAC-scoped).
     */
    public static function closingInMonth(string $ym, ?array $user = null): array
    {
        [$scopeSql, $params] = RBAC::scopeSql('d.owner_id', $user);
        $start = $ym . '-01';
        $end   = date('Y-m-t', strtotime($start));

        $stmt = self::db()->prepare(
            "SELECT d.id, d.title, d.value, d.priority, d.expected_close_date, ps.name AS stage_name, ps.color AS stage_color, u.name AS owner_name
             FROM deals d
             JOIN pipeline_stages ps ON ps.id = d.stage_id
             LEFT JOIN users u ON u.id = d.owner_id
             WHERE {$scopeSql}
               AND d.deleted_at IS NULL
               AND d.expected_close_date BETWEEN ? AND ?
             ORDER BY d.expected_close_date ASC"
        );
        $stmt->execute(array_merge($params, [$start, $end]));
        return $stmt->fetchAll();
    }
}
