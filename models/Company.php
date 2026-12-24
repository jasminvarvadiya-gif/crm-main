<?php
declare(strict_types=1);

final class Company extends BaseModel
{
    public static function list(string $search = '', ?array $user = null): array
    {
        [$scopeSql, $params] = RBAC::scopeSql('c.owner_id', $user);
        $where = [$scopeSql, 'c.deleted_at IS NULL'];

        if ($search !== '') {
            $where[] = '(c.name LIKE ? OR c.industry LIKE ? OR c.city LIKE ? OR c.email LIKE ?)';
            $term = '%' . $search . '%';
            array_push($params, $term, $term, $term, $term);
        }

        $sql = 'SELECT c.*, u.name AS owner_name,
                       (SELECT COUNT(*) FROM contacts ct WHERE ct.company_id = c.id) AS contacts_count,
                       (SELECT COUNT(*) FROM deals d WHERE d.company_id = c.id) AS deals_count,
                       (SELECT COALESCE(SUM(d.value), 0) FROM deals d WHERE d.company_id = c.id) AS total_deal_value
                FROM companies c
                LEFT JOIN users u ON u.id = c.owner_id
                WHERE ' . implode(' AND ', $where) . '
                ORDER BY c.name ASC';

        $stmt = self::db()->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public static function allForSelect(?array $user = null): array
    {
        [$scopeSql, $params] = RBAC::scopeSql('owner_id', $user);
        $stmt = self::db()->prepare("SELECT id, name FROM companies WHERE {$scopeSql} AND deleted_at IS NULL ORDER BY name ASC");
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public static function find(int $id): ?array
    {
        $stmt = self::db()->prepare(
            'SELECT c.*, u.name AS owner_name
             FROM companies c
             LEFT JOIN users u ON u.id = c.owner_id
             WHERE c.id = ? AND c.deleted_at IS NULL LIMIT 1'
        );
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function create(array $data, int $actorId): int
    {
        $stmt = self::db()->prepare(
            'INSERT INTO companies (name, industry, website, phone, email, address, city, country, annual_revenue, employee_count, owner_id, created_by, notes)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
        );
        $stmt->execute([
            $data['name'],
            $data['industry'] ?: null,
            $data['website'] ?: null,
            $data['phone'] ?: null,
            $data['email'] ?: null,
            $data['address'] ?: null,
            $data['city'] ?: null,
            $data['country'] ?: null,
            $data['annual_revenue'] !== '' && $data['annual_revenue'] !== null ? (float)$data['annual_revenue'] : null,
            $data['employee_count'] !== '' && $data['employee_count'] !== null ? (int)$data['employee_count'] : null,
            $data['owner_id'] ?: $actorId,
            $actorId,
            $data['notes'] ?: null,
        ]);
        $id = (int)self::db()->lastInsertId();
        Activity::log('note', 'Company Profile Created', 'Organization added to CRM.', 'company', $id, $actorId);
        return $id;
    }

    public static function update(int $id, array $data): void
    {
        $stmt = self::db()->prepare(
            'UPDATE companies
             SET name = ?, industry = ?, website = ?, phone = ?, email = ?, address = ?, city = ?, country = ?,
                 annual_revenue = ?, employee_count = ?, owner_id = ?, notes = ?
             WHERE id = ?'
        );
        $stmt->execute([
            $data['name'],
            $data['industry'] ?: null,
            $data['website'] ?: null,
            $data['phone'] ?: null,
            $data['email'] ?: null,
            $data['address'] ?: null,
            $data['city'] ?: null,
            $data['country'] ?: null,
            $data['annual_revenue'] !== '' && $data['annual_revenue'] !== null ? (float)$data['annual_revenue'] : null,
            $data['employee_count'] !== '' && $data['employee_count'] !== null ? (int)$data['employee_count'] : null,
            $data['owner_id'] ?: null,
            $data['notes'] ?: null,
            $id,
        ]);
    }

    public static function delete(int $id): void
    {
        self::db()->prepare('UPDATE companies SET deleted_at = NOW() WHERE id = ?')->execute([$id]);
    }

    public static function contacts(int $companyId): array
    {
        $stmt = self::db()->prepare(
            'SELECT ct.*, u.name AS owner_name
             FROM contacts ct
             LEFT JOIN users u ON u.id = ct.owner_id
             WHERE ct.company_id = ?
             ORDER BY ct.first_name, ct.last_name'
        );
        $stmt->execute([$companyId]);
        return $stmt->fetchAll();
    }

    public static function deals(int $companyId): array
    {
        $stmt = self::db()->prepare(
            'SELECT d.*, ps.name AS stage_name, ps.color AS stage_color, ps.stage_type, u.name AS owner_name
             FROM deals d
             JOIN pipeline_stages ps ON ps.id = d.stage_id
             LEFT JOIN users u ON u.id = d.owner_id
             WHERE d.company_id = ?
             ORDER BY d.created_at DESC'
        );
        $stmt->execute([$companyId]);
        return $stmt->fetchAll();
    }
}
