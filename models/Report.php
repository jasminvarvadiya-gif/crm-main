<?php
declare(strict_types=1);

/**
 * Reports, Dashboard KPIs & Global Cross-Module Search Model
 * Keeps 100% of SQL queries strictly inside the Model layer (zero SQL in Controllers).
 */
final class Report extends BaseModel
{
    public static function dashboardKpis(array $user): array
    {
        $pdo = self::db();
        [$leadScope, $leadParams]       = RBAC::scopeSql('owner_id', $user);
        [$dealScope, $dealParams]       = RBAC::scopeSql('d.owner_id', $user);
        [$taskScope, $taskParams]       = RBAC::scopeSql('assigned_to', $user);
        [$contactScope, $contactParams] = RBAC::scopeSql('owner_id', $user);

        $stmt = $pdo->prepare("SELECT COUNT(*) FROM leads WHERE {$leadScope} AND deleted_at IS NULL AND status != 'converted'");
        $stmt->execute($leadParams);
        $activeLeads = (int)$stmt->fetchColumn();

        $stmt = $pdo->prepare("SELECT COUNT(*) FROM contacts WHERE {$contactScope} AND deleted_at IS NULL");
        $stmt->execute($contactParams);
        $totalContacts = (int)$stmt->fetchColumn();

        $stmt = $pdo->prepare(
            "SELECT COALESCE(SUM(d.value), 0) AS pipeline_val, COUNT(*) AS open_deals
             FROM deals d
             JOIN pipeline_stages ps ON ps.id = d.stage_id
             WHERE {$dealScope} AND d.deleted_at IS NULL AND ps.stage_type = 'open'"
        );
        $stmt->execute($dealParams);
        $openPipeline = $stmt->fetch() ?: ['pipeline_val' => 0, 'open_deals' => 0];

        $stmt = $pdo->prepare(
            "SELECT COALESCE(SUM(d.value), 0) AS won_val, COUNT(*) AS won_count
             FROM deals d
             JOIN pipeline_stages ps ON ps.id = d.stage_id
             WHERE {$dealScope} AND d.deleted_at IS NULL AND ps.stage_type = 'won'"
        );
        $stmt->execute($dealParams);
        $wonStats = $stmt->fetch() ?: ['won_val' => 0, 'won_count' => 0];

        $stmt = $pdo->prepare("SELECT COUNT(*) FROM tasks WHERE {$taskScope} AND status IN ('pending','in_progress') AND due_date < NOW()");
        $stmt->execute($taskParams);
        $overdueTasks = (int)$stmt->fetchColumn();

        return [
            'active_leads'   => $activeLeads,
            'total_contacts' => $totalContacts,
            'open_deals'     => (int)$openPipeline['open_deals'],
            'pipeline_value' => (float)$openPipeline['pipeline_val'],
            'won_deals'      => (int)$wonStats['won_count'],
            'won_value'      => (float)$wonStats['won_val'],
            'overdue_tasks'  => $overdueTasks,
        ];
    }

    public static function pipelineBreakdown(array $user): array
    {
        [$dealScope, $dealParams] = RBAC::scopeSql('d.owner_id', $user);
        $stmt = self::db()->prepare(
            "SELECT ps.id, ps.name, ps.color, ps.probability, ps.stage_type,
                    COUNT(d.id) AS deal_count,
                    COALESCE(SUM(d.value), 0) AS total_value,
                    COALESCE(SUM(d.value), 0) AS stage_value,
                    COALESCE(SUM(d.value * ps.probability / 100), 0) AS weighted_value
             FROM pipeline_stages ps
             LEFT JOIN deals d ON d.stage_id = ps.id AND d.deleted_at IS NULL AND {$dealScope}
             WHERE ps.is_active = 1
             GROUP BY ps.id
             ORDER BY ps.sort_order"
        );
        $stmt->execute($dealParams);
        return $stmt->fetchAll();
    }

    public static function leadsBySource(array $user): array
    {
        [$leadScope, $leadParams] = RBAC::scopeSql('l.owner_id', $user);
        $stmt = self::db()->prepare(
            "SELECT COALESCE(ls.name, 'Direct / Unassigned') AS source_name,
                    COALESCE(ls.color, '#64748b') AS color,
                    COUNT(l.id) AS total_leads,
                    SUM(CASE WHEN l.status = 'converted' THEN 1 ELSE 0 END) AS converted_leads,
                    COALESCE(SUM(l.estimated_value), 0) AS est_value
             FROM leads l
             LEFT JOIN lead_sources ls ON ls.id = l.lead_source_id
             WHERE {$leadScope} AND l.deleted_at IS NULL
             GROUP BY ls.id, ls.name, ls.color
             ORDER BY total_leads DESC"
        );
        $stmt->execute($leadParams);
        return $stmt->fetchAll();
    }

