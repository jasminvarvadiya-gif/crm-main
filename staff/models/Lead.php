<?php
declare(strict_types=1);

final class Lead extends BaseModel
{
    public static function list(array $filters = [], ?array $user = null): array
    {
        [$scopeSql, $params] = RBAC::scopeSql('l.owner_id', $user);
        $where = [$scopeSql, 'l.deleted_at IS NULL'];

        if (!empty($filters['search'])) {
            $where[] = '(l.full_name LIKE ? OR l.company_name LIKE ? OR l.email LIKE ? OR l.phone LIKE ?)';
            $term = '%' . $filters['search'] . '%';
            array_push($params, $term, $term, $term, $term);
        }
        if (!empty($filters['status'])) {
            $where[] = 'l.status = ?';
            $params[] = $filters['status'];
        }
        if (!empty($filters['priority'])) {
            $where[] = 'l.priority = ?';
            $params[] = $filters['priority'];
        }
        if (!empty($filters['source_id'])) {
            $where[] = 'l.lead_source_id = ?';
            $params[] = (int)$filters['source_id'];
        }

        $sql = 'SELECT l.*, ls.name AS source_name, ls.color AS source_color,
                       u.name AS owner_name, ab.name AS assigned_by_name
                FROM leads l
                LEFT JOIN lead_sources ls ON ls.id = l.lead_source_id
                LEFT JOIN users u ON u.id = l.owner_id
                LEFT JOIN users ab ON ab.id = l.assigned_by
                WHERE ' . implode(' AND ', $where) . '
                ORDER BY l.created_at DESC';

        $stmt = self::db()->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public static function find(int $id): ?array
    {
        $stmt = self::db()->prepare(
            'SELECT l.*, ls.name AS source_name, ls.color AS source_color,
                    u.name AS owner_name, ab.name AS assigned_by_name
             FROM leads l
             LEFT JOIN lead_sources ls ON ls.id = l.lead_source_id
             LEFT JOIN users u ON u.id = l.owner_id
             LEFT JOIN users ab ON ab.id = l.assigned_by
             WHERE l.id = ? AND l.deleted_at IS NULL LIMIT 1'
        );
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function create(array $data, int $actorId): int
    {
        $stmt = self::db()->prepare(
            'INSERT INTO leads (full_name, company_name, email, phone, job_title, lead_source_id, status, priority, estimated_value, owner_id, assigned_by, created_by, notes)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
        );
        $ownerId = $data['owner_id'] ?: $actorId;
        $stmt->execute([
            $data['full_name'],
            $data['company_name'] ?: null,
            $data['email'] ?: null,
            $data['phone'] ?: null,
            $data['job_title'] ?: null,
            $data['lead_source_id'] ?: null,
            $data['status'] ?: 'new',
            $data['priority'] ?: 'medium',
            (float)($data['estimated_value'] ?? 0),
            $ownerId,
            $actorId,
            $actorId,
            $data['notes'] ?: null,
        ]);
        $leadId = (int)self::db()->lastInsertId();

        Activity::log('note', 'Lead Created', 'Lead captured in system.', 'lead', $leadId, $actorId);
        if ((int)$ownerId !== $actorId) {
            Notification::create((int)$ownerId, 'New Lead Assigned', "Lead '{$data['full_name']}' was assigned to you.", route_url('leads/show', ['id' => $leadId]));
        }
        return $leadId;
    }

    public static function update(int $id, array $data, int $actorId): void
    {
        $existing = self::find($id);
        $stmt = self::db()->prepare(
            'UPDATE leads
             SET full_name = ?, company_name = ?, email = ?, phone = ?, job_title = ?,
                 lead_source_id = ?, status = ?, priority = ?, estimated_value = ?, owner_id = ?, notes = ?
             WHERE id = ?'
        );
        $stmt->execute([
            $data['full_name'],
            $data['company_name'] ?: null,
            $data['email'] ?: null,
            $data['phone'] ?: null,
            $data['job_title'] ?: null,
            $data['lead_source_id'] ?: null,
            $data['status'],
            $data['priority'],
            (float)($data['estimated_value'] ?? 0),
            $data['owner_id'] ?: $actorId,
            $data['notes'] ?: null,
            $id,
        ]);

        if ($existing && $existing['status'] !== $data['status']) {
            Activity::log(
                'status_change',
                'Lead Status Updated',
                "Status changed from {$existing['status']} to {$data['status']}.",
                'lead',
                $id,
                $actorId
            );
        }
    }

    public static function delete(int $id): void
    {
        self::db()->prepare('UPDATE leads SET deleted_at = NOW() WHERE id = ?')->execute([$id]);
    }

    /**
     * Round-Robin Lead Auto-Assignment across active Team Members visible to the Manager/Admin.
     * Redistributes unassigned leads or leads with status = 'new' evenly.
     */
    public static function roundRobinAssign(array $actor): int
    {
        $pdo = self::db();
        $candidates = array_values(array_filter(
            RBAC::assignableUsers($actor),
            static fn($u) => $u['role'] === ROLE_MEMBER
        ));
        if (empty($candidates)) {
            $candidates = RBAC::assignableUsers($actor);
        }
        if (empty($candidates)) {
            return 0;
        }

        [$scopeSql, $params] = RBAC::scopeSql('owner_id', $actor);
        $stmt = $pdo->prepare(
            "SELECT id, full_name FROM leads
             WHERE deleted_at IS NULL
               AND status = 'new'
               AND ({$scopeSql} OR owner_id IS NULL)
             ORDER BY id ASC"
        );
        $stmt->execute($params);
        $leads = $stmt->fetchAll();

        $upd = $pdo->prepare('UPDATE leads SET owner_id = ?, assigned_by = ? WHERE id = ?');
        $count = 0;
        $totalMembers = count($candidates);

        foreach ($leads as $idx => $lead) {
            $assignee = $candidates[$idx % $totalMembers];
            $upd->execute([(int)$assignee['id'], (int)$actor['id'], (int)$lead['id']]);
            Activity::log(
                'status_change',
                'Lead Auto-Assigned',
                "Assigned to {$assignee['name']} via round-robin distribution.",
                'lead',
                (int)$lead['id'],
                (int)$actor['id']
            );
            if ((int)$assignee['id'] !== (int)$actor['id']) {
                Notification::create(
                    (int)$assignee['id'],
                    'Lead Assigned (Round-Robin)',
                    "Lead '{$lead['full_name']}' was assigned to you.",
                    route_url('leads/show', ['id' => $lead['id']])
                );
            }
            $count++;
        }

        return $count;
    }

    /**
     * Module 03 -> 04/05/06 Conversion Workflow:
     * Converts a Lead into Company + Contact + optional Deal atomically.
     */
    public static function convert(int $leadId, array $options, int $actorId): array
    {
        $pdo = self::db();
        $lead = self::find($leadId);
        if (!$lead || $lead['status'] === 'converted') {
            throw new RuntimeException('Lead not found or already converted.');
        }

        $pdo->beginTransaction();
        try {
            $ownerId = (int)($lead['owner_id'] ?: $actorId);
            $companyId = null;

            // 1. Create or reuse Company if company_name exists
            $companyName = trim((string)($options['company_name'] ?? $lead['company_name'] ?? ''));
            if ($companyName !== '') {
                $findCo = $pdo->prepare('SELECT id FROM companies WHERE name = ? LIMIT 1');
                $findCo->execute([$companyName]);
                $existingCo = $findCo->fetch();
                if ($existingCo) {
                    $companyId = (int)$existingCo['id'];
                } else {
                    $coStmt = $pdo->prepare(
                        'INSERT INTO companies (name, phone, email, owner_id, created_by, notes)
                         VALUES (?, ?, ?, ?, ?, ?)'
                    );
                    $coStmt->execute([
                        $companyName,
                        $lead['phone'] ?: null,
                        $lead['email'] ?: null,
                        $ownerId,
                        $actorId,
                        'Converted from Lead #' . $leadId,
                    ]);
                    $companyId = (int)$pdo->lastInsertId();
                    Activity::log('conversion', 'Company Created from Lead', "Created from lead {$lead['full_name']}.", 'company', $companyId, $actorId);
                }
            }

            // 2. Create Contact
            $parts = preg_split('/\s+/', trim($lead['full_name']), 2);
            $firstName = $parts[0] ?? $lead['full_name'];
            $lastName = $parts[1] ?? '—';

            $cStmt = $pdo->prepare(
                'INSERT INTO contacts (company_id, first_name, last_name, email, phone, job_title, lead_source_id, owner_id, created_by, notes)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
            );
            $cStmt->execute([
                $companyId,
                $firstName,
                $lastName,
                $lead['email'] ?: null,
                $lead['phone'] ?: null,
                $lead['job_title'] ?: null,
                $lead['lead_source_id'] ?: null,
                $ownerId,
                $actorId,
                $lead['notes'] ?: null,
            ]);
            $contactId = (int)$pdo->lastInsertId();
            Activity::log('conversion', 'Contact Converted from Lead', "Converted from Lead #{$leadId}.", 'contact', $contactId, $actorId);

            // 3. Optionally create Deal
            $dealId = null;
            if (!empty($options['create_deal'])) {
                $firstStage = $pdo->query('SELECT id FROM pipeline_stages WHERE is_active = 1 ORDER BY sort_order ASC LIMIT 1')->fetch();
                $stageId = (int)($firstStage['id'] ?? 1);
                $dealTitle = trim((string)($options['deal_title'] ?? '')) ?: ($lead['full_name'] . ' — Opportunity');
                $dealValue = (float)($options['deal_value'] ?? $lead['estimated_value'] ?? 0);

                $dStmt = $pdo->prepare(
                    'INSERT INTO deals (title, company_id, contact_id, lead_id, stage_id, value, priority, owner_id, created_by, description)
                     VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
                );
                $dStmt->execute([
                    $dealTitle,
                    $companyId,
                    $contactId,
                    $leadId,
                    $stageId,
                    $dealValue,
                    $lead['priority'] ?? 'medium',
                    $ownerId,
                    $actorId,
                    'Converted from Lead #' . $leadId,
                ]);
                $dealId = (int)$pdo->lastInsertId();
                Activity::log('conversion', 'Deal Created from Lead', "Opportunity created with value $" . number_format($dealValue, 2), 'deal', $dealId, $actorId);
            }

            // 4. Mark Lead as converted
            $upd = $pdo->prepare(
                'UPDATE leads
                 SET status = "converted", converted_company_id = ?, converted_contact_id = ?, converted_deal_id = ?, converted_at = NOW()
                 WHERE id = ?'
            );
            $upd->execute([$companyId, $contactId, $dealId, $leadId]);

            Activity::log('conversion', 'Lead Converted', "Lead converted to Contact #{$contactId}" . ($companyId ? ", Company #{$companyId}" : '') . ($dealId ? ", Deal #{$dealId}" : ''), 'lead', $leadId, $actorId);

            $pdo->commit();
            return ['company_id' => $companyId, 'contact_id' => $contactId, 'deal_id' => $dealId];
        } catch (Throwable $e) {
            $pdo->rollBack();
            throw $e;
        }
    }
}
