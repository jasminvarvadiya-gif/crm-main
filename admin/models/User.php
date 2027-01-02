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

    public static function updateProfile(int $id, array $data): void
    {
        self::db()->prepare(
            'UPDATE users
             SET name = ?, phone = ?, job_title = ?, department = ?, location = ?, bio = ?, avatar_color = ?
             WHERE id = ?'
        )->execute([
            $data['name'],
            $data['phone'] ?: null,
            $data['job_title'] ?: null,
            $data['department'] ?: null,
            $data['location'] ?: null,
            $data['bio'] ?: null,
            $data['avatar_color'] ?: '#0f4c45',
            $id,
        ]);
    }

    public static function updateAvatar(int $id, ?string $avatarPath): void
    {
        self::db()->prepare('UPDATE users SET avatar_path = ? WHERE id = ?')->execute([$avatarPath, $id]);
    }

    public static function updatePreferences(int $id, string $themeMode, string $themeColor, ?string $customColor, int $notifyEmail, int $notifyTasks): void
    {
        self::db()->prepare(
            'UPDATE users SET theme_mode = ?, theme_color = ?, custom_color = ?, notify_email = ?, notify_tasks = ? WHERE id = ?'
        )->execute([$themeMode, $themeColor, $customColor, $notifyEmail, $notifyTasks, $id]);
    }

    public static function updateThemeMode(int $id, string $themeMode): void
    {
        self::db()->prepare('UPDATE users SET theme_mode = ? WHERE id = ?')->execute([$themeMode, $id]);
    }

    public static function updatePassword(int $id, string $newPassword): void
    {
        self::db()->prepare('UPDATE users SET password_hash = ? WHERE id = ?')
            ->execute([password_hash($newPassword, PASSWORD_DEFAULT), $id]);
    }

    public static function securityLogsFor(int $id, int $limit = 10): array
    {
        $safeLimit = max(1, min(100, $limit));
        $stmt = self::db()->prepare('SELECT event_type, ip_address, details, created_at FROM security_logs WHERE user_id = ? ORDER BY created_at DESC LIMIT ?');
        $stmt->bindValue(1, $id, PDO::PARAM_INT);
        $stmt->bindValue(2, $safeLimit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public static function directoryFor(array $user): array
    {
        if ($user['role'] === ROLE_ADMIN) {
            return self::db()->query("SELECT id, name, email, role, job_title, avatar_color, avatar_path FROM users WHERE is_active = 1 ORDER BY FIELD(role,'admin','manager','member'), name LIMIT 12")->fetchAll();
        }
        if ($user['role'] === ROLE_MANAGER) {
            $stmt = self::db()->prepare('SELECT id, name, email, role, job_title, avatar_color, avatar_path FROM users WHERE manager_id = ? AND is_active = 1 ORDER BY name');
            $stmt->execute([(int)$user['id']]);
            return $stmt->fetchAll();
        }
        return [];
    }
}
