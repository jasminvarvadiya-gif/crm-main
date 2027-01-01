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
     * Global Cross-Module Search (strictly respects RBAC::scopeSql(), soft deletes & LIKE wildcard escaping).
     */
    public static function globalSearch(string $query, array $user): array
    {
        $clean = trim($query);
        if (mb_strlen($clean) < 1) {
            return ['leads' => [], 'contacts' => [], 'companies' => [], 'deals' => []];
        }
        // Escape SQL LIKE wildcards (\, %, _) so user input matches literally
        $escaped = str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $clean);
        $term = '%' . $escaped . '%';
        $pdo = self::db();

        [$leadScope, $leadParams] = RBAC::scopeSql('owner_id', $user);
        $lStmt = $pdo->prepare("SELECT id, full_name, company_name, email, status FROM leads WHERE {$leadScope} AND deleted_at IS NULL AND (full_name LIKE ? ESCAPE '\\\\' OR company_name LIKE ? ESCAPE '\\\\' OR email LIKE ? ESCAPE '\\\\' OR phone LIKE ? ESCAPE '\\\\') LIMIT 15");
        $lStmt->execute(array_merge($leadParams, [$term, $term, $term, $term]));

        [$cScope, $cParams] = RBAC::scopeSql('owner_id', $user);
        $cStmt = $pdo->prepare("SELECT id, first_name, last_name, email, phone, status FROM contacts WHERE {$cScope} AND deleted_at IS NULL AND (first_name LIKE ? ESCAPE '\\\\' OR last_name LIKE ? ESCAPE '\\\\' OR email LIKE ? ESCAPE '\\\\' OR phone LIKE ? ESCAPE '\\\\') LIMIT 15");
        $cStmt->execute(array_merge($cParams, [$term, $term, $term, $term]));

        [$coScope, $coParams] = RBAC::scopeSql('owner_id', $user);
        $coStmt = $pdo->prepare("SELECT id, name, industry, email, phone FROM companies WHERE {$coScope} AND deleted_at IS NULL AND (name LIKE ? ESCAPE '\\\\' OR industry LIKE ? ESCAPE '\\\\' OR email LIKE ? ESCAPE '\\\\' OR phone LIKE ? ESCAPE '\\\\') LIMIT 15");
        $coStmt->execute(array_merge($coParams, [$term, $term, $term, $term]));

        [$dScope, $dParams] = RBAC::scopeSql('d.owner_id', $user);
        $dStmt = $pdo->prepare("SELECT d.id, d.title, d.value, ps.name AS stage_name FROM deals d JOIN pipeline_stages ps ON ps.id = d.stage_id WHERE {$dScope} AND d.deleted_at IS NULL AND d.title LIKE ? ESCAPE '\\\\' LIMIT 15");
        $dStmt->execute(array_merge($dParams, [$term]));

        return [
            'leads'     => $lStmt->fetchAll(),
            'contacts'  => $cStmt->fetchAll(),
            'companies' => $coStmt->fetchAll(),
            'deals'     => $dStmt->fetchAll(),
        ];
    }

    /**
     * 6-Month Won Revenue & Deal Count Trend (for inline SVG bar chart).
     */
    public static function monthlyRevenueTrend(array $user, int $months = 6): array
    {
        [$dealScope, $dealParams] = RBAC::scopeSql('d.owner_id', $user);
        $months = max(3, min(12, $months));
        $startMonth = date('Y-m-01', strtotime('-' . ($months - 1) . ' months'));

        $stmt = self::db()->prepare(
            "SELECT DATE_FORMAT(COALESCE(d.closed_at, d.created_at), '%Y-%m') AS ym,
                    COUNT(d.id) AS deal_count,
                    COALESCE(SUM(d.value), 0) AS revenue
             FROM deals d
             JOIN pipeline_stages ps ON ps.id = d.stage_id
             WHERE {$dealScope}
               AND d.deleted_at IS NULL
               AND ps.stage_type = 'won'
               AND COALESCE(d.closed_at, d.created_at) >= ?
             GROUP BY ym
             ORDER BY ym ASC"
        );
        $stmt->execute(array_merge($dealParams, [$startMonth]));
        $rows = [];
        foreach ($stmt->fetchAll() as $r) {
            $rows[$r['ym']] = $r;
        }

        $series = [];
        for ($i = $months - 1; $i >= 0; $i--) {
            $ts = strtotime("-{$i} months");
            $ym = date('Y-m', $ts);
            $series[] = [
                'ym'         => $ym,
                'label'      => date('M', $ts),
                'deal_count' => (int)($rows[$ym]['deal_count'] ?? 0),
                'revenue'    => (float)($rows[$ym]['revenue'] ?? 0),
            ];
        }
        return $series;
    }

    /**
     * Win / Loss / Open Deal Summary & Win Rate % (for inline SVG donut chart).
     */
    public static function winLossSummary(array $user): array
    {
        [$dealScope, $dealParams] = RBAC::scopeSql('d.owner_id', $user);
        $stmt = self::db()->prepare(
            "SELECT ps.stage_type,
                    COUNT(d.id) AS cnt,
                    COALESCE(SUM(d.value), 0) AS total_val
             FROM deals d
             JOIN pipeline_stages ps ON ps.id = d.stage_id
             WHERE {$dealScope} AND d.deleted_at IS NULL
             GROUP BY ps.stage_type"
        );
        $stmt->execute($dealParams);
        $out = [
            'won'  => ['cnt' => 0, 'val' => 0.0],
            'lost' => ['cnt' => 0, 'val' => 0.0],
            'open' => ['cnt' => 0, 'val' => 0.0],
        ];
        foreach ($stmt->fetchAll() as $r) {
            $k = $r['stage_type'];
            if (isset($out[$k])) {
                $out[$k] = ['cnt' => (int)$r['cnt'], 'val' => (float)$r['total_val']];
            }
        }
        $closed = $out['won']['cnt'] + $out['lost']['cnt'];
        $out['win_rate'] = $closed > 0 ? round(($out['won']['cnt'] / $closed) * 100, 1) : 0.0;
        $out['total_cnt'] = $out['won']['cnt'] + $out['lost']['cnt'] + $out['open']['cnt'];
        return $out;
    }

    /**
     * Monthly Sales Targets / Quotas vs Live Won Revenue (scoped by RBAC hierarchy).
     */
    public static function salesTargets(array $user, ?string $month = null): array
    {
        $month = ($month && preg_match('/^\d{4}-\d{2}$/', $month)) ? $month : date('Y-m');
        [$userScope, $userParams] = RBAC::scopeSql('u.id', $user);

        $stmt = self::db()->prepare(
            "SELECT u.id AS user_id, u.name, u.role, u.job_title,
                    COALESCE(st.target_amount, 0) AS target_amount,
                    (SELECT COALESCE(SUM(d.value), 0)
                     FROM deals d
                     JOIN pipeline_stages ps ON ps.id = d.stage_id
                     WHERE d.owner_id = u.id
                       AND d.deleted_at IS NULL
                       AND ps.stage_type = 'won'
                       AND DATE_FORMAT(COALESCE(d.closed_at, d.created_at), '%Y-%m') = ?) AS achieved_amount
             FROM users u
             LEFT JOIN sales_targets st ON st.user_id = u.id AND st.target_month = ?
             WHERE {$userScope} AND u.is_active = 1
             ORDER BY achieved_amount DESC, u.name ASC"
        );
        $stmt->execute(array_merge([$month, $month], $userParams));
        $rows = $stmt->fetchAll();

        foreach ($rows as &$row) {
            $target = (float)$row['target_amount'];
            $achieved = (float)$row['achieved_amount'];
            $row['attainment_pct'] = $target > 0 ? round(($achieved / $target) * 100, 1) : 0.0;
        }
        unset($row);

        return $rows;
    }

    /**
     * Create or update a user's monthly sales target.
     */
    public static function saveTarget(int $userId, string $month, float $amount, int $actorId): void
    {
        $stmt = self::db()->prepare(
            'INSERT INTO sales_targets (user_id, target_month, target_amount, created_by)
             VALUES (?, ?, ?, ?)
             ON DUPLICATE KEY UPDATE target_amount = VALUES(target_amount), created_by = VALUES(created_by)'
        );
        $stmt->execute([$userId, $month, max(0, $amount), $actorId]);
    }

    /**
     * Role-specific metrics for My Profile (respects soft-delete deleted_at IS NULL).
     */
    public static function profileStats(array $user): array
    {
        $pdo = self::db();
        $uid = (int)$user['id'];
        $role = $user['role'];

        if ($role === ROLE_ADMIN) {
            return [
                'total_users'     => (int)$pdo->query('SELECT COUNT(*) FROM users WHERE is_active = 1')->fetchColumn(),
                'total_companies' => (int)$pdo->query('SELECT COUNT(*) FROM companies WHERE deleted_at IS NULL')->fetchColumn(),
                'total_pipeline'  => (float)$pdo->query("SELECT COALESCE(SUM(d.value), 0) FROM deals d JOIN pipeline_stages ps ON ps.id = d.stage_id WHERE d.deleted_at IS NULL AND ps.stage_type = 'open'")->fetchColumn(),
                'total_backups'   => (int)$pdo->query('SELECT COUNT(*) FROM database_backups')->fetchColumn(),
                'won_revenue'     => (float)$pdo->query("SELECT COALESCE(SUM(d.value), 0) FROM deals d JOIN pipeline_stages ps ON ps.id = d.stage_id WHERE d.deleted_at IS NULL AND ps.stage_type = 'won'")->fetchColumn(),
            ];
        }

        if ($role === ROLE_MANAGER) {
            [$dealScope, $dealParams] = RBAC::scopeSql('d.owner_id', $user);
            [$leadScope, $leadParams] = RBAC::scopeSql('owner_id', $user);
            [$taskScope, $taskParams] = RBAC::scopeSql('assigned_to', $user);

            $stmt = $pdo->prepare("SELECT COUNT(*) FROM leads WHERE {$leadScope} AND deleted_at IS NULL AND status != 'converted'");
            $stmt->execute($leadParams);
            $teamLeads = (int)$stmt->fetchColumn();

            $stmt = $pdo->prepare("SELECT COALESCE(SUM(d.value), 0) FROM deals d JOIN pipeline_stages ps ON ps.id = d.stage_id WHERE {$dealScope} AND d.deleted_at IS NULL AND ps.stage_type = 'open'");
            $stmt->execute($dealParams);
            $teamPipeline = (float)$stmt->fetchColumn();

            $stmt = $pdo->prepare("SELECT COALESCE(SUM(d.value), 0) FROM deals d JOIN pipeline_stages ps ON ps.id = d.stage_id WHERE {$dealScope} AND d.deleted_at IS NULL AND ps.stage_type = 'won'");
            $stmt->execute($dealParams);
            $teamWon = (float)$stmt->fetchColumn();

            $stmt = $pdo->prepare("SELECT COUNT(*) FROM tasks WHERE {$taskScope} AND status = 'completed'");
            $stmt->execute($taskParams);
            $teamTasksDone = (int)$stmt->fetchColumn();

            $tCnt = $pdo->prepare('SELECT COUNT(*) FROM users WHERE manager_id = ? AND is_active = 1');
            $tCnt->execute([$uid]);

            return [
                'team_size'     => (int)$tCnt->fetchColumn(),
                'team_leads'    => $teamLeads,
                'team_pipeline' => $teamPipeline,
                'team_won'      => $teamWon,
                'tasks_done'    => $teamTasksDone,
            ];
        }

        $stmt = $pdo->prepare("SELECT COUNT(*) FROM leads WHERE owner_id = ? AND deleted_at IS NULL AND status != 'converted'");
        $stmt->execute([$uid]);
        $myLeads = (int)$stmt->fetchColumn();

        $stmt = $pdo->prepare("SELECT COALESCE(SUM(d.value), 0) AS val, COUNT(*) AS cnt FROM deals d JOIN pipeline_stages ps ON ps.id = d.stage_id WHERE d.owner_id = ? AND d.deleted_at IS NULL AND ps.stage_type = 'won'");
        $stmt->execute([$uid]);
        $won = $stmt->fetch() ?: ['val' => 0, 'cnt' => 0];

        $stmt = $pdo->prepare("SELECT COUNT(*) FROM tasks WHERE assigned_to = ? AND status = 'completed'");
        $stmt->execute([$uid]);
        $myTasksDone = (int)$stmt->fetchColumn();

        $stmt = $pdo->prepare('SELECT COUNT(*) FROM activities WHERE user_id = ?');
        $stmt->execute([$uid]);
        $myActivities = (int)$stmt->fetchColumn();

        return [
            'my_leads'      => $myLeads,
            'won_deals'     => (int)$won['cnt'],
            'won_revenue'   => (float)$won['val'],
            'tasks_done'    => $myTasksDone,
            'my_activities' => $myActivities,
        ];
    }
}
