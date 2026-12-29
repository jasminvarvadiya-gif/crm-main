<?php
declare(strict_types=1);

final class ReportController
{
    public static function index(): void
    {
        $user = Auth::requireAuth();
        $month = Validator::cleanString($_GET['month'] ?? date('Y-m'), 7);
        if (!preg_match('/^\d{4}-\d{2}$/', $month)) {
            $month = date('Y-m');
        }

        Blade::render('user.reports.index', [
            'pageTitle'         => 'Reports & Analytics — ' . APP_NAME,
            'activeNav'         => 'reports',
            'user'              => $user,
            'flash'             => Response::consumeFlash(),
            'selectedMonth'     => $month,
            'leadsBySource'     => Report::leadsBySource($user),
            'pipelineFunnel'    => Report::pipelineBreakdown($user),
            'teamPerformance'   => Report::teamPerformance($user),
            'activityBreakdown' => Report::activityBreakdown($user),
            'revenueTrend'      => Report::monthlyRevenueTrend($user, 6),
            'winLoss'           => Report::winLossSummary($user),
            'salesTargets'      => Report::salesTargets($user, $month),
        ]);
    }

    public static function saveTarget(): void
    {
        $user = Auth::requireAuth();
        Csrf::verifyOrAbort();

        if (!RBAC::isManagerOrAdmin($user)) {
            Response::flash('error', 'Only Managers and Administrators can update sales targets.');
            Response::redirect(route_url('reports'));
        }

        $targetUserId = Validator::cleanInt($_POST['user_id'] ?? 0, 0);
        $month = Validator::cleanString($_POST['target_month'] ?? date('Y-m'), 7);
        $amount = Validator::cleanFloat($_POST['target_amount'] ?? 0);

        if ($targetUserId <= 0 || !preg_match('/^\d{4}-\d{2}$/', $month) || !RBAC::canAccessOwner($targetUserId, $user)) {
            Response::flash('error', 'Invalid target user or month.');
            Response::redirect(route_url('reports'));
        }

        Report::saveTarget($targetUserId, $month, $amount, (int)$user['id']);
        Response::flash('success', 'Monthly sales target updated.');
        Response::redirect(route_url('reports', ['month' => $month]));
    }

    public static function exportCsv(): void
    {
        $user = Auth::requireAuth();
        $rows = Report::teamPerformance($user);

        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="crm_team_report_' . date('Y-m-d') . '.csv"');
        $out = fopen('php://output', 'w');
        fputcsv($out, ['Name', 'Role', 'Job Title', 'Leads', 'Won Deals', 'Won Revenue', 'Completed Tasks', 'Activities Logged']);
        foreach ($rows as $r) {
            fputcsv($out, array_map('csv_safe', [$r['name'], $r['role'], $r['job_title'], $r['leads_count'], $r['won_deals'], $r['won_revenue'], $r['completed_tasks'], $r['activities_logged']]));
        }
        fclose($out);
        exit;
    }
}
