<?php
declare(strict_types=1);

final class DashboardController
{
    public static function index(): void
    {
        $user = Auth::requireAuth();
        $pdo = Database::getInstance();

        [$leadScope, $leadParams] = RBAC::scopeSql('owner_id', $user);
        [$dealScope, $dealParams] = RBAC::scopeSql('d.owner_id', $user);
        [$taskScope, $taskParams] = RBAC::scopeSql('assigned_to', $user);
        [$contactScope, $contactParams] = RBAC::scopeSql('owner_id', $user);

        // Summary KPIs
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM leads WHERE {$leadScope} AND status != 'converted'");
        $stmt->execute($leadParams);
        $activeLeads = (int)$stmt->fetchColumn();

        $stmt = $pdo->prepare("SELECT COUNT(*) FROM contacts WHERE {$contactScope}");
        $stmt->execute($contactParams);
        $totalContacts = (int)$stmt->fetchColumn();

        $stmt = $pdo->prepare(
            "SELECT COALESCE(SUM(d.value), 0) AS pipeline_val, COUNT(*) AS open_deals
             FROM deals d
             JOIN pipeline_stages ps ON ps.id = d.stage_id
             WHERE {$dealScope} AND ps.stage_type = 'open'"
        );
        $stmt->execute($dealParams);
        $openPipeline = $stmt->fetch() ?: ['pipeline_val' => 0, 'open_deals' => 0];

        $stmt = $pdo->prepare(
            "SELECT COALESCE(SUM(d.value), 0) AS won_val, COUNT(*) AS won_count
             FROM deals d
             JOIN pipeline_stages ps ON ps.id = d.stage_id
             WHERE {$dealScope} AND ps.stage_type = 'won'"
        );
        $stmt->execute($dealParams);
        $wonStats = $stmt->fetch() ?: ['won_val' => 0, 'won_count' => 0];

        $stmt = $pdo->prepare("SELECT COUNT(*) FROM tasks WHERE {$taskScope} AND status IN ('pending','in_progress') AND due_date < NOW()");
        $stmt->execute($taskParams);
        $overdueTasks = (int)$stmt->fetchColumn();

        // Pipeline breakdown by stage
        $stmt = $pdo->prepare(
            "SELECT ps.id, ps.name, ps.color, ps.stage_type,
                    COUNT(d.id) AS deal_count,
                    COALESCE(SUM(d.value), 0) AS stage_value
             FROM pipeline_stages ps
             LEFT JOIN deals d ON d.stage_id = ps.id AND {$dealScope}
             WHERE ps.is_active = 1
             GROUP BY ps.id
             ORDER BY ps.sort_order"
        );
        $stmt->execute($dealParams);
        $pipelineBreakdown = $stmt->fetchAll();

        $upcomingTasks = Task::upcoming($user, 6);
        $recentActivities = Activity::recent([], $user, 8);
        $recentLeads = array_slice(Lead::list([], $user), 0, 5);

        Blade::render('user.dashboard', [
            'pageTitle'         => 'Dashboard — ' . APP_NAME,
            'activeNav'         => 'dashboard',
            'user'              => $user,
            'flash'             => Response::consumeFlash(),
            'kpis'              => [
                'active_leads'   => $activeLeads,
                'total_contacts' => $totalContacts,
                'open_deals'     => (int)$openPipeline['open_deals'],
                'pipeline_value' => (float)$openPipeline['pipeline_val'],
                'won_deals'      => (int)$wonStats['won_count'],
                'won_value'      => (float)$wonStats['won_val'],
                'overdue_tasks'  => $overdueTasks,
            ],
            'pipelineBreakdown' => $pipelineBreakdown,
            'upcomingTasks'     => $upcomingTasks,
            'recentActivities'  => $recentActivities,
            'recentLeads'       => $recentLeads,
        ]);
    }

