<?php
declare(strict_types=1);

/**
 * Personal Profile & Preferences Controller (All 3 Roles: Admin, Manager, Staff/Member)
 */
final class ProfileController
{
    public static function index(): void
    {
        $user = Auth::requireAuth();
        $pdo = Database::getInstance();
        $uid = (int)$user['id'];
        $role = $user['role'];

        // Role-specific informative metrics & hierarchy info
        $stats = [];
        $teamMembers = [];

        if ($role === ROLE_ADMIN) {
            $stats = [
                'total_users'     => (int)$pdo->query('SELECT COUNT(*) FROM users WHERE is_active = 1')->fetchColumn(),
                'total_companies' => (int)$pdo->query('SELECT COUNT(*) FROM companies')->fetchColumn(),
                'total_pipeline'  => (float)$pdo->query("SELECT COALESCE(SUM(d.value), 0) FROM deals d JOIN pipeline_stages ps ON ps.id = d.stage_id WHERE ps.stage_type = 'open'")->fetchColumn(),
                'total_backups'   => (int)$pdo->query('SELECT COUNT(*) FROM database_backups')->fetchColumn(),
                'won_revenue'     => (float)$pdo->query("SELECT COALESCE(SUM(d.value), 0) FROM deals d JOIN pipeline_stages ps ON ps.id = d.stage_id WHERE ps.stage_type = 'won'")->fetchColumn(),
            ];
            $teamMembers = $pdo->query("SELECT id, name, email, role, job_title, avatar_color, avatar_path FROM users WHERE is_active = 1 ORDER BY FIELD(role,'admin','manager','member'), name LIMIT 8")->fetchAll();
        } elseif ($role === ROLE_MANAGER) {
            [$dealScope, $dealParams] = RBAC::scopeSql('d.owner_id', $user);
            [$leadScope, $leadParams] = RBAC::scopeSql('owner_id', $user);
            [$taskScope, $taskParams] = RBAC::scopeSql('assigned_to', $user);

            $stmt = $pdo->prepare("SELECT COUNT(*) FROM leads WHERE {$leadScope} AND status != 'converted'");
            $stmt->execute($leadParams);
            $teamLeads = (int)$stmt->fetchColumn();

            $stmt = $pdo->prepare("SELECT COALESCE(SUM(d.value), 0) FROM deals d JOIN pipeline_stages ps ON ps.id = d.stage_id WHERE {$dealScope} AND ps.stage_type = 'open'");
            $stmt->execute($dealParams);
            $teamPipeline = (float)$stmt->fetchColumn();

            $stmt = $pdo->prepare("SELECT COALESCE(SUM(d.value), 0) FROM deals d JOIN pipeline_stages ps ON ps.id = d.stage_id WHERE {$dealScope} AND ps.stage_type = 'won'");
            $stmt->execute($dealParams);
            $teamWon = (float)$stmt->fetchColumn();

            $stmt = $pdo->prepare("SELECT COUNT(*) FROM tasks WHERE {$taskScope} AND status = 'completed'");
            $stmt->execute($taskParams);
            $teamTasksDone = (int)$stmt->fetchColumn();

            $tStmt = $pdo->prepare('SELECT id, name, email, role, job_title, avatar_color, avatar_path FROM users WHERE manager_id = ? AND is_active = 1 ORDER BY name');
            $tStmt->execute([$uid]);
            $teamMembers = $tStmt->fetchAll();

            $stats = [
                'team_size'     => count($teamMembers),
                'team_leads'    => $teamLeads,
                'team_pipeline' => $teamPipeline,
                'team_won'      => $teamWon,
                'tasks_done'    => $teamTasksDone,
            ];
        } else {
            $stmt = $pdo->prepare("SELECT COUNT(*) FROM leads WHERE owner_id = ? AND status != 'converted'");
            $stmt->execute([$uid]);
            $myLeads = (int)$stmt->fetchColumn();

            $stmt = $pdo->prepare("SELECT COALESCE(SUM(d.value), 0) AS val, COUNT(*) AS cnt FROM deals d JOIN pipeline_stages ps ON ps.id = d.stage_id WHERE d.owner_id = ? AND ps.stage_type = 'won'");
            $stmt->execute([$uid]);
            $won = $stmt->fetch() ?: ['val' => 0, 'cnt' => 0];

            $stmt = $pdo->prepare("SELECT COUNT(*) FROM tasks WHERE assigned_to = ? AND status = 'completed'");
            $stmt->execute([$uid]);
            $myTasksDone = (int)$stmt->fetchColumn();

            $stmt = $pdo->prepare('SELECT COUNT(*) FROM activities WHERE user_id = ?');
            $stmt->execute([$uid]);
            $myActivities = (int)$stmt->fetchColumn();

            $stats = [
                'my_leads'      => $myLeads,
                'won_deals'     => (int)$won['cnt'],
                'won_revenue'   => (float)$won['val'],
                'tasks_done'    => $myTasksDone,
                'my_activities' => $myActivities,
            ];
        }

        // User's recent security logs
        $logStmt = $pdo->prepare('SELECT event_type, ip_address, details, created_at FROM security_logs WHERE user_id = ? ORDER BY created_at DESC LIMIT 10');
        $logStmt->execute([$uid]);
        $securityLogs = $logStmt->fetchAll();

        // User's own CRM activity timeline (calls, meetings, notes, conversions, stage changes)
        $actStmt = $pdo->prepare(
            'SELECT a.*, u.name AS user_name
             FROM activities a
             LEFT JOIN users u ON u.id = a.user_id
             WHERE a.user_id = ?
             ORDER BY a.created_at DESC, a.id DESC
             LIMIT 20'
        );
        $actStmt->execute([$uid]);
        $myActivities = $actStmt->fetchAll();

        Blade::render('user.profile.index', [
            'pageTitle'    => 'My Profile — ' . APP_NAME,
            'activeNav'    => 'profile',
            'user'         => $user,
            'flash'        => Response::consumeFlash(),
            'stats'        => $stats,
            'teamMembers'  => $teamMembers,
            'securityLogs' => $securityLogs,
            'myActivities' => $myActivities,
            'sessionInfo'  => Auth::sessionInfo(),
        ]);
    }

