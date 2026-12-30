<?php
declare(strict_types=1);

final class Task extends BaseModel
{
    public static function list(array $filters = [], ?array $user = null): array
    {
        [$scopeSql, $params] = RBAC::scopeSql('t.assigned_to', $user);
        $where = [$scopeSql];

        if (!empty($filters['status'])) {
            $where[] = 't.status = ?';
            $params[] = $filters['status'];
        }
        if (!empty($filters['priority'])) {
            $where[] = 't.priority = ?';
            $params[] = $filters['priority'];
        }
        if (!empty($filters['search'])) {
            $where[] = '(t.title LIKE ? OR t.description LIKE ?)';
            $term = '%' . $filters['search'] . '%';
            array_push($params, $term, $term);
        }

        $sql = 'SELECT t.*, u.name AS assigned_to_name, ab.name AS assigned_by_name
                FROM tasks t
                LEFT JOIN users u ON u.id = t.assigned_to
                LEFT JOIN users ab ON ab.id = t.assigned_by
                WHERE ' . implode(' AND ', $where) . '
                ORDER BY FIELD(t.status, "pending", "in_progress", "completed", "cancelled"), t.due_date ASC';

        $stmt = self::db()->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public static function upcoming(?array $user = null, int $limit = 6): array
    {
        $safeLimit = max(1, min(100, $limit));
        [$scopeSql, $params] = RBAC::scopeSql('t.assigned_to', $user);
        $sql = "SELECT t.*, u.name AS assigned_to_name
                FROM tasks t
                LEFT JOIN users u ON u.id = t.assigned_to
                WHERE {$scopeSql} AND t.status IN ('pending', 'in_progress')
                ORDER BY t.due_date ASC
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

    public static function find(int $id): ?array
    {
        $stmt = self::db()->prepare('SELECT * FROM tasks WHERE id = ? LIMIT 1');
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function create(array $data, int $actorId): int
    {
        $stmt = self::db()->prepare(
            'INSERT INTO tasks (title, description, task_type, priority, status, due_date, reminder_at, assigned_to, assigned_by, related_type, related_id)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
        );
        $stmt->execute([
            $data['title'],
            $data['description'] ?: null,
            $data['task_type'] ?: 'follow_up',
            $data['priority'] ?: 'medium',
            $data['status'] ?: 'pending',
            $data['due_date'],
            $data['reminder_at'] ?: null,
            $data['assigned_to'] ?: $actorId,
            $actorId,
            $data['related_type'] ?: null,
            $data['related_id'] ?: null,
        ]);
        $id = (int)self::db()->lastInsertId();
        $assignedTo = (int)($data['assigned_to'] ?: $actorId);
        if ($assignedTo !== $actorId) {
            Notification::create($assignedTo, 'New Task Assigned', "Task '{$data['title']}' is due on {$data['due_date']}.", route_url('tasks'));
        }
        return $id;
    }

    public static function updateStatus(int $id, string $status, int $actorId): void
    {
        $task = self::find($id);
        $completedAt = $status === 'completed' ? date('Y-m-d H:i:s') : null;
        $stmt = self::db()->prepare('UPDATE tasks SET status = ?, completed_at = ? WHERE id = ?');
        $stmt->execute([$status, $completedAt, $id]);

        if ($status === 'completed' && $task && !empty($task['related_type']) && !empty($task['related_id'])) {
            Activity::log(
                'task_completed',
                'Task Completed: ' . $task['title'],
                $task['description'] ?? 'Follow-up task marked completed.',
                $task['related_type'],
                (int)$task['related_id'],
                $actorId
            );
        }
    }

    public static function delete(int $id): void
    {
        self::db()->prepare('DELETE FROM tasks WHERE id = ?')->execute([$id]);
    }

    /**
     * Fetch all tasks due in a given YYYY-MM month (RBAC-scoped).
     */
    public static function forMonth(string $ym, ?array $user = null): array
    {
        [$scopeSql, $params] = RBAC::scopeSql('t.assigned_to', $user);
        $start = $ym . '-01 00:00:00';
        $end   = date('Y-m-t 23:59:59', strtotime($start));

        $stmt = self::db()->prepare(
            "SELECT t.*, u.name AS assigned_to_name
             FROM tasks t
             LEFT JOIN users u ON u.id = t.assigned_to
             WHERE {$scopeSql} AND t.due_date BETWEEN ? AND ?
             ORDER BY t.due_date ASC"
        );
        $stmt->execute(array_merge($params, [$start, $end]));
        return $stmt->fetchAll();
    }
}
