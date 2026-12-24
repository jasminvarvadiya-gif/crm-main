<?php
declare(strict_types=1);

final class ActivityController
{
    public static function index(): void
    {
        $user = Auth::requireAuth();
        $filters = [
            'type'         => Validator::cleanString($_GET['type'] ?? ''),
            'related_type' => Validator::cleanString($_GET['related_type'] ?? ''),
        ];

        Blade::render('user.activities.index', [
            'pageTitle'  => 'Activities & Timeline — ' . APP_NAME,
            'activeNav'  => 'activities',
            'user'       => $user,
            'flash'      => Response::consumeFlash(),
            'activities' => Activity::recent($filters, $user, 80),
            'filters'    => $filters,
        ]);
    }

    public static function store(): void
    {
        $user = Auth::requireAuth();
        Csrf::verifyOrAbort();

        $relatedType = Validator::inEnum($_POST['related_type'] ?? '', ['lead', 'contact', 'company', 'deal'], 'note');
        $relatedId   = Validator::cleanInt($_POST['related_id'] ?? 0, 0);
        $subject     = Validator::cleanString($_POST['subject'] ?? '', 180);

        if ($relatedId <= 0 || $subject === '') {
            Response::flash('error', 'Activity subject and target record are required.');
            Response::redirect($_SERVER['HTTP_REFERER'] ?? route_url('activities'));
        }

        Activity::log(
            Validator::inEnum($_POST['activity_type'] ?? 'note', ['call', 'meeting', 'email', 'note'], 'note'),
            $subject,
            Validator::cleanText($_POST['description'] ?? ''),
            $relatedType,
            $relatedId,
            (int)$user['id'],
            Validator::cleanString($_POST['outcome'] ?? '', 120) ?: null,
            !empty($_POST['scheduled_at']) ? str_replace('T', ' ', $_POST['scheduled_at']) : null,
            Validator::cleanInt($_POST['duration_minutes'] ?? null)
        );

        Response::flash('success', 'Activity logged to chronological timeline.');
        Response::redirect($_POST['redirect_to'] ?? ($_SERVER['HTTP_REFERER'] ?? route_url('activities')));
    }
}
