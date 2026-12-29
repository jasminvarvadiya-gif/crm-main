<?php
declare(strict_types=1);

/**
 * Calendar Controller — Displays CRM Tasks, Follow-Ups & Deal Close Dates
 */
final class CalendarController
{
    public static function index(): void
    {
        $user = Auth::requireAuth();
        $monthParam = Validator::cleanString($_GET['month'] ?? date('Y-m'), 7);
        if (!preg_match('/^\d{4}-\d{2}$/', $monthParam)) {
            $monthParam = date('Y-m');
        }

        $firstDayTs  = strtotime($monthParam . '-01');
        $prevMonth   = date('Y-m', strtotime('-1 month', $firstDayTs));
        $nextMonth   = date('Y-m', strtotime('+1 month', $firstDayTs));
        $daysInMonth = (int)date('t', $firstDayTs);
        $startDow    = (int)date('w', $firstDayTs); // 0 = Sun ... 6 = Sat

        $tasks = Task::forMonth($monthParam, $user);
        $deals = Deal::closingInMonth($monthParam, $user);

        // Index events by YYYY-MM-DD
        $eventsByDay = [];
        foreach ($tasks as $t) {
            $day = date('Y-m-d', strtotime($t['due_date']));
            $eventsByDay[$day][] = [
                'kind'       => 'task',
                'id'         => (int)$t['id'],
                'title'      => $t['title'],
                'time'       => date('h:i A', strtotime($t['due_date'])),
                'status'     => $t['status'],
                'priority'   => $t['priority'],
                'task_type'  => $t['task_type'],
                'owner'      => $t['assigned_to_name'] ?? 'Unassigned',
                'is_overdue' => in_array($t['status'], ['pending', 'in_progress'], true) && strtotime($t['due_date']) < time(),
            ];
        }
        foreach ($deals as $d) {
            $day = $d['expected_close_date'];
            $eventsByDay[$day][] = [
                'kind'       => 'deal',
                'id'         => (int)$d['id'],
                'title'      => $d['title'],
                'time'       => format_money($d['value']),
                'stage_name' => $d['stage_name'],
                'color'      => $d['stage_color'],
                'owner'      => $d['owner_name'] ?? 'Unassigned',
                'url'        => route_url('deals/show', ['id' => $d['id']]),
            ];
        }

        Blade::render('user.calendar.index', [
            'pageTitle'   => 'Calendar — ' . APP_NAME,
            'activeNav'   => 'calendar',
            'user'        => $user,
            'flash'       => Response::consumeFlash(),
            'month'       => $monthParam,
            'monthLabel'  => date('F Y', $firstDayTs),
            'prevMonth'   => $prevMonth,
            'nextMonth'   => $nextMonth,
            'daysInMonth' => $daysInMonth,
            'startDow'    => $startDow,
            'today'       => date('Y-m-d'),
            'eventsByDay' => $eventsByDay,
            'owners'      => RBAC::assignableUsers($user),
            'taskCount'   => count($tasks),
            'dealCount'   => count($deals),
        ]);
    }
}