    public static function updateInfo(): void
    {
        $user = Auth::requireAuth();
        Csrf::verifyOrAbort();

        $name = Validator::cleanString($_POST['name'] ?? '', 120);
        if ($name === '') {
            Response::flash('error', 'Full name cannot be empty.');
            Response::redirect(route_url('profile'));
        }

        $pdo = Database::getInstance();
        $stmt = $pdo->prepare(
            'UPDATE users
             SET name = ?, phone = ?, job_title = ?, department = ?, location = ?, bio = ?, avatar_color = ?
             WHERE id = ?'
        );
        $stmt->execute([
            $name,
            Validator::cleanString($_POST['phone'] ?? '', 40) ?: null,
            Validator::cleanString($_POST['job_title'] ?? '', 100) ?: null,
            Validator::cleanString($_POST['department'] ?? '', 100) ?: null,
            Validator::cleanString($_POST['location'] ?? '', 120) ?: null,
            Validator::cleanText($_POST['bio'] ?? '') ?: null,
            Validator::cleanString($_POST['avatar_color'] ?? ($user['avatar_color'] ?? '#4f46e5'), 20),
            (int)$user['id'],
        ]);

        Response::flash('success', 'Personal profile updated successfully.');
        Response::redirect(route_url('profile'));
    }

    public static function uploadAvatar(): void
    {
        $user = Auth::requireAuth();
        Csrf::verifyOrAbort();

        if (!isset($_FILES['avatar']) || $_FILES['avatar']['error'] !== UPLOAD_ERR_OK) {
            Response::flash('error', 'Please choose a valid image file (JPG, PNG, or WEBP).');
            Response::redirect(route_url('profile'));
        }

        $file = $_FILES['avatar'];
        if ($file['size'] > 2 * 1024 * 1024) {
            Response::flash('error', 'Profile image must be smaller than 2 MB.');
            Response::redirect(route_url('profile'));
        }

        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($file['tmp_name']);
        $allowed = [
            'image/jpeg' => 'jpg',
            'image/png'  => 'png',
            'image/webp' => 'webp',
        ];
        if (!isset($allowed[$mime])) {
            Response::flash('error', 'Only JPG, PNG, and WEBP images are allowed.');
            Response::redirect(route_url('profile'));
        }

        $uploadDir = ROOT_PATH . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR . 'avatars';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0775, true);
        }

        // Remove previous avatar if exists
        if (!empty($user['avatar_path'])) {
            $oldFull = ROOT_PATH . DIRECTORY_SEPARATOR . str_replace(['/', '\\'], DIRECTORY_SEPARATOR, ltrim($user['avatar_path'], '/\\'));
            if (is_file($oldFull)) {
                @unlink($oldFull);
            }
        }

        $filename = 'user_' . (int)$user['id'] . '_' . time() . '.' . $allowed[$mime];
        $destPath = $uploadDir . DIRECTORY_SEPARATOR . $filename;
        if (!move_uploaded_file($file['tmp_name'], $destPath)) {
            Response::flash('error', 'Failed to save uploaded image.');
            Response::redirect(route_url('profile'));
        }

        $relativePath = 'uploads/avatars/' . $filename;
        Database::getInstance()->prepare('UPDATE users SET avatar_path = ? WHERE id = ?')
            ->execute([$relativePath, (int)$user['id']]);

        Response::flash('success', 'Profile photo updated!');
        Response::redirect(route_url('profile'));
    }

    public static function removeAvatar(): void
    {
        $user = Auth::requireAuth();
        Csrf::verifyOrAbort();

        if (!empty($user['avatar_path'])) {
            $oldFull = ROOT_PATH . DIRECTORY_SEPARATOR . str_replace(['/', '\\'], DIRECTORY_SEPARATOR, ltrim($user['avatar_path'], '/\\'));
            if (is_file($oldFull)) {
                @unlink($oldFull);
            }
        }

        Database::getInstance()->prepare('UPDATE users SET avatar_path = NULL WHERE id = ?')
            ->execute([(int)$user['id']]);

        Response::flash('success', 'Profile photo removed.');
        Response::redirect(route_url('profile'));
    }

    public static function updatePreferences(): void
    {
        $user = Auth::requireAuth();
        Csrf::verifyOrAbort();

        $theme = Validator::inEnum($_POST['theme_mode'] ?? 'light', ['light', 'dark'], 'light');
        $themeColor = Validator::inEnum(
            $_POST['theme_color'] ?? 'auto',
            ['auto', 'emerald', 'indigo', 'ocean', 'amber', 'rose', 'violet', 'custom'],
            'auto'
        );
        $rawCustom = trim((string)($_POST['custom_color'] ?? ''));
        $customColor = preg_match('/^#[0-9a-fA-F]{6}$/', $rawCustom) ? $rawCustom : null;
        $notifyEmail = !empty($_POST['notify_email']) ? 1 : 0;
        $notifyTasks = !empty($_POST['notify_tasks']) ? 1 : 0;

        Database::getInstance()->prepare(
            'UPDATE users SET theme_mode = ?, theme_color = ?, custom_color = ?, notify_email = ?, notify_tasks = ? WHERE id = ?'
        )->execute([$theme, $themeColor, $customColor, $notifyEmail, $notifyTasks, (int)$user['id']]);

        Response::flash('success', 'Your personal theme & preferences have been saved!');
        Response::redirect(route_url('profile'));
    }

    public static function toggleTheme(): void
    {
        $user = Auth::requireAuth();
        Csrf::verifyOrAbort();

        $next = ($user['theme_mode'] ?? 'light') === 'dark' ? 'light' : 'dark';
        Database::getInstance()->prepare('UPDATE users SET theme_mode = ? WHERE id = ?')
            ->execute([$next, (int)$user['id']]);

        Response::json(['ok' => true, 'theme' => $next]);
    }

    public static function updatePassword(): void
    {
        $user = Auth::requireAuth();
        Csrf::verifyOrAbort();

        $current = (string)($_POST['current_password'] ?? '');
        $newPass = (string)($_POST['new_password'] ?? '');
        $confirm = (string)($_POST['confirm_password'] ?? '');

        if (!password_verify($current, $user['password_hash'])) {
            Response::flash('error', 'Current password is incorrect.');
            Response::redirect(route_url('profile'));
        }
        if (strlen($newPass) < 6) {
            Response::flash('error', 'New password must be at least 6 characters.');
            Response::redirect(route_url('profile'));
        }
        if ($newPass !== $confirm) {
            Response::flash('error', 'New passwords do not match.');
            Response::redirect(route_url('profile'));
        }

        Database::getInstance()->prepare('UPDATE users SET password_hash = ? WHERE id = ?')
            ->execute([password_hash($newPass, PASSWORD_DEFAULT), (int)$user['id']]);

        Auth::logSecurityEvent((int)$user['id'], 'password_changed', 'User updated their password');
        Response::flash('success', 'Password changed successfully.');
        Response::redirect(route_url('profile'));
    }
}
