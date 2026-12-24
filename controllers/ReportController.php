<?php
declare(strict_types=1);

final class ReportController
{
    public static function index(): void
    {
        $user = Auth::requireAuth();

        Blade::render('user.reports.index', [
            'pageTitle'         => 'Reports & Analytics — ' . APP_NAME,
            'activeNav'         => 'reports',
            'user'              => $user,
            'flash'             => Response::consumeFlash(),
            'leadsBySource'     => Report::leadsBySource($user),
            'pipelineFunnel'    => Report::pipelineBreakdown($user),
            'teamPerformance'   => Report::teamPerformance($user),
            'activityBreakdown' => Report::activityBreakdown($user),
        ]);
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
            fputcsv($out, [$r['name'], $r['role'], $r['job_title'], $r['leads_count'], $r['won_deals'], $r['won_revenue'], $r['completed_tasks'], $r['activities_logged']]);
        }
        fclose($out);
        exit;
    }
}