    /**
     * Global Search JSON endpoint across Leads, Contacts, Companies & Deals
     */
    public static function search(): void
    {
        $user = Auth::requireAuth();
        $q = trim((string)($_GET['q'] ?? ''));
        if (mb_strlen($q) < 2) {
            Response::json(['results' => []]);
        }

        $pdo = Database::getInstance();
        $like = '%' . $q . '%';
        $results = [];

        [$leadScope, $leadParams] = RBAC::scopeSql('owner_id', $user);
        $stmt = $pdo->prepare(
            "SELECT id, full_name, company_name, status FROM leads
             WHERE {$leadScope} AND (full_name LIKE ? OR company_name LIKE ? OR email LIKE ?)
             ORDER BY updated_at DESC LIMIT 4"
        );
        $stmt->execute(array_merge($leadParams, [$like, $like, $like]));
        foreach ($stmt->fetchAll() as $row) {
            $results[] = [
                'type'     => 'Lead',
                'title'    => $row['full_name'],
                'subtitle' => ($row['company_name'] ?: 'No company') . ' · ' . ucfirst($row['status']),
                'url'      => route_url('leads/show', ['id' => $row['id']]),
            ];
        }

        [$contactScope, $contactParams] = RBAC::scopeSql('c.owner_id', $user);
        $stmt = $pdo->prepare(
            "SELECT c.id, c.first_name, c.last_name, c.email, co.name AS company_name
             FROM contacts c
             LEFT JOIN companies co ON co.id = c.company_id
             WHERE {$contactScope} AND (CONCAT(c.first_name, ' ', c.last_name) LIKE ? OR c.email LIKE ?)
             ORDER BY c.updated_at DESC LIMIT 4"
        );
        $stmt->execute(array_merge($contactParams, [$like, $like]));
        foreach ($stmt->fetchAll() as $row) {
            $results[] = [
                'type'     => 'Contact',
                'title'    => trim($row['first_name'] . ' ' . $row['last_name']),
                'subtitle' => ($row['company_name'] ?: ($row['email'] ?: 'Contact')),
                'url'      => route_url('contacts/show', ['id' => $row['id']]),
            ];
        }

        [$compScope, $compParams] = RBAC::scopeSql('owner_id', $user);
        $stmt = $pdo->prepare(
            "SELECT id, name, industry, city FROM companies
             WHERE {$compScope} AND (name LIKE ? OR industry LIKE ?)
             ORDER BY updated_at DESC LIMIT 4"
        );
        $stmt->execute(array_merge($compParams, [$like, $like]));
        foreach ($stmt->fetchAll() as $row) {
            $results[] = [
                'type'     => 'Company',
                'title'    => $row['name'],
                'subtitle' => trim(($row['industry'] ?: '') . ($row['city'] ? ' · ' . $row['city'] : ''), ' ·') ?: 'Company',
                'url'      => route_url('companies/show', ['id' => $row['id']]),
            ];
        }

        [$dealScope, $dealParams] = RBAC::scopeSql('d.owner_id', $user);
        $stmt = $pdo->prepare(
            "SELECT d.id, d.title, d.value, ps.name AS stage_name
             FROM deals d
             JOIN pipeline_stages ps ON ps.id = d.stage_id
             WHERE {$dealScope} AND d.title LIKE ?
             ORDER BY d.updated_at DESC LIMIT 4"
        );
        $stmt->execute(array_merge($dealParams, [$like]));
        foreach ($stmt->fetchAll() as $row) {
            $results[] = [
                'type'     => 'Deal',
                'title'    => $row['title'],
                'subtitle' => $row['stage_name'] . ' · ' . format_money((float)$row['value']),
                'url'      => route_url('deals/show', ['id' => $row['id']]),
            ];
        }

        Response::json(['results' => $results]);
    }

    /**
     * Notifications JSON endpoint for topbar bell (overdue & upcoming tasks)
     */
    public static function notifications(): void
    {
        $user = Auth::requireAuth();
        $pdo = Database::getInstance();
        [$taskScope, $taskParams] = RBAC::scopeSql('assigned_to', $user);

        $stmt = $pdo->prepare(
            "SELECT COUNT(*) FROM tasks WHERE {$taskScope} AND status IN ('pending','in_progress') AND due_date < NOW()"
        );
        $stmt->execute($taskParams);
        $overdueCount = (int)$stmt->fetchColumn();

        $stmt = $pdo->prepare(
            "SELECT id, title, task_type, priority, due_date, (due_date < NOW()) AS is_overdue
             FROM tasks
             WHERE {$taskScope} AND status IN ('pending','in_progress')
             ORDER BY due_date ASC
             LIMIT 6"
        );
        $stmt->execute($taskParams);
        $items = [];
        foreach ($stmt->fetchAll() as $row) {
            $items[] = [
                'id'         => (int)$row['id'],
                'title'      => $row['title'],
                'due'        => format_datetime($row['due_date']),
                'is_overdue' => (bool)$row['is_overdue'],
                'priority'   => ucfirst($row['priority']),
                'url'        => route_url('tasks'),
            ];
        }

        Response::json([
            'overdue_count' => $overdueCount,
            'total_open'    => count($items),
            'items'         => $items,
        ]);
    }
}
