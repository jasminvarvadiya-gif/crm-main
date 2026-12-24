<?php
declare(strict_types=1);

final class ReportController
{
    public static function index(): void
    {
        $user = Auth::requireAuth();
        $pdo = Database::getInstance();

        [$leadScope, $leadParams] = RBAC::scopeSql('l.owner_id', $user);
        [$dealScope, $dealParams] = RBAC::scopeSql('d.owner_id', $user);
        [$actScope, $actParams]   = RBAC::scopeSql('a.user_id', $user);

        // 1. Lead Summary by Source
        $stmt = $pdo->prepare(
            "SELECT COALESCE(ls.name, 'Direct / Unassigned') AS source_name,
                    COALESCE(ls.color, '#64748b') AS color,
                    COUNT(l.id) AS total_leads,
                    SUM(CASE WHEN l.status = 'converted' THEN 1 ELSE 0 END) AS converted_leads,
                    COALESCE(SUM(l.estimated_value), 0) AS est_value
             FROM leads l
             LEFT JOIN lead_sources ls ON ls.id = l.lead_source_id
             WHERE {$leadScope}
             GROUP BY ls.id, ls.name, ls.color
             ORDER BY total_leads DESC"
        );
        $stmt->execute($leadParams);
        $leadsBySource = $stmt->fetchAll();

        // 2. Pipeline Funnel Report
        $stmt = $pdo->prepare(
            "SELECT ps.name, ps.color, ps.probability, ps.stage_type,
                    COUNT(d.id) AS deal_count,
                    COALESCE(SUM(d.value), 0) AS total_value,
                    COALESCE(SUM(d.value * ps.probability / 100), 0) AS weighted_value
             FROM pipeline_stages ps
             LEFT JOIN deals d ON d.stage_id = ps.id AND {$dealScope}
             WHERE ps.is_active = 1
             GROUP BY ps.id
             ORDER BY ps.sort_order"
        );
        $stmt->execute($dealParams);
        $pipelineFunnel = $stmt->fetchAll();

        // 3. Team Performance Analytics (scoped to visible users)
        [$userScope, $userParams] = RBAC::scopeSql('u.id', $user);
        $stmt = $pdo->prepare(
            "SELECT u.id, u.name, u.role, u.job_title,
                    (SELECT COUNT(*) FROM leads l WHERE l.owner_id = u.id) AS leads_count,
                    (SELECT COUNT(*) FROM deals d JOIN pipeline_stages ps ON ps.id = d.stage_id WHERE d.owner_id = u.id AND ps.stage_type = 'won') AS won_deals,
                    (SELECT COALESCE(SUM(d.value), 0) FROM deals d JOIN pipeline_stages ps ON ps.id = d.stage_id WHERE d.owner_id = u.id AND ps.stage_type = 'won') AS won_revenue,
                    (SELECT COUNT(*) FROM tasks t WHERE t.assigned_to = u.id AND t.status = 'completed') AS completed_tasks,
                    (SELECT COUNT(*) FROM activities a WHERE a.user_id = u.id) AS activities_logged
             FROM users u
             WHERE {$userScope} AND u.is_active = 1
             ORDER BY won_revenue DESC, activities_logged DESC"
        );
        $stmt->execute($userParams);
        $teamPerformance = $stmt->fetchAll();

        // 4. Activity Breakdown
        $stmt = $pdo->prepare(
            "SELECT a.activity_type, COUNT(*) AS cnt
             FROM activities a
             WHERE {$actScope}
             GROUP BY a.activity_type
             ORDER BY cnt DESC"
        );
        $stmt->execute($actParams);
        $activityBreakdown = $stmt->fetchAll();

        Blade::render('user.reports.index', [
            'pageTitle'         => 'Reports & Analytics — ' . APP_NAME,
            'activeNav'         => 'reports',
            'user'              => $user,
            'flash'             => Response::consumeFlash(),
            'leadsBySource'     => $leadsBySource,
            'pipelineFunnel'    => $pipelineFunnel,
            'teamPerformance'   => $teamPerformance,
            'activityBreakdown' => $activityBreakdown,
        ]);
    }
}
