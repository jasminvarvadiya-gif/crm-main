<?php
declare(strict_types=1);

final class DashboardController
{
    public static function index(): void
    {
        $user = Auth::requireAuth();

        $data = [
            'pageTitle'         => 'Dashboard — ' . APP_NAME,
            'activeNav'         => 'dashboard',
            'user'              => $user,
            'flash'             => Response::consumeFlash(),
            'kpis'              => Report::dashboardKpis($user),
            'pipelineBreakdown' => Report::pipelineBreakdown($user),
            'revenueTrend'      => Report::monthlyRevenueTrend($user, 6),
            'winLoss'           => Report::winLossSummary($user),
            'salesTargets'      => Report::salesTargets($user, date('Y-m')),
            'teamPerformance'   => Report::teamPerformance($user),
            'upcomingTasks'     => Task::upcoming($user, 6),
            'recentActivities'  => Activity::recent([], $user, 8),
            'recentLeads'       => array_slice(Lead::list([], $user), 0, 5),
        ];

        if (($user['role'] ?? '') === 'admin') {
            $data['leadSources']   = Report::leadsBySource($user);
            $data['securityLogs']  = AdminSettings::securityLogs(6);
            $data['backups']       = AdminSettings::backups();
            $data['allUsers']      = User::all();
        }

        $role = $user['role'] ?? ROLE_MEMBER;
        $view = match ($role) {
            ROLE_ADMIN   => 'admin.dashboard',
            ROLE_MANAGER => 'manager.dashboard',
            default      => 'staff.dashboard',
        };

        Blade::render($view, $data);
    }

    /**
     * Live AJAX Global Search endpoint (zero raw SQL — delegates to Report::globalSearch).
     */
    public static function search(): void
    {
        $user = Auth::requireAuth();
        $q = Validator::cleanString($_GET['q'] ?? '', 120);
        if (mb_strlen($q) < 2) {
            Response::json(['results' => []]);
        }

        $found = Report::globalSearch($q, $user);
        $results = [];

        foreach ($found['leads'] as $l) {
            $results[] = [
                'type'     => 'Lead',
                'title'    => $l['full_name'],
                'subtitle' => $l['company_name'] ?: ($l['email'] ?: ucfirst($l['status'])),
                'url'      => route_url('leads/show', ['id' => $l['id']]),
            ];
        }
        foreach ($found['contacts'] as $c) {
            $results[] = [
                'type'     => 'Contact',
                'title'    => trim($c['first_name'] . ' ' . $c['last_name']),
                'subtitle' => $c['email'] ?: ($c['phone'] ?: strtoupper($c['status'])),
                'url'      => route_url('contacts/show', ['id' => $c['id']]),
            ];
        }
        foreach ($found['companies'] as $co) {
            $results[] = [
                'type'     => 'Company',
                'title'    => $co['name'],
                'subtitle' => $co['industry'] ?: ($co['email'] ?: 'Organization'),
                'url'      => route_url('companies/show', ['id' => $co['id']]),
            ];
        }
        foreach ($found['deals'] as $d) {
            $results[] = [
                'type'     => 'Deal',
                'title'    => $d['title'],
                'subtitle' => $d['stage_name'] . ' · ' . format_money($d['value']),
                'url'      => route_url('deals/show', ['id' => $d['id']]),
            ];
        }

        Response::json(['results' => array_slice($results, 0, 12)]);
    }

    /**
     * Live AJAX Notifications endpoint for the Topbar Bell dropdown.
     */
    public static function notifications(): void
    {
        $user = Auth::requireAuth();
        $tasks = Task::upcoming($user, 8);
        $now = time();
        $overdueCount = 0;
        $items = [];

        foreach ($tasks as $t) {
            $isOverdue = strtotime($t['due_date']) < $now;
            if ($isOverdue) {
                $overdueCount++;
            }
            $items[] = [
                'title'      => $t['title'],
                'due'        => format_datetime($t['due_date']),
                'is_overdue' => $isOverdue,
                'priority'   => ucfirst($t['priority']),
                'url'        => route_url('tasks'),
            ];
        }

        Response::json([
            'overdue_count' => $overdueCount,
            'unread_count'  => Notification::unreadCount((int)$user['id']),
            'items'         => $items,
        ]);
    }
} 
