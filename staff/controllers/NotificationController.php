<?php
declare(strict_types=1);

final class NotificationController
{
    public static function markRead(): void
    {
        $user = Auth::requireAuth();
        Csrf::verifyOrAbort();

        $id = Validator::cleanInt($_POST['id'] ?? 0, 0);
        if ($id > 0) {
            Notification::markRead($id, (int)$user['id']);
        } else {
            Notification::markAllRead((int)$user['id']);
        }

        if (strtolower($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'xmlhttprequest') {
            Response::json(['ok' => true, 'unread' => Notification::unreadCount((int)$user['id'])]);
        }
        Response::redirect($_SERVER['HTTP_REFERER'] ?? route_url('dashboard'));
    }
}