    public static function teamPerformance(array $user): array
    {
        [$userScope, $userParams] = RBAC::scopeSql('u.id', $user);
        $stmt = self::db()->prepare(
            "SELECT u.id, u.name, u.role, u.job_title,
                    (SELECT COUNT(*) FROM leads l WHERE l.owner_id = u.id AND l.deleted_at IS NULL) AS leads_count,
                    (SELECT COUNT(*) FROM deals d JOIN pipeline_stages ps ON ps.id = d.stage_id WHERE d.owner_id = u.id AND d.deleted_at IS NULL AND ps.stage_type = 'won') AS won_deals,
                    (SELECT COALESCE(SUM(d.value), 0) FROM deals d JOIN pipeline_stages ps ON ps.id = d.stage_id WHERE d.owner_id = u.id AND d.deleted_at IS NULL AND ps.stage_type = 'won') AS won_revenue,
                    (SELECT COUNT(*) FROM tasks t WHERE t.assigned_to = u.id AND t.status = 'completed') AS completed_tasks,
                    (SELECT COUNT(*) FROM activities a WHERE a.user_id = u.id) AS activities_logged
             FROM users u
             WHERE {$userScope} AND u.is_active = 1
             ORDER BY won_revenue DESC, activities_logged DESC"
        );
        $stmt->execute($userParams);
        return $stmt->fetchAll();
    }

    public static function activityBreakdown(array $user): array
    {
        [$actScope, $actParams] = RBAC::scopeSql('a.user_id', $user);
        $stmt = self::db()->prepare(
            "SELECT a.activity_type, COUNT(*) AS cnt
             FROM activities a
             WHERE {$actScope}
             GROUP BY a.activity_type
             ORDER BY cnt DESC"
        );
        $stmt->execute($actParams);
        return $stmt->fetchAll();
    }

    /**
     * Global Cross-Module Search (strictly respects RBAC::scopeSql() and soft deletes).
     */
    public static function globalSearch(string $query, array $user): array
    {
        $term = '%' . trim($query) . '%';
        $pdo = self::db();

        [$leadScope, $leadParams] = RBAC::scopeSql('owner_id', $user);
        $lStmt = $pdo->prepare("SELECT id, full_name, company_name, email, status FROM leads WHERE {$leadScope} AND deleted_at IS NULL AND (full_name LIKE ? OR company_name LIKE ? OR email LIKE ? OR phone LIKE ?) LIMIT 15");
        $lStmt->execute(array_merge($leadParams, [$term, $term, $term, $term]));

        [$cScope, $cParams] = RBAC::scopeSql('owner_id', $user);
        $cStmt = $pdo->prepare("SELECT id, first_name, last_name, email, phone, status FROM contacts WHERE {$cScope} AND deleted_at IS NULL AND (first_name LIKE ? OR last_name LIKE ? OR email LIKE ? OR phone LIKE ?) LIMIT 15");
        $cStmt->execute(array_merge($cParams, [$term, $term, $term, $term]));

        [$coScope, $coParams] = RBAC::scopeSql('owner_id', $user);
        $coStmt = $pdo->prepare("SELECT id, name, industry, email, phone FROM companies WHERE {$coScope} AND deleted_at IS NULL AND (name LIKE ? OR industry LIKE ? OR email LIKE ? OR phone LIKE ?) LIMIT 15");
        $coStmt->execute(array_merge($coParams, [$term, $term, $term, $term]));

        [$dScope, $dParams] = RBAC::scopeSql('d.owner_id', $user);
        $dStmt = $pdo->prepare("SELECT d.id, d.title, d.value, ps.name AS stage_name FROM deals d JOIN pipeline_stages ps ON ps.id = d.stage_id WHERE {$dScope} AND d.deleted_at IS NULL AND d.title LIKE ? LIMIT 15");
        $dStmt->execute(array_merge($dParams, [$term]));

        return [
            'leads'     => $lStmt->fetchAll(),
            'contacts'  => $cStmt->fetchAll(),
            'companies' => $coStmt->fetchAll(),
            'deals'     => $dStmt->fetchAll(),
        ];
    }
}
