<?php
declare(strict_types=1);

final class User extends BaseModel
{
    public static function all(): array
    {
        $sql = 'SELECT u.*, m.name AS manager_name,
                       (SELECT COUNT(*) FROM users sub WHERE sub.manager_id = u.id) AS team_count
                FROM users u
                LEFT JOIN users m ON m.id = u.manager_id
                ORDER BY FIELD(u.role, "admin", "manager", "member"), u.name ASC';
        return self::db()->query($sql)->fetchAll();
    }

    public static function find(int $id): ?array
    {
        $stmt = self::db()->prepare('SELECT * FROM users WHERE id = ? LIMIT 1');
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function managersAndAdmins(): array
    {
        return self::db()->query(
            'SELECT id, name, role FROM users WHERE role IN ("admin", "manager") AND is_active = 1 ORDER BY role, name'
        )->fetchAll();
    }

    public static function create(array $data): int
    {
        $stmt = self::db()->prepare(
            'INSERT INTO users (name, email, password_hash, role, manager_id, phone, job_title, avatar_color, is_active)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)'
        );
        $stmt->execute([
            $data['name'],
            strtolower($data['email']),
            password_hash($data['password'], PASSWORD_DEFAULT),
            $data['role'],
            $data['manager_id'] ?: null,
            $data['phone'] ?: null,
            $data['job_title'] ?: null,
            $data['avatar_color'] ?: '#2563eb',
            (int)($data['is_active'] ?? 1),
        ]);
        return (int)self::db()->lastInsertId();
    }

    public static function update(int $id, array $data): void
    {
        $fields = 'name = ?, email = ?, role = ?, manager_id = ?, phone = ?, job_title = ?, is_active = ?';
        $params = [
            $data['name'],
            strtolower($data['email']),
            $data['role'],
            $data['manager_id'] ?: null,
            $data['phone'] ?: null,
            $data['job_title'] ?: null,
            (int)($data['is_active'] ?? 1),
        ];

        if (!empty($data['password'])) {
            $fields .= ', password_hash = ?';
            $params[] = password_hash($data['password'], PASSWORD_DEFAULT);
        }

        $params[] = $id;
        $stmt = self::db()->prepare("UPDATE users SET {$fields} WHERE id = ?");
        $stmt->execute($params);
    }

    public static function delete(int $id): void
    {
        $stmt = self::db()->prepare('DELETE FROM users WHERE id = ? AND id != 1');
        $stmt->execute([$id]);
    }
}
