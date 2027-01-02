<?php
declare(strict_types=1);

/**
 * Role-Based Access Control & 3-Level Organizational Hierarchy
 * Level 1: Administrator (admin)   -> Full system visibility & admin panel
 * Level 2: Manager (manager)       -> Own records + all direct Team Members' records
 * Level 3: Team Member (member)    -> Assigned/owned records only
 */
final class RBAC
{
    public static function isAdmin(?array $user = null): bool
    {
        $user = $user ?? Auth::user();
        return ($user['role'] ?? '') === ROLE_ADMIN;
    }

    public static function isManager(?array $user = null): bool
    {
        $user = $user ?? Auth::user();
        return ($user['role'] ?? '') === ROLE_MANAGER;
    }

    public static function isManagerOrAdmin(?array $user = null): bool
    {
        $user = $user ?? Auth::user();
        return in_array($user['role'] ?? '', [ROLE_ADMIN, ROLE_MANAGER], true);
    }

    public static function requireAdmin(): array
    {
        $user = Auth::requireAuth();
        if (!self::isAdmin($user)) {
            Response::flash('error', 'Access denied. Administrator (Level 1) privileges required.');
            Response::redirect(route_url('dashboard'));
        }
        return $user;
    }

    private static array $visibleIdsCache = [];

    /**
     * Return array of user IDs visible to the current user based on hierarchy.
     * Returns null for Admin (unrestricted visibility).
     */
    public static function visibleUserIds(?array $user = null): ?array
    {
        $user = $user ?? Auth::user();
        if (!$user) {
            return [];
        }

        if ($user['role'] === ROLE_ADMIN) {
            return null; // All users
        }

        $cacheKey = (int)$user['id'] . ':' . (string)$user['role'];
        if (array_key_exists($cacheKey, self::$visibleIdsCache)) {
            return self::$visibleIdsCache[$cacheKey];
        }

        $ids = [(int)$user['id']];

        if ($user['role'] === ROLE_MANAGER) {
            $pdo = Database::getInstance();
            $stmt = $pdo->prepare('SELECT id FROM users WHERE manager_id = ? AND is_active = 1');
            $stmt->execute([(int)$user['id']]);
            foreach ($stmt->fetchAll() as $row) {
                $ids[] = (int)$row['id'];
            }
        }

        $result = array_values(array_unique($ids));
        self::$visibleIdsCache[$cacheKey] = $result;
        return $result;
    }

    /**
     * Build SQL WHERE fragment and bindings for ownership scoping.
     * Example: [$sql, $params] = RBAC::scopeSql('l.owner_id');
     */
    public static function scopeSql(string $column, ?array $user = null): array
    {
        $ids = self::visibleUserIds($user);
        if ($ids === null) {
            return ['1=1', []];
        }
        if (empty($ids)) {
            return ['1=0', []];
        }
        $placeholders = implode(',', array_fill(0, count($ids), '?'));
        return ["({$column} IN ({$placeholders}))", $ids];
    }

    /**
     * Check if the current user can access a record owned by $ownerId.
     */
    public static function canAccessOwner(?int $ownerId, ?array $user = null): bool
    {
        $ids = self::visibleUserIds($user);
        if ($ids === null) {
            return true;
        }
        return $ownerId !== null && in_array($ownerId, $ids, true);
    }

    /**
     * Return assignable users dropdown list respecting hierarchy:
     * Admin -> all active users
     * Manager -> self + their team members
     * Member -> self only
     */
    public static function assignableUsers(?array $user = null): array
    {
        $user = $user ?? Auth::user();
        $pdo = Database::getInstance();

        $ids = self::visibleUserIds($user);
        if ($ids === null) {
            return $pdo->query('SELECT id, name, role, job_title FROM users WHERE is_active = 1 ORDER BY role, name')->fetchAll();
        }
        if (empty($ids)) {
            return [];
        }
        $placeholders = implode(',', array_fill(0, count($ids), '?'));
        $stmt = $pdo->prepare("SELECT id, name, role, job_title FROM users WHERE id IN ({$placeholders}) AND is_active = 1 ORDER BY role, name");
        $stmt->execute($ids);
        return $stmt->fetchAll();
    }
}
