<?php
declare(strict_types=1);

final class Contact extends BaseModel
{
    public static function list(array $filters = [], ?array $user = null): array
    {
        [$scopeSql, $params] = RBAC::scopeSql('ct.owner_id', $user);
        $where = [$scopeSql, 'ct.deleted_at IS NULL'];

        if (!empty($filters['search'])) {
            $where[] = '(ct.first_name LIKE ? OR ct.last_name LIKE ? OR ct.email LIKE ? OR ct.phone LIKE ? OR c.name LIKE ?)';
            $term = '%' . $filters['search'] . '%';
            array_push($params, $term, $term, $term, $term, $term);
        }
        if (!empty($filters['status'])) {
            $where[] = 'ct.status = ?';
            $params[] = $filters['status'];
        }
        if (!empty($filters['company_id'])) {
            $where[] = 'ct.company_id = ?';
            $params[] = (int)$filters['company_id'];
        }

        $sql = 'SELECT ct.*, c.name AS company_name, ls.name AS source_name, u.name AS owner_name
                FROM contacts ct
                LEFT JOIN companies c ON c.id = ct.company_id
                LEFT JOIN lead_sources ls ON ls.id = ct.lead_source_id
                LEFT JOIN users u ON u.id = ct.owner_id
                WHERE ' . implode(' AND ', $where) . '
                ORDER BY ct.created_at DESC';

        $stmt = self::db()->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public static function allForSelect(?array $user = null): array
    {
        [$scopeSql, $params] = RBAC::scopeSql('ct.owner_id', $user);
        $stmt = self::db()->prepare(
            "SELECT ct.id, CONCAT(ct.first_name, ' ', ct.last_name) AS full_name, c.name AS company_name
             FROM contacts ct
             LEFT JOIN companies c ON c.id = ct.company_id
             WHERE {$scopeSql} AND ct.deleted_at IS NULL
             ORDER BY ct.first_name, ct.last_name"
        );
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public static function find(int $id): ?array
    {
        $stmt = self::db()->prepare(
            'SELECT ct.*, c.name AS company_name, ls.name AS source_name, u.name AS owner_name
             FROM contacts ct
             LEFT JOIN companies c ON c.id = ct.company_id
             LEFT JOIN lead_sources ls ON ls.id = ct.lead_source_id
             LEFT JOIN users u ON u.id = ct.owner_id
             WHERE ct.id = ? AND ct.deleted_at IS NULL LIMIT 1'
        );
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function create(array $data, int $actorId): int
    {
        $stmt = self::db()->prepare(
            'INSERT INTO contacts (company_id, first_name, last_name, email, phone, mobile, job_title, department, lead_source_id, owner_id, created_by, status, address, notes)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
        );
        $stmt->execute([
            $data['company_id'] ?: null,
            $data['first_name'],
            $data['last_name'],
            $data['email'] ?: null,
            $data['phone'] ?: null,
            $data['mobile'] ?: null,
            $data['job_title'] ?: null,
            $data['department'] ?: null,
            $data['lead_source_id'] ?: null,
            $data['owner_id'] ?: $actorId,
            $actorId,
            $data['status'] ?: 'active',
            $data['address'] ?: null,
            $data['notes'] ?: null,
        ]);
        $id = (int)self::db()->lastInsertId();
        Activity::log('note', 'Contact Created', 'Customer profile created.', 'contact', $id, $actorId);
        return $id;
    }

    public static function update(int $id, array $data): void
    {
        $stmt = self::db()->prepare(
            'UPDATE contacts
             SET company_id = ?, first_name = ?, last_name = ?, email = ?, phone = ?, mobile = ?,
                 job_title = ?, department = ?, lead_source_id = ?, owner_id = ?, status = ?, address = ?, notes = ?
             WHERE id = ?'
        );
        $stmt->execute([
            $data['company_id'] ?: null,
            $data['first_name'],
            $data['last_name'],
            $data['email'] ?: null,
            $data['phone'] ?: null,
            $data['mobile'] ?: null,
            $data['job_title'] ?: null,
            $data['department'] ?: null,
            $data['lead_source_id'] ?: null,
            $data['owner_id'] ?: null,
            $data['status'] ?: 'active',
            $data['address'] ?: null,
            $data['notes'] ?: null,
            $id,
        ]);
    }

    public static function delete(int $id): void
    {
        self::db()->prepare('UPDATE contacts SET deleted_at = NOW() WHERE id = ?')->execute([$id]);
    }

    public static function deals(int $contactId): array
    {
        $stmt = self::db()->prepare(
            'SELECT d.*, ps.name AS stage_name, ps.color AS stage_color, ps.stage_type
             FROM deals d
             JOIN pipeline_stages ps ON ps.id = d.stage_id
             WHERE d.contact_id = ?
             ORDER BY d.created_at DESC'
        );
        $stmt->execute([$contactId]);
        return $stmt->fetchAll();
    }
}
