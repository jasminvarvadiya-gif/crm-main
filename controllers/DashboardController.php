<?php
declare(strict_types=1);

final class DashboardController
{
    public static function index(): void
    {
        $user = Auth::requireAuth();

        Blade::render('user.dashboard', [
            'pageTitle'         => 'Dashboard — ' . APP_NAME,
            'activeNav'         => 'dashboard',
            'user'              => $user,
            'flash'             => Response::consumeFlash(),
            'kpis'              => Report::dashboardKpis($user),
            'pipelineBreakdown' => Report::pipelineBreakdown($user),
            'upcomingTasks'     => Task::upcoming($user, 6),
            'recentActivities'  => Activity::recent([], $user, 8),
            'recentLeads'       => array_slice(Lead::list([], $user), 0, 5),
        ]);
    }
}
