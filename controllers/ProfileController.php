<?php
declare(strict_types=1);

/**
 * Personal Profile & Preferences Controller (All 3 Roles: Admin, Manager, Staff/Member)
 * Pure MVC — zero raw SQL queries in this controller.
 */
final class ProfileController
{
    public static function index(): void
    {
        $user = Auth::requireAuth();
        $uid = (int)$user['id'];

        Blade::render('user.profile.index', [
            'pageTitle'    => 'My Profile — ' . APP_NAME,
            'activeNav'    => 'profile',
            'user'         => $user,
            'flash'        => Response::consumeFlash(),
            'stats'        => Report::profileStats($user),
            'teamMembers'  => User::directoryFor($user),
            'securityLogs' => User::securityLogsFor($uid, 10),
            'myActivities' => Activity::forUser($uid, 20),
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

        User::updateProfile((int)$user['id'], [
            'name'         => $name,
            'phone'        => Validator::cleanString($_POST['phone'] ?? '', 40),
            'job_title'    => Validator::cleanString($_POST['job_title'] ?? '', 100),
            'department'   => Validator::cleanString($_POST['department'] ?? '', 100),
            'location'     => Validator::cleanString($_POST['location'] ?? '', 120),
            'bio'          => Validator::cleanText($_POST['bio'] ?? ''),
            'avatar_color' => Validator::cleanString($_POST['avatar_color'] ?? ($user['avatar_color'] ?? '#0f4c45'), 20),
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

        User::updateAvatar((int)$user['id'], 'uploads/avatars/' . $filename);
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

        User::updateAvatar((int)$user['id'], null);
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

        User::updatePreferences((int)$user['id'], $theme, $themeColor, $customColor, $notifyEmail, $notifyTasks);
        Response::flash('success', 'Your personal theme & preferences have been saved!');
        Response::redirect(route_url('profile') . '#appearance');
    }

    public static function toggleTheme(): void
    {
        $user = Auth::requireAuth();
        Csrf::verifyOrAbort();

        $next = ($user['theme_mode'] ?? 'light') === 'dark' ? 'light' : 'dark';
        User::updateThemeMode((int)$user['id'], $next);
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
            Response::redirect(route_url('profile') . '#security');
        }
        if (strlen($newPass) < 6) {
            Response::flash('error', 'New password must be at least 6 characters.');
            Response::redirect(route_url('profile') . '#security');
        }
        if ($newPass !== $confirm) {
            Response::flash('error', 'New passwords do not match.');
            Response::redirect(route_url('profile') . '#security');
        }

        User::updatePassword((int)$user['id'], $newPass);
        Auth::logSecurityEvent((int)$user['id'], 'password_changed', 'User updated their password', $user['email']);
        Response::flash('success', 'Password changed successfully.');
        Response::redirect(route_url('profile') . '#security');
    }
}
