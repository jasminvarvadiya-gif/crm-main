<?php
declare(strict_types=1);

final class TaskController
{
    public static function index(): void
    {
        $user = Auth::requireAuth();
        $filters = [
            'status'   => Validator::cleanString($_GET['status'] ?? ''),
            'priority' => Validator::cleanString($_GET['priority'] ?? ''),
            'search'   => Validator::cleanString($_GET['search'] ?? ''),
        ];

        Blade::render('user.tasks.index', [
            'pageTitle' => 'Tasks & Follow-Ups — ' . APP_NAME,
            'activeNav' => 'tasks',
            'user'      => $user,
            'flash'     => Response::consumeFlash(),
            'tasks'     => Task::list($filters, $user),
            'owners'    => RBAC::assignableUsers($user),
            'filters'   => $filters,
        ]);
    }

    public static function store(): void
    {
        $user = Auth::requireAuth();
        Csrf::verifyOrAbort();

        $title = Validator::cleanString($_POST['title'] ?? '', 180);
        $dueDate = Validator::cleanString($_POST['due_date'] ?? '', 30);
        if ($title === '' || $dueDate === '') {
            Response::flash('error', 'Task title and due date are required.');
            Response::redirect(route_url('tasks'));
        }

        $assignedTo = Validator::cleanInt($_POST['assigned_to'] ?? null, (int)$user['id']);
        if (!RBAC::canAccessOwner($assignedTo, $user)) {
            $assignedTo = (int)$user['id'];
        }

        Task::create([
            'title'        => $title,
            'description'  => Validator::cleanText($_POST['description'] ?? ''),
            'task_type'    => Validator::inEnum($_POST['task_type'] ?? 'follow_up', ['follow_up', 'call', 'meeting', 'email', 'proposal', 'other'], 'follow_up'),
            'priority'     => Validator::inEnum($_POST['priority'] ?? 'medium', ['low', 'medium', 'high', 'urgent'], 'medium'),
            'status'       => 'pending',
            'due_date'     => str_replace('T', ' ', $dueDate),
            'reminder_at'  => !empty($_POST['reminder_at']) ? str_replace('T', ' ', $_POST['reminder_at']) : null,
            'assigned_to'  => $assignedTo,
            'related_type' => Validator::inEnum($_POST['related_type'] ?? '', ['lead', 'contact', 'company', 'deal', ''], '') ?: null,
            'related_id'   => Validator::cleanInt($_POST['related_id'] ?? null),
        ], (int)$user['id']);

        Response::flash('success', 'Follow-up task scheduled.');
        Response::redirect($_POST['redirect_to'] ?? route_url('tasks'));
    }

    public static function toggle(): void
    {
        $user = Auth::requireAuth();
        Csrf::verifyOrAbort();

        $id = Validator::cleanInt($_POST['id'] ?? 0, 0);
        $status = Validator::inEnum($_POST['status'] ?? 'completed', ['pending', 'in_progress', 'completed', 'cancelled'], 'completed');
        $task = Task::find($id);

        if ($task && RBAC::canAccessOwner((int)$task['assigned_to'], $user)) {
            Task::updateStatus($id, $status, (int)$user['id']);
            Response::flash('success', 'Task status updated.');
        }
        Response::redirect($_SERVER['HTTP_REFERER'] ?? route_url('tasks'));
    }

    public static function delete(): void
    {
        $user = Auth::requireAuth();
        Csrf::verifyOrAbort();
        $id = Validator::cleanInt($_POST['id'] ?? 0, 0);
        $task = Task::find($id);

        if ($task && RBAC::canAccessOwner((int)$task['assigned_to'], $user)) {
            Task::delete($id);
            Response::flash('success', 'Task removed.');
        }
        Response::redirect(route_url('tasks'));
    }
}
